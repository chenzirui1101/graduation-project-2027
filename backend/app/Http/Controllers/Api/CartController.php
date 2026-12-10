<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Goods;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * 根据购物车本地保存的商品 ID 批量返回商品信息。
     */
    public function index(Request $request): JsonResponse
    {
        $ids = $request->query('ids', []);

        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }

        if (! is_array($ids)) {
            $ids = [];
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn ($id) => $id > 0)));
        $ids = array_slice($ids, 0, 100);

        if (empty($ids)) {
            return ApiResponse::success([]);
        }

        $goods = Goods::query()
            ->whereIn('id', $ids)
            ->where('is_on_sale', true)
            ->get(['id', 'name', 'image', 'price', 'num'])
            ->sortBy(fn (Goods $item) => array_search($item->id, $ids, true))
            ->values();

        return ApiResponse::success($goods);
    }
}
