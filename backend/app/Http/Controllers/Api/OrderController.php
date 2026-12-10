<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Goods;
use App\Models\Order;
use App\Models\OrderGoods;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $this->user($request);

        $orders = Order::query()
            ->where('user_id', $user->id)
            ->with(['items.goods'])
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->map(fn (Order $order) => $this->transform($order))
            ->values();

        return ApiResponse::success($orders);
    }

    public function show(Request $request): JsonResponse
    {
        $params = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $order = Order::query()
            ->where('user_id', $this->user($request)->id)
            ->with(['items.goods'])
            ->find($params['id']);

        if (! $order) {
            return ApiResponse::fail('订单不存在或无权访问', 2);
        }

        return ApiResponse::success($this->transform($order));
    }

    public function store(Request $request): JsonResponse
    {
        $user = $this->user($request);

        $data = $request->validate([
            'address' => ['required', 'integer', 'min:1'],
            'goods' => ['required', 'array', 'min:1'],
            'goods.*.id' => ['required', 'integer', 'min:1'],
            'goods.*.count' => ['required', 'integer', 'min:1', 'max:999'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'address.required' => '请选择收货地址',
            'goods.required' => '请选择要购买的商品',
            'goods.min' => '请选择要购买的商品',
            'goods.*.id.required' => '商品信息不正确',
            'goods.*.count.min' => '购买数量至少为 1',
            'goods.*.count.max' => '单个商品购买数量不能超过 999',
            'goods.*.count.integer' => '购买数量必须为整数',
        ]);

        $address = Address::where('user_id', $user->id)->find($data['address']);

        if (! $address) {
            return ApiResponse::fail('请选择有效的收货地址', 2);
        }

        $goodsInput = collect($data['goods'])
            ->groupBy('id')
            ->map(fn ($rows, $id) => [
                'id' => (int) $id,
                'count' => (int) $rows->sum('count'),
            ])
            ->values();

        $result = DB::transaction(function () use ($goodsInput, $address, $data, $user) {
            $goodsRows = Goods::query()
                ->whereIn('id', $goodsInput->pluck('id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0.0;
            $lines = [];

            foreach ($goodsInput as $input) {
                $goods = $goodsRows->get($input['id']);

                if (! $goods || ! $goods->is_on_sale) {
                    return ['error' => '部分商品已下架，请返回购物车重新选择'];
                }

                if ($goods->num < $input['count']) {
                    return ['error' => "商品「{$goods->name}」库存不足"];
                }

                $total += $goods->price * $input['count'];

                $lines[] = [
                    'goods' => $goods,
                    'count' => $input['count'],
                ];
            }

            $order = Order::create([
                'order_no' => $this->makeOrderNo(),
                'user_id' => $user->id,
                'price' => round($total, 2),
                'note' => $data['note'] ?? null,
                'address_name' => $address->name,
                'address_tel' => $address->tel,
                'address_area' => $address->area,
                'address_detail' => $address->detail,
                'is_pay' => false,
                'is_cancel' => false,
            ]);

            foreach ($lines as $line) {
                /** @var Goods $goods */
                $goods = $line['goods'];

                OrderGoods::create([
                    'order_id' => $order->id,
                    'goods_id' => $goods->id,
                    'name' => $goods->name,
                    'image' => $goods->image,
                    'price' => $goods->price,
                    'count' => $line['count'],
                ]);

                $goods->decrement('num', $line['count']);
                $goods->increment('sales', $line['count']);
            }

            return ['order_id' => $order->id];
        });

        if (isset($result['error'])) {
            return ApiResponse::fail($result['error'], 2);
        }

        return ApiResponse::success($result['order_id'], '下单成功');
    }

    public function cancel(Request $request): JsonResponse
    {
        $params = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $user = $this->user($request);

        $result = DB::transaction(function () use ($params, $user) {
            $order = Order::where('user_id', $user->id)->lockForUpdate()->find($params['id']);

            if (! $order) {
                return ['error' => '订单不存在或无权访问'];
            }

            if ($order->is_cancel) {
                return ['error' => '订单已取消'];
            }

            if ($order->is_pay) {
                return ['error' => '已支付订单不能取消'];
            }

            $order->update(['is_cancel' => true]);

            foreach ($order->items as $item) {
                if (! $item->goods_id) {
                    continue;
                }

                $goods = Goods::lockForUpdate()->find($item->goods_id);

                if ($goods) {
                    $goods->increment('num', $item->count);
                    $goods->sales = max(0, $goods->sales - $item->count);
                    $goods->save();
                }
            }

            return ['ok' => true];
        });

        if (isset($result['error'])) {
            return ApiResponse::fail($result['error'], 2);
        }

        return ApiResponse::success(true, '取消成功');
    }

    public function pay(Request $request): JsonResponse
    {
        $params = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $order = Order::where('user_id', $this->user($request)->id)->find($params['id']);

        if (! $order) {
            return ApiResponse::fail('订单不存在或无权访问', 2);
        }

        if ($order->is_cancel) {
            return ApiResponse::fail('订单已取消，无法支付', 2);
        }

        if ($order->is_pay) {
            return ApiResponse::fail('订单已支付', 2);
        }

        $order->update([
            'is_pay' => true,
            'pay_time' => now(),
        ]);

        return ApiResponse::success(true, '支付成功');
    }

    private function user(Request $request): User
    {
        return $request->attributes->get('auth_user');
    }

    private function makeOrderNo(): string
    {
        do {
            $orderNo = 'WS'.now()->format('YmdHis').Str::upper(Str::random(4));
        } while (Order::where('order_no', $orderNo)->exists());

        return $orderNo;
    }

    private function transform(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_no' => $order->order_no,
            'price' => $order->price,
            'note' => $order->note,
            'is_pay' => $order->is_pay,
            'is_cancel' => $order->is_cancel,
            'status_text' => $order->is_cancel ? '已取消' : ($order->is_pay ? '已支付' : '待支付'),
            'address_name' => $order->address_name,
            'address_tel' => $order->address_tel,
            'address_area' => $order->address_area,
            'address_detail' => $order->address_detail,
            'created_at' => $order->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $order->updated_at?->format('Y-m-d H:i:s'),
            'user_order_goods' => $order->items->map(function (OrderGoods $item) {
                $goods = $item->goods;

                return [
                    'id' => $item->id,
                    'goods_id' => $item->goods_id,
                    'count' => $item->count,
                    'price' => $item->price,
                    'goods_goods' => $goods ? [
                        'id' => $goods->id,
                        'name' => $goods->name,
                        'image' => $goods->image,
                        'price' => $goods->price,
                    ] : [
                        'id' => $item->goods_id,
                        'name' => $item->name,
                        'image' => $item->image,
                        'price' => $item->price,
                    ],
                ];
            })->values(),
        ];
    }
}
