<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\User;
use App\Models\UserToken;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:6', 'max:64'],
        ], [
            'username.required' => '请输入用户名',
            'password.required' => '请输入密码',
            'password.min' => '密码格式错误，长度不能少于 6 位',
        ]);

        $user = User::where('name', $data['username'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return ApiResponse::fail('用户名或密码错误', 2);
        }

        $token = $this->issueToken($user);

        return ApiResponse::success($this->authPayload($user, $token), '登录成功');
    }

    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => [
                'required', 'string', 'min:2', 'max:50',
                Rule::unique('users', 'name'),
            ],
            'password' => ['required', 'string', 'min:6', 'max:64'],
            'confirmPassword' => ['nullable', 'string'],
        ], [
            'username.required' => '请输入用户名',
            'username.min' => '用户名至少 2 个字符',
            'username.unique' => '该用户名已被注册',
            'password.required' => '请输入密码',
            'password.min' => '密码长度不能少于 6 位',
        ]);

        if (! empty($data['confirmPassword']) && $data['confirmPassword'] !== $data['password']) {
            throw ValidationException::withMessages([
                'confirmPassword' => '两次输入的密码不一致',
            ]);
        }

        $user = User::create([
            'name' => $data['username'],
            'password' => $data['password'],
        ]);

        $token = $this->issueToken($user);

        return ApiResponse::success($this->authPayload($user, $token), '注册成功');
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->attributes->get('auth_user');

        return ApiResponse::success([
            'id' => $user->id,
            'username' => $user->name,
            'avatar' => $user->avatar ?: '/icon/avatar_default.png',
            'order_count' => Order::where('user_id', $user->id)->count(),
            'address_count' => Address::where('user_id', $user->id)->count(),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->attributes->get('auth_token');

        if ($token) {
            $token->delete();
        }

        return ApiResponse::success(true, '退出成功');
    }

    private function issueToken(User $user): string
    {
        UserToken::where('user_id', $user->id)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->delete();

        $token = Str::random(48);

        UserToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'expires_at' => now()->addDays(30),
        ]);

        return $token;
    }

    private function authPayload(User $user, string $token): array
    {
        return [
            'id' => $user->id,
            'session_id' => $token,
            'username' => $user->name,
            'avatar' => $user->avatar ?: '/icon/avatar_default.png',
        ];
    }
}
