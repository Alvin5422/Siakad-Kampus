<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $title,
        public string $code,
        public string $messageBody,
        public int $minutesToExpire
    ) {
    }

    public function build(): self
    {
        return $this->subject($this->title)
            ->view('emails.otp-code');
    }
}
