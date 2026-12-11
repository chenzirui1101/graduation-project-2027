<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\Admin\AdminAuthController;
use App\Http\Controllers\Api\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Api\Admin\GoodsController as AdminGoodsController;
use App\Http\Controllers\Api\Admin\PermissionController as AdminPermissionController;
use App\Http\Controllers\Api\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\GoodsController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 微商城 API 路由（统一前缀 /api）
|--------------------------------------------------------------------------
| 响应格式见 App\Support\ApiResponse
| 登录令牌通过请求头 user 传递（兼容 Authorization: Bearer）
*/

Route::get('/imglist', [BannerController::class, 'index']);
Route::get('/category', [CategoryController::class, 'index']);
Route::get('/goodslist', [GoodsController::class, 'index']);
Route::get('/goodsinfo', [GoodsController::class, 'show']);
Route::get('/shopcart', [CartController::class, 'index']);

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('token.auth')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/address', [AddressController::class, 'index']);
    Route::get('/address/edit', [AddressController::class, 'show']);
    Route::get('/address/def', [AddressController::class, 'defaultAddress']);
    Route::post('/address/save', [AddressController::class, 'save']);
    Route::post('/address/del', [AddressController::class, 'destroy']);

    Route::get('/order/list', [OrderController::class, 'index']);
    Route::get('/order/show', [OrderController::class, 'show']);
    Route::post('/order/create', [OrderController::class, 'store']);
    Route::post('/order/cancel', [OrderController::class, 'cancel']);
    Route::post('/order/pay', [OrderController::class, 'pay']);
});

/*
|--------------------------------------------------------------------------
| 管理后台 API（统一前缀 /api/admin）
|--------------------------------------------------------------------------
| 登录复用 users / user_tokens，要求账号 is_admin = 1
*/
Route::prefix('admin')->group(function () {
    Route::post('/login', [AdminAuthController::class, 'login']);

    Route::middleware('admin.auth')->group(function () {
        Route::get('/me', [AdminAuthController::class, 'me']);
        Route::post('/logout', [AdminAuthController::class, 'logout']);

        Route::get('/permissions', [AdminPermissionController::class, 'index'])
            ->middleware('admin.perm:permission,role');
        Route::post('/permissions/save', [AdminPermissionController::class, 'save'])
            ->middleware('admin.perm:permission.save');
        Route::post('/permissions/delete', [AdminPermissionController::class, 'destroy'])
            ->middleware('admin.perm:permission.delete');

        Route::get('/roles', [AdminRoleController::class, 'index'])
            ->middleware('admin.perm:role');
        Route::post('/roles/save', [AdminRoleController::class, 'save'])
            ->middleware('admin.perm:role.save');
        Route::post('/roles/delete', [AdminRoleController::class, 'destroy'])
            ->middleware('admin.perm:role.delete');

        Route::get('/galleries', [AdminGalleryController::class, 'index'])
            ->middleware('admin.perm:gallery,goods.save');
        Route::post('/galleries/upload', [AdminGalleryController::class, 'upload'])
            ->middleware('admin.perm:gallery.upload,goods.save');
        Route::post('/galleries/delete', [AdminGalleryController::class, 'destroy'])
            ->middleware('admin.perm:gallery.delete');

        Route::get('/categories', [AdminCategoryController::class, 'index'])
            ->middleware('admin.perm:category,goods');
        Route::post('/categories/save', [AdminCategoryController::class, 'save'])
            ->middleware('admin.perm:category.save');
        Route::post('/categories/delete', [AdminCategoryController::class, 'destroy'])
            ->middleware('admin.perm:category.delete');

        Route::get('/goods', [AdminGoodsController::class, 'index'])
            ->middleware('admin.perm:goods');
        Route::get('/goods/show', [AdminGoodsController::class, 'show'])
            ->middleware('admin.perm:goods');
        Route::post('/goods/save', [AdminGoodsController::class, 'save'])
            ->middleware('admin.perm:goods.save');
        Route::post('/goods/status', [AdminGoodsController::class, 'status'])
            ->middleware('admin.perm:goods.status');
        Route::post('/goods/delete', [AdminGoodsController::class, 'destroy'])
            ->middleware('admin.perm:goods.delete');

        Route::get('/recycle/goods', [AdminGoodsController::class, 'recycle'])
            ->middleware('admin.perm:recycle');
        Route::post('/recycle/goods/restore', [AdminGoodsController::class, 'restore'])
            ->middleware('admin.perm:recycle.restore');
        Route::post('/recycle/goods/force-delete', [AdminGoodsController::class, 'forceDelete'])
            ->middleware('admin.perm:recycle.delete');
    });
});
