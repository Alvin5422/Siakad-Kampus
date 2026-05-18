<?php

namespace Tests\Feature;

use App\Mail\OtpCodeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProfileOtpVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_verify_email_with_otp_from_profile(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'verify-email@example.com',
        ]);

        $this->actingAs($user)
            ->post(route('profile.contact-otp.send'), [
                'channel' => 'email',
            ])
            ->assertSessionHasNoErrors();

        $otpCode = null;

        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use (&$otpCode) {
            $otpCode = $mail->code;
            return true;
        });

        $this->actingAs($user)
            ->post(route('profile.contact-otp.verify'), [
                'channel' => 'email',
                'otp_code' => $otpCode,
            ])
            ->assertSessionHasNoErrors();

        $this->assertNotNull($user->fresh()->email_verified_at);
    }
}
