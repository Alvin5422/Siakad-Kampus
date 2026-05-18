<?php

namespace App\Http\Middleware;

use App\Models\ApiAccessToken;
use App\Support\Api\ApiErrorResponder;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = (string) $request->header('Authorization');

        if (! preg_match('/Bearer\s+(.+)/i', $header, $matches)) {
            return ApiErrorResponder::make(
                'Token API tidak ditemukan.',
                401,
                'API_TOKEN_MISSING'
            );
        }

        $plainTextToken = trim($matches[1]);
        $token = ApiAccessToken::findValidToken($plainTextToken);

        if (! $token || ! $token->user || ! $token->user->can_login) {
            return ApiErrorResponder::make(
                'Token API tidak valid atau sudah kedaluwarsa.',
                401,
                'API_TOKEN_INVALID'
            );
        }

        $token->forceFill(['last_used_at' => now()])->save();

        Auth::setUser($token->user);
        $request->setUserResolver(fn () => $token->user);
        $request->attributes->set('current_api_token', $token);

        return $next($request);
    }
}
