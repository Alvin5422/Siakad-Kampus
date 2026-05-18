<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(base_path('routes/superadmin.php'));

            Route::middleware('web')
                ->group(base_path('routes/baak.php'));

            Route::middleware('web')
                ->group(base_path('routes/dosen.php'));

            Route::middleware('web')
                ->group(base_path('routes/mahasiswa.php'));
        },
    )
        ->withMiddleware(function (Middleware $middleware): void {

            $middleware->alias([
                'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
                'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
                'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
                'api.token' => \App\Http\Middleware\AuthenticateApiToken::class,
                'api.role' => \App\Http\Middleware\EnsureApiRole::class,
            ]);

        })
        ->withExceptions(function (Exceptions $exceptions): void {
            $exceptions->render(function (ValidationException $exception, Request $request) {
                if (! $request->is('api/v1/*')) {
                    return null;
                }

                return \App\Support\Api\ApiErrorResponder::make(
                    'Validasi request gagal.',
                    422,
                    'API_VALIDATION_ERROR',
                    $exception->errors()
                );
            });

            $exceptions->render(function (HttpExceptionInterface $exception, Request $request) {
                if (! $request->is('api/v1/*')) {
                    return null;
                }

                $status = $exception->getStatusCode();
                $message = match ($status) {
                    404 => 'Endpoint API yang diminta tidak ditemukan.',
                    405 => 'Metode HTTP tidak diizinkan untuk endpoint API ini.',
                    429 => 'Terlalu banyak permintaan ke API. Silakan coba lagi nanti.',
                    default => $exception->getMessage() ?: 'Terjadi kesalahan pada API.',
                };

                $code = match ($status) {
                    404 => 'API_ENDPOINT_NOT_FOUND',
                    405 => 'API_METHOD_NOT_ALLOWED',
                    429 => 'API_RATE_LIMITED',
                    403 => 'API_FORBIDDEN',
                    default => 'API_HTTP_ERROR',
                };

                return \App\Support\Api\ApiErrorResponder::make($message, $status, $code);
            });

            $exceptions->render(function (\Throwable $exception, Request $request) {
                if (! $request->is('api/v1/*')) {
                    return null;
                }

                return \App\Support\Api\ApiErrorResponder::make(
                    app()->hasDebugModeEnabled() ? $exception->getMessage() : 'Terjadi kesalahan internal pada API.',
                    500,
                    'API_INTERNAL_ERROR'
                );
            });
        })
        ->create();
