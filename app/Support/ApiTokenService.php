<?php

namespace App\Support;

use App\Models\ApiAccessToken;
use App\Models\User;
use Illuminate\Support\Str;

class ApiTokenService
{
    public function issue(User $user, string $name, ?string $ipAddress = null, ?string $userAgent = null, ?int $ttlMinutes = 10080): array
    {
        $plainTextToken = Str::random(64);

        $token = ApiAccessToken::create([
            'user_id' => $user->id,
            'name' => $name,
            'token_hash' => bcrypt($plainTextToken),
            'last_eight' => substr($plainTextToken, -8),
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'expires_at' => $ttlMinutes ? now()->addMinutes($ttlMinutes) : null,
        ]);

        return [$plainTextToken, $token];
    }
}
