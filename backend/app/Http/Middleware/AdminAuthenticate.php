<?php

namespace App\Http\Middleware;

use App\Models\UserToken;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 管理后台认证：复用 user_tokens 令牌，要求对应账号是管理员。
 */
class AdminAuthenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('user') ?: $request->bearerToken();

        if (! $token) {
            return ApiResponse::unauthenticated('请先登录管理后台');
        }

        $record = UserToken::with('user.role')->where('token', $token)->first();

        if (! $record || ! $record->user || ! $record->user->is_admin) {
            return ApiResponse::unauthenticated('请先登录管理后台');
        }

        if ($record->expires_at && $record->expires_at->isPast()) {
            $record->delete();

            return ApiResponse::unauthenticated('登录已过期，请重新登录');
        }

        $request->attributes->set('admin_user', $record->user);
        $request->attributes->set('admin_token', $record);

        return $next($request);
    }
}
