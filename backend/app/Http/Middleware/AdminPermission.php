<?php

namespace App\Http\Middleware;

use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 管理后台权限校验，多个权限标识用逗号分隔，满足任意一个即放行。
 */
class AdminPermission
{
    public function handle(Request $request, Closure $next, string $codes): Response
    {
        $user = $request->attributes->get('admin_user');

        if (! $user) {
            return ApiResponse::unauthenticated('请先登录管理后台');
        }

        foreach (explode(',', $codes) as $code) {
            if ($user->hasPermission(trim($code))) {
                return $next($request);
            }
        }

        return ApiResponse::fail('没有操作权限', 2);
    }
}
