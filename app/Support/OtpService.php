<?php

namespace App\Support;

use App\Models\OneTimePasscode;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function issue(User $user, string $purpose, string $channel, ?string $target = null, array $meta = [], int $minutes = 10): array
    {
        OneTimePasscode::query()
            ->where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->where('channel', $channel)
            ->whereNull('used_at')
            ->delete();

        $code = (string) random_int(100000, 999999);

        $otp = OneTimePasscode::create([
            'user_id' => $user->id,
            'purpose' => $purpose,
            'channel' => $channel,
            'target' => $target,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes($minutes),
            'meta' => $meta,
        ]);

        return [$otp, $code];
    }

    public function verify(User $user, string $purpose, string $channel, string $code, ?string $target = null): ?OneTimePasscode
    {
        $otp = OneTimePasscode::query()
            ->valid()
            ->where('user_id', $user->id)
            ->where('purpose', $purpose)
            ->where('channel', $channel)
            ->when($target !== null, fn ($query) => $query->where('target', $target))
            ->latest('id')
            ->first();

        if (! $otp) {
            return null;
        }

        $otp->increment('attempts');

        if (! Hash::check($code, $otp->code_hash)) {
            return null;
        }

        $otp->forceFill(['used_at' => now()])->save();

        return $otp;
    }
}
