<?php

namespace App\Http\Middleware;

use App\Support\Api\ApiErrorResponder;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasAnyRole($roles)) {
            return ApiErrorResponder::make(
                'Anda tidak memiliki akses ke endpoint API ini.',
                403,
                'API_ROLE_FORBIDDEN'
            );
        }

        return $next($request);
    }
}
