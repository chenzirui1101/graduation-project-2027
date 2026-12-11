<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Goods;
use App\Models\GoodsImage;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GoodsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $params = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'page_size' => ['nullable', 'integer', 'min:1', 'max:100'],
            'keyword' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'min:1'],
            'is_on_sale' => ['nullable', 'in:0,1'],
        ]);

        $page = (int) ($params['page'] ?? 1);
        $pageSize = (int) ($params['page_size'] ?? 15);

        $query = Goods::with('category:id,name');

        if (! empty($params['keyword'])) {
            $query->where('name', 'like', '%'.$params['keyword'].'%');
        }

        if (! empty($params['category_id'])) {
            $category = Category::find($params['category_id']);

            if ($category) {
                $childIds = Category::where('parent_id', $category->id)->pluck('id')->all();
                $query->whereIn('category_id', array_merge([$category->id], $childIds));
            }
        }

        if (isset($params['is_on_sale']) && $params['is_on_sale'] !== '') {
            $query->where('is_on_sale', (bool) $params['is_on_sale']);
        }

        $total = (clone $query)->count();

        $items = $query->orderByDesc('id')
            ->forPage($page, $pageSize)
            ->get()
            ->map(fn (Goods $goods) => $this->transform($goods))
            ->values();

        return ApiResponse::success([
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
        ]);
    }

    public function show(Request $request): JsonResponse
    {
        $params = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $goods = Goods::with(['album:id,goods_id,img,sort', 'category:id,name'])->find($params['id']);

        if (! $goods) {
            return ApiResponse::fail('商品不存在', 2);
        }

        return ApiResponse::success([
            'id' => $goods->id,
            'category_id' => $goods->category_id,
            'category_name' => $goods->category?->name,
            'name' => $goods->name,
            'image' => $goods->image,
            'price' => $goods->price,
            'num' => $goods->num,
            'sales' => $goods->sales,
            'content' => $goods->content ?? '',
            'is_on_sale' => $goods->is_on_sale,
            'sort' => $goods->sort,
            'album' => $goods->album->map(fn (GoodsImage $image) => $image->img)->values(),
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', 'min:1'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'image' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'num' => ['required', 'integer', 'min:0', 'max:9999999'],
            'content' => ['nullable', 'string'],
            'is_on_sale' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'album' => ['nullable', 'array'],
            'album.*' => ['nullable', 'string', 'max:255'],
        ], [
            'category_id.required' => '请选择商品分类',
            'category_id.exists' => '商品分类不存在',
            'name.required' => '请输入商品名称',
            'image.required' => '请选择商品主图',
            'price.required' => '请输入商品价格',
            'price.numeric' => '商品价格格式不正确',
            'num.required' => '请输入商品库存',
        ]);

        $album = collect($data['album'] ?? [])
            ->filter(fn ($img) => is_string($img) && trim($img) !== '')
            ->map(fn ($img) => trim($img))
            ->values();

        $payload = [
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'image' => $data['image'],
            'price' => $data['price'],
            'num' => $data['num'],
            'content' => $data['content'] ?? null,
            'is_on_sale' => $data['is_on_sale'] ?? true,
            'sort' => $data['sort'] ?? 0,
        ];

        $goods = DB::transaction(function () use ($data, $payload, $album) {
            if (! empty($data['id'])) {
                $goods = Goods::find($data['id']);

                if (! $goods) {
                    return null;
                }

                $goods->update($payload);
            } else {
                $goods = Goods::create($payload);
            }

            $goods->album()->delete();

            foreach ($album as $index => $img) {
                GoodsImage::create([
                    'goods_id' => $goods->id,
                    'img' => $img,
                    'sort' => $index,
                ]);
            }

            return $goods;
        });

        if (! $goods) {
            return ApiResponse::fail('商品不存在', 2);
        }

        return ApiResponse::success($goods->id, '保存成功');
    }

    public function status(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'is_on_sale' => ['required', 'boolean'],
        ]);

        $goods = Goods::find($data['id']);

        if (! $goods) {
            return ApiResponse::fail('商品不存在', 2);
        }

        $goods->update(['is_on_sale' => (bool) $data['is_on_sale']]);

        return ApiResponse::success(true, $goods->is_on_sale ? '已上架' : '已下架');
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $goods = Goods::find($data['id']);

        if (! $goods) {
            return ApiResponse::fail('商品不存在', 2);
        }

        $goods->delete();

        return ApiResponse::success(true, '已移入回收站');
    }

    public function recycle(Request $request): JsonResponse
    {
        $params = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'page_size' => ['nullable', 'integer', 'min:1', 'max:100'],
            'keyword' => ['nullable', 'string', 'max:120'],
        ]);

        $page = (int) ($params['page'] ?? 1);
        $pageSize = (int) ($params['page_size'] ?? 15);

        $query = Goods::onlyTrashed()->with('category:id,name');

        if (! empty($params['keyword'])) {
            $query->where('name', 'like', '%'.$params['keyword'].'%');
        }

        $total = (clone $query)->count();

        $items = $query->orderByDesc('deleted_at')
            ->forPage($page, $pageSize)
            ->get()
            ->map(fn (Goods $goods) => array_merge($this->transform($goods), [
                'deleted_at' => $goods->deleted_at?->format('Y-m-d H:i:s'),
            ]))
            ->values();

        return ApiResponse::success([
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
        ]);
    }

    public function restore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $goods = Goods::onlyTrashed()->find($data['id']);

        if (! $goods) {
            return ApiResponse::fail('回收站中不存在该商品', 2);
        }

        $goods->restore();

        return ApiResponse::success(true, '还原成功');
    }

    public function forceDelete(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $goods = Goods::withTrashed()->with('album')->find($data['id']);

        if (! $goods) {
            return ApiResponse::fail('商品不存在', 2);
        }

        $paths = $goods->album->pluck('img')->push($goods->image)->filter()->values()->all();

        DB::transaction(function () use ($goods) {
            $goods->album()->delete();
            $goods->forceDelete();
        });

        foreach ($paths as $path) {
            $this->deleteUploadedFile($path);
        }

        return ApiResponse::success(true, '已彻底删除');
    }

    private function transform(Goods $goods): array
    {
        return [
            'id' => $goods->id,
            'category_id' => $goods->category_id,
            'category_name' => $goods->category?->name,
            'name' => $goods->name,
            'image' => $goods->image,
            'price' => $goods->price,
            'num' => $goods->num,
            'sales' => $goods->sales,
            'is_on_sale' => $goods->is_on_sale,
            'sort' => $goods->sort,
            'created_at' => $goods->created_at?->format('Y-m-d H:i:s'),
        ];
    }

    private function deleteUploadedFile(string $path): void
    {
        if (! Str::startsWith($path, '/uploads/goods/')) {
            return;
        }

        $absolute = public_path(ltrim($path, '/'));

        if (File::exists($absolute)) {
            File::delete($absolute);
        }
    }
}
