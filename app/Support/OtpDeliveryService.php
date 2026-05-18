<?php

namespace App\Support;

use App\Mail\OtpCodeMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class OtpDeliveryService
{
    public function send(User $user, string $channel, string $target, string $code, string $title, string $messageBody, int $minutesToExpire = 10): void
    {
        if ($channel === 'email') {
            Mail::to($target)->send(new OtpCodeMail($title, $code, $messageBody, $minutesToExpire));
            return;
        }

        throw new RuntimeException('Kanal OTP tidak dikenali.');
    }
}
