<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    public function index(): JsonResponse
    {
        $all = Permission::orderBy('sort')->orderBy('id')->get();

        return ApiResponse::success([
            'tree' => $this->tree($all, null),
            'list' => $all,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'min:1'],
            'parent_id' => ['nullable', 'integer', 'min:1', 'exists:permissions,id'],
            'name' => ['required', 'string', 'max:50'],
            'code' => [
                'required',
                'string',
                'max:80',
                'regex:/^[a-z][a-z0-9_.]*$/',
                Rule::unique('permissions', 'code')->ignore($request->input('id')),
            ],
            'type' => ['required', Rule::in(['menu', 'action'])],
            'path' => ['nullable', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:30'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ], [
            'name.required' => '请输入权限名称',
            'code.required' => '请输入权限标识',
            'code.unique' => '权限标识已存在',
            'code.regex' => '权限标识只能包含小写字母、数字、下划线和点',
            'type.required' => '请选择权限类型',
            'type.in' => '权限类型不正确',
        ]);

        if (! empty($data['id'])) {
            $permission = Permission::find($data['id']);

            if (! $permission) {
                return ApiResponse::fail('权限不存在', 2);
            }

            if (! empty($data['parent_id']) && $this->isDescendant((int) $data['parent_id'], $permission)) {
                return ApiResponse::fail('不能选择自身或下级权限作为上级', 2);
            }

            $permission->update($data);
        } else {
            Permission::create($data);
        }

        return ApiResponse::success(true, '保存成功');
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $permission = Permission::find($data['id']);

        if (! $permission) {
            return ApiResponse::fail('权限不存在', 2);
        }

        if ($permission->children()->exists()) {
            return ApiResponse::fail('请先删除下级权限', 2);
        }

        $permission->delete();

        return ApiResponse::success(true, '删除成功');
    }

    private function tree(Collection $items, ?int $parentId): array
    {
        $tree = [];

        foreach ($items as $item) {
            $itemParentId = $item->parent_id === null ? null : (int) $item->parent_id;

            if ($itemParentId !== $parentId) {
                continue;
            }

            $children = $this->tree($items, (int) $item->id);

            $tree[] = [
                'id' => $item->id,
                'parent_id' => $item->parent_id,
                'name' => $item->name,
                'code' => $item->code,
                'type' => $item->type,
                'path' => $item->path,
                'icon' => $item->icon,
                'sort' => $item->sort,
                'children' => $children,
            ];
        }

        return $tree;
    }

    private function isDescendant(int $candidateId, Permission $permission): bool
    {
        if ($candidateId === (int) $permission->id) {
            return true;
        }

        $current = Permission::find($candidateId);

        while ($current && $current->parent_id) {
            if ((int) $current->parent_id === (int) $permission->id) {
                return true;
            }

            $current = Permission::find($current->parent_id);
        }

        return false;
    }
}
