<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

/**
 * 统一 API 响应格式，与前端 axios 拦截器约定一致：
 * code = 1   成功
 * code = 0   未登录 / 登录失效
 * code = 400 表单校验失败
 * code = 2   业务错误
 */
class ApiResponse
{
    public static function success(mixed $data = null, string $msg = ''): JsonResponse
    {
        return response()->json([
            'code' => 1,
            'data' => $data,
            'msg' => $msg,
            'errors' => [],
        ]);
    }

    public static function fail(string $msg = '操作失败', int $code = 2, array $errors = []): JsonResponse
    {
        return response()->json([
            'code' => $code,
            'data' => null,
            'msg' => $msg,
            'errors' => $errors,
        ]);
    }

    public static function validation(array $errors, string $msg = ''): JsonResponse
    {
        $first = $msg !== '' ? $msg : (string) (collect($errors)->flatten()->first() ?? '参数错误');

        return self::fail($first, 400, array_values($errors));
    }

    public static function unauthenticated(string $msg = '未登录'): JsonResponse
    {
        return self::fail($msg, 0);
    }
}
