<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Goods;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoodsController extends Controller
{
    private const PAGE_SIZE = 10;

    public function index(Request $request): JsonResponse
    {
        $params = $request->validate([
            'category_id' => ['nullable', 'integer', 'min:1'],
            'last_id' => ['nullable', 'integer', 'min:0'],
            'keyword' => ['nullable', 'string', 'max:50'],
        ]);

        $query = Goods::query()
            ->where('is_on_sale', true)
            ->select(['id', 'category_id', 'name', 'image', 'price', 'num', 'sales']);

        if (! empty($params['category_id'])) {
            $category = Category::find($params['category_id']);

            if (! $category) {
                return ApiResponse::success([]);
            }

            $childIds = Category::where('parent_id', $category->id)->pluck('id')->all();
            $categoryIds = array_merge([$category->id], $childIds);
            $query->whereIn('category_id', $categoryIds);
        }

        if (! empty($params['last_id'])) {
            $query->where('id', '<', (int) $params['last_id']);
        }

        if (! empty($params['keyword'])) {
            $query->where('name', 'like', '%'.$params['keyword'].'%');
        }

        $goods = $query->orderByDesc('id')->limit(self::PAGE_SIZE)->get();

        return ApiResponse::success($goods);
    }

    public function show(Request $request): JsonResponse
    {
        $params = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $goods = Goods::query()
            ->where('is_on_sale', true)
            ->with(['album:id,goods_id,img,sort'])
            ->find($params['id']);

        if (! $goods) {
            return ApiResponse::fail('商品已下架或不存在', 2);
        }

        $album = $goods->album->map(function ($image) {
            return [
                'id' => $image->id,
                'img' => $image->img,
            ];
        })->values();

        if ($album->isEmpty()) {
            $album = collect([
                ['id' => 0, 'img' => $goods->image],
            ]);
        }

        return ApiResponse::success([
            'id' => $goods->id,
            'category_id' => $goods->category_id,
            'name' => $goods->name,
            'image' => $goods->image,
            'price' => $goods->price,
            'num' => $goods->num,
            'sales' => $goods->sales,
            'content' => $goods->content ?? '',
            'album' => $album,
        ]);
    }
}
