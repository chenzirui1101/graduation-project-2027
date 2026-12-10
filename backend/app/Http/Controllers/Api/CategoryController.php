<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with(['children' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('sort')
            ->orderBy('id')
            ->get();

        $data = $categories->map(function (Category $category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'image' => $category->image ?: '/icon/noimg.png',
                'allchildren' => $category->children->map(function (Category $child) {
                    return [
                        'id' => $child->id,
                        'name' => $child->name,
                        'image' => $child->image ?: '/icon/noimg.png',
                    ];
                })->values(),
            ];
        })->values();

        return ApiResponse::success($data);
    }
}
