<?php

namespace Database\Seeders;

use App\Models\Goods;
use App\Models\Order;
use App\Models\OrderGoods;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('name', 'demo')->first();

        if (! $user) {
            return;
        }

        $orders = [
            [
                'order_no' => 'WS202612011030DEMO',
                'price' => 528.00,
                'note' => '请尽快发货，谢谢',
                'is_pay' => true,
                'is_cancel' => false,
                'pay_time' => now(),
                'items' => [
                    ['goods_id' => 1, 'count' => 1],
                    ['goods_id' => 2, 'count' => 1],
                ],
            ],
            [
                'order_no' => 'WS202612050915DEMO',
                'price' => 677.00,
                'note' => '',
                'is_pay' => false,
                'is_cancel' => false,
                'pay_time' => null,
                'items' => [
                    ['goods_id' => 5, 'count' => 1],
                    ['goods_id' => 12, 'count' => 2],
                ],
            ],
        ];

        foreach ($orders as $data) {
            if (Order::where('order_no', $data['order_no'])->exists()) {
                continue;
            }

            $order = Order::create([
                'order_no' => $data['order_no'],
                'user_id' => $user->id,
                'price' => $data['price'],
                'note' => $data['note'],
                'address_name' => '张三',
                'address_tel' => '13888888888',
                'address_area' => '北京市-北京市-东城区',
                'address_detail' => '东长安街 100 号',
                'is_pay' => $data['is_pay'],
                'is_cancel' => $data['is_cancel'],
                'pay_time' => $data['pay_time'],
            ]);

            foreach ($data['items'] as $item) {
                $goods = Goods::find($item['goods_id']);

                if (! $goods) {
                    continue;
                }

                OrderGoods::create([
                    'order_id' => $order->id,
                    'goods_id' => $goods->id,
                    'name' => $goods->name,
                    'image' => $goods->image,
                    'price' => $goods->price,
                    'count' => $item['count'],
                ]);
            }
        }
    }
}
