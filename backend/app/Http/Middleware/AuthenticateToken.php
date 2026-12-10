<?php

namespace App\Http\Middleware;

use App\Models\UserToken;
use App\Support\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * 读取请求头 user（或 Authorization: Bearer）中的登录令牌，
 * 校验通过后把当前用户放到 request attribute 上。
 */
class AuthenticateToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('user') ?: $request->bearerToken();

        if (! $token) {
            return ApiResponse::unauthenticated();
        }

        $record = UserToken::with('user')->where('token', $token)->first();

        if (! $record || ! $record->user) {
            return ApiResponse::unauthenticated();
        }

        if ($record->expires_at && $record->expires_at->isPast()) {
            $record->delete();

            return ApiResponse::unauthenticated('登录已过期，请重新登录');
        }

        $request->attributes->set('auth_user', $record->user);
        $request->attributes->set('auth_token', $record);

        return $next($request);
    }
}
