<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::withCount('goods')
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        return ApiResponse::success([
            'tree' => $this->tree($categories, null),
            'list' => $categories->map(fn (Category $category) => [
                'id' => $category->id,
                'parent_id' => $category->parent_id,
                'name' => $category->name,
                'image' => $category->image,
                'sort' => $category->sort,
                'is_active' => $category->is_active,
                'goods_count' => $category->goods_count,
            ])->values(),
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'min:1'],
            'parent_id' => ['nullable', 'integer', 'min:1', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:60'],
            'image' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => '请输入分类名称',
            'parent_id.exists' => '上级分类不存在',
        ]);

        if (! empty($data['id']) && ! empty($data['parent_id']) && (int) $data['id'] === (int) $data['parent_id']) {
            return ApiResponse::fail('不能选择自身作为上级分类', 2);
        }

        if (! empty($data['parent_id'])) {
            $parent = Category::find($data['parent_id']);

            if (! $parent) {
                return ApiResponse::fail('上级分类不存在', 2);
            }

            if ($parent->parent_id !== null) {
                return ApiResponse::fail('分类最多支持两级', 2);
            }
        }

        $payload = [
            'parent_id' => $data['parent_id'] ?? null,
            'name' => $data['name'],
            'image' => $data['image'] ?? null,
            'sort' => $data['sort'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ];

        if (! empty($data['id'])) {
            $category = Category::find($data['id']);

            if (! $category) {
                return ApiResponse::fail('分类不存在', 2);
            }

            if ($category->children()->exists() && ! empty($data['parent_id'])) {
                return ApiResponse::fail('该分类下存在二级分类，不能改为二级分类', 2);
            }

            $category->update($payload);
        } else {
            Category::create($payload);
        }

        return ApiResponse::success(true, '保存成功');
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $category = Category::find($data['id']);

        if (! $category) {
            return ApiResponse::fail('分类不存在', 2);
        }

        if ($category->children()->exists()) {
            return ApiResponse::fail('请先删除该分类下的二级分类', 2);
        }

        if ($category->goods()->withTrashed()->exists()) {
            return ApiResponse::fail('该分类下还有商品（含回收站商品），无法删除', 2);
        }

        $category->delete();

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

            $tree[] = [
                'id' => $item->id,
                'parent_id' => $item->parent_id,
                'name' => $item->name,
                'image' => $item->image,
                'sort' => $item->sort,
                'is_active' => $item->is_active,
                'goods_count' => $item->goods_count,
                'children' => $this->tree($items, (int) $item->id),
            ];
        }

        return $tree;
    }
}
