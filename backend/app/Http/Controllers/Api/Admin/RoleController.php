<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(): JsonResponse
    {
        $roles = Role::withCount('users')
            ->orderBy('id')
            ->get()
            ->map(function (Role $role) {
                return [
                    'id' => $role->id,
                    'name' => $role->name,
                    'description' => $role->description,
                    'is_super' => $role->is_super,
                    'users_count' => $role->users_count,
                    'user_names' => $role->users()->orderBy('id')->limit(20)->pluck('name')->values(),
                    'permission_ids' => $role->permissions()->pluck('permissions.id')->values(),
                ];
            })
            ->values();

        return ApiResponse::success($roles);
    }

    public function save(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'min:1'],
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('roles', 'name')->ignore($request->input('id')),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
        ], [
            'name.required' => '请输入角色名称',
            'name.unique' => '角色名称已存在',
        ]);

        if (! empty($data['id'])) {
            $role = Role::find($data['id']);

            if (! $role) {
                return ApiResponse::fail('角色不存在', 2);
            }

            $role->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
            ]);
        } else {
            $role = Role::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'is_super' => false,
            ]);
        }

        if (! $role->is_super) {
            $ids = collect($data['permission_ids'] ?? [])->map(fn ($id) => (int) $id)->unique()->values();

            // 菜单权限与操作权限一起保存；自动补齐选中操作权限所属的菜单
            $parentIds = Permission::whereIn('id', $ids->all())
                ->whereNotNull('parent_id')
                ->pluck('parent_id')
                ->map(fn ($id) => (int) $id);

            $role->permissions()->sync($ids->merge($parentIds)->unique()->values()->all());
        }

        return ApiResponse::success($role->id, '保存成功');
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $role = Role::find($data['id']);

        if (! $role) {
            return ApiResponse::fail('角色不存在', 2);
        }

        if ($role->is_super) {
            return ApiResponse::fail('超级管理员角色不能删除', 2);
        }

        if ($role->users()->exists()) {
            return ApiResponse::fail('该角色下还有管理员，无法删除', 2);
        }

        $role->permissions()->detach();
        $role->delete();

        return ApiResponse::success(true, '删除成功');
    }
}
