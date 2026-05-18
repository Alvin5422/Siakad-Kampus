<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OneTimePasscode extends Model
{
    protected $fillable = [
        'user_id',
        'purpose',
        'channel',
        'target',
        'code_hash',
        'expires_at',
        'used_at',
        'attempts',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
            'meta' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeValid($query)
    {
        return $query->whereNull('used_at')
            ->where('expires_at', '>', now());
    }
}
