<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Api\ApiResponse;
use App\Support\ApiTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    use ApiResponse;

    public function login(Request $request, ApiTokenService $tokens): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::query()
            ->where('email', $validated['email'])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password tidak valid.'],
            ]);
        }

        if (! $user->can_login) {
            throw ValidationException::withMessages([
                'email' => ['Akun Anda sedang tidak aktif. Silakan hubungi administrator.'],
            ]);
        }

        [$plainTextToken, $accessToken] = $tokens->issue(
            $user,
            $validated['device_name'] ?? 'API Client',
            $request->ip(),
            (string) $request->userAgent()
        );

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        return $this->success([
            'token' => $plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => $accessToken->expires_at?->toIso8601String(),
            'user' => $this->transformUser($user),
        ], 'Login API berhasil.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success([
            'user' => $this->transformUser($request->user()),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->attributes->get('current_api_token');

        if ($token) {
            $token->delete();
        }

        return $this->success([], 'Token API berhasil dicabut.');
    }

    private function transformUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->primary_role,
            'status' => $user->status,
            'is_active' => $user->is_active,
            'last_login_at' => $user->last_login_at?->toIso8601String(),
        ];
    }
}
