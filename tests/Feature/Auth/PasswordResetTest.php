<?php

namespace Tests\Feature\Auth;

use App\Mail\OtpCodeMail;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use App\Support\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
        $response->assertSee('Reset Password dengan OTP');
        $response->assertDontSee('Minta OTP via WhatsApp');
    }

    public function test_password_reset_otp_can_be_requested_via_verified_email(): void
    {
        Mail::fake();

        [$user, $mahasiswa] = $this->createMahasiswaUser();
        $user->forceFill(['email_verified_at' => now()])->save();

        $response = $this->post('/forgot-password', [
            'identifier' => $mahasiswa->nim,
            'channel' => 'email',
            'contact' => $user->email,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('status');

        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use ($user) {
            return $mail->hasTo($user->email)
                && $mail->title === 'Kode OTP Reset Password SIAKAD';
        });
    }

    public function test_password_can_be_reset_with_valid_email_otp(): void
    {
        Mail::fake();

        [$user, $mahasiswa] = $this->createMahasiswaUser();
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->post('/forgot-password', [
            'identifier' => $mahasiswa->nim,
            'channel' => 'email',
            'contact' => $user->email,
        ])->assertSessionHasNoErrors();

        $otpCode = null;

        Mail::assertSent(OtpCodeMail::class, function (OtpCodeMail $mail) use (&$otpCode) {
            $otpCode = $mail->code;
            return true;
        });

        $response = $this->post(route('password.otp.reset'), [
            'identifier' => $mahasiswa->nim,
            'channel' => 'email',
            'contact' => $user->email,
            'otp_code' => $otpCode,
            'password' => 'Baru1234!',
            'password_confirmation' => 'Baru1234!',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'Baru1234!',
        ])->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_password_can_be_reset_with_manual_admin_otp(): void
    {
        [$user, $mahasiswa] = $this->createMahasiswaUser();

        [, $code] = app(OtpService::class)->issue(
            $user,
            'password_reset_admin',
            'admin',
            'manual-admin'
        );

        $response = $this->post(route('password.otp.reset'), [
            'identifier' => $mahasiswa->nim,
            'channel' => 'admin',
            'otp_code' => $code,
            'password' => 'Admin1234!',
            'password_confirmation' => 'Admin1234!',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('login'));
    }

    public function test_reset_password_screen_can_still_be_rendered_with_token_route(): void
    {
        $response = $this->get('/reset-password/dummy-token');

        $response->assertStatus(200);
    }

    private function createMahasiswaUser(): array
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'email' => 'mahasiswa-reset@example.com',
            'phone' => '081234567890',
        ]);
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $mahasiswa = Mahasiswa::create([
            'user_id' => $user->id,
            'program_studi_id' => $programStudi->id,
            'nim' => '20269999',
            'nama' => 'Mahasiswa Reset',
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);

        return [$user, $mahasiswa];
    }
}
