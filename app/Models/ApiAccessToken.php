<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class ApiAccessToken extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'token_hash',
        'last_eight',
        'ip_address',
        'user_agent',
        'expires_at',
        'last_used_at',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'last_used_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function findValidToken(string $plainTextToken): ?self
    {
        $lastEight = substr($plainTextToken, -8);

        return static::query()
            ->with('user.roles')
            ->where('last_eight', $lastEight)
            ->whereNull('revoked_at')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->get()
            ->first(fn (self $token) => Hash::check($plainTextToken, $token->token_hash));
    }
}
