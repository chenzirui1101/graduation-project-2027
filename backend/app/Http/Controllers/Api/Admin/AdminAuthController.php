<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use App\Models\UserToken;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'max:64'],
        ], [
            'username.required' => '请输入管理员账号',
            'password.required' => '请输入密码',
        ]);

        $admin = User::with('role')
            ->where('name', $data['username'])
            ->where('is_admin', true)
            ->first();

        if (! $admin || ! Hash::check($data['password'], $admin->password)) {
            return ApiResponse::fail('账号或密码错误', 2);
        }

        $token = $this->issueToken($admin);

        return ApiResponse::success(
            array_merge(['token' => $token], $this->profile($admin)),
            '登录成功'
        );
    }

    public function me(Request $request): JsonResponse
    {
        /** @var User $admin */
        $admin = $request->attributes->get('admin_user');
        $admin->loadMissing('role');

        return ApiResponse::success($this->profile($admin));
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->attributes->get('admin_token');

        if ($token) {
            $token->delete();
        }

        return ApiResponse::success(true, '退出成功');
    }

    private function issueToken(User $admin): string
    {
        UserToken::where('user_id', $admin->id)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->delete();

        $token = Str::random(48);

        UserToken::create([
            'user_id' => $admin->id,
            'token' => $token,
            'expires_at' => now()->addDays(7),
        ]);

        return $token;
    }

    private function profile(User $admin): array
    {
        $role = $admin->role;

        /** @var Collection<int, Permission> $permissions */
        $permissions = $role?->is_super
            ? Permission::orderBy('sort')->orderBy('id')->get()
            : ($role
                ? $role->permissions()->orderBy('sort')->orderBy('id')->get()
                : collect());

        return [
            'admin' => [
                'id' => $admin->id,
                'username' => $admin->name,
                'avatar' => $admin->avatar ?: '/icon/avatar_default.png',
                'role_name' => $role?->name ?? '未分配角色',
                'is_super' => (bool) ($role?->is_super),
            ],
            'permissions' => $permissions->pluck('code')->values(),
            'menus' => $this->buildMenuTree($permissions->where('type', 'menu')->values()),
        ];
    }

    private function buildMenuTree(Collection $items, ?int $parentId = null): array
    {
        $tree = [];

        foreach ($items as $item) {
            $itemParentId = $item->parent_id === null ? null : (int) $item->parent_id;

            if ($itemParentId !== $parentId) {
                continue;
            }

            $node = [
                'id' => $item->id,
                'name' => $item->name,
                'code' => $item->code,
                'path' => $item->path,
                'icon' => $item->icon,
            ];

            $children = $this->buildMenuTree($items, (int) $item->id);

            if ($children) {
                $node['children'] = $children;
            }

            $tree[] = $node;
        }

        return $tree;
    }
}
