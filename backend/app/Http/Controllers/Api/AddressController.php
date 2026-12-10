<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $this->user($request);

        $addresses = Address::query()
            ->where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Address $address) => $this->transform($address))
            ->values();

        return ApiResponse::success($addresses);
    }

    public function show(Request $request): JsonResponse
    {
        $params = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $address = Address::where('user_id', $this->user($request)->id)->find($params['id']);

        if (! $address) {
            return ApiResponse::fail('地址不存在或无权访问', 2);
        }

        return ApiResponse::success($this->transform($address));
    }

    public function save(Request $request): JsonResponse
    {
        $user = $this->user($request);

        $data = $request->validate([
            'id' => ['nullable', 'integer', 'min:1'],
            'name' => ['required', 'string', 'max:50'],
            'tel' => ['required', 'regex:/^1[3-9]\d{9}$/'],
            'area' => ['required', 'string', 'max:120'],
            'detail' => ['required', 'string', 'max:255'],
            'is_default' => ['nullable', 'boolean'],
        ], [
            'name.required' => '请输入收货人姓名',
            'tel.required' => '请输入联系电话',
            'tel.regex' => '请输入正确的 11 位手机号',
            'area.required' => '请选择收货地区',
            'detail.required' => '请输入详细地址',
        ]);

        $address = null;

        if (! empty($data['id'])) {
            $address = Address::where('user_id', $user->id)->find($data['id']);

            if (! $address) {
                return ApiResponse::fail('地址不存在或无权访问', 2);
            }
        }

        $isDefault = (bool) ($data['is_default'] ?? false);
        $hasAddress = Address::where('user_id', $user->id)->exists();

        if (! $hasAddress) {
            $isDefault = true;
        }

        $savedId = null;

        DB::transaction(function () use ($address, $data, $user, $isDefault, &$savedId) {
            if ($isDefault) {
                Address::where('user_id', $user->id)->update(['is_default' => false]);
            }

            $payload = [
                'name' => $data['name'],
                'tel' => $data['tel'],
                'area' => $data['area'],
                'detail' => $data['detail'],
                'is_default' => $isDefault,
            ];

            if ($address) {
                $address->update($payload);
                $savedId = $address->id;
            } else {
                $created = Address::create($payload + ['user_id' => $user->id]);
                $savedId = $created->id;
            }
        });

        return ApiResponse::success($savedId, '保存成功');
    }

    public function destroy(Request $request): JsonResponse
    {
        $params = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $user = $this->user($request);
        $address = Address::where('user_id', $user->id)->find($params['id']);

        if (! $address) {
            return ApiResponse::fail('地址不存在或无权访问', 2);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            Address::where('user_id', $user->id)->orderByDesc('id')->first()?->update(['is_default' => true]);
        }

        return ApiResponse::success(true, '删除成功');
    }

    public function defaultAddress(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $id = $request->query('id');

        $query = Address::where('user_id', $user->id);

        $address = null;

        if ($id) {
            $address = (clone $query)->find((int) $id);
        }

        if (! $address) {
            $address = (clone $query)
                ->orderByDesc('is_default')
                ->orderByDesc('id')
                ->first();
        }

        if (! $address) {
            // 约定：data === true 表示当前用户还没有收货地址
            return ApiResponse::success(true);
        }

        return ApiResponse::success($this->transform($address));
    }

    private function user(Request $request): User
    {
        return $request->attributes->get('auth_user');
    }

    private function transform(Address $address): array
    {
        return [
            'id' => $address->id,
            'name' => $address->name,
            'tel' => $address->tel,
            'area' => $address->area,
            'detail' => $address->detail,
            'is_default' => $address->is_default,
            'full_address' => $address->area.' '.$address->detail,
        ];
    }
}
