<?php

use App\Http\Controllers\Api\AddressController;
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
