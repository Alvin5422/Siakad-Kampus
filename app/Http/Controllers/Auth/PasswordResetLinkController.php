<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\OtpDeliveryService;
use App\Support\OtpService;
use App\Support\UserIdentifierLookup;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;
use RuntimeException;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request, UserIdentifierLookup $lookup, OtpService $otpService, OtpDeliveryService $deliveryService): RedirectResponse
    {
        $request->validate([
            'identifier' => ['required', 'string', 'max:100'],
            'channel' => ['required', 'in:email,admin'],
            'contact' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $lookup->find((string) $request->identifier);

        if (! $user) {
            throw ValidationException::withMessages([
                'identifier' => 'Identitas pengguna tidak ditemukan.',
            ]);
        }

        $channel = $request->string('channel')->value();

        if ($channel === 'admin') {
            return back()
                ->withInput($request->only('identifier', 'channel'))
                ->with('status', 'Silakan minta OTP manual dari superadmin, lalu masukkan kode tersebut di form reset password.');
        }

        [$target, $errorMessage] = $this->resolveVerifiedTarget($user, $request->string('contact')->value());

        if (! $target) {
            throw ValidationException::withMessages([
                'contact' => $errorMessage,
            ]);
        }

        [, $code] = $otpService->issue($user, 'password_reset_email', 'email', $target);

        try {
            $deliveryService->send(
                $user,
                'email',
                $target,
                $code,
                'Kode OTP Reset Password SIAKAD',
                'Gunakan kode OTP ini untuk melanjutkan reset password akun SIAKAD Anda.'
            );
        } catch (RuntimeException $exception) {
            return back()
                ->withInput($request->only('identifier', 'channel', 'contact'))
                ->withErrors(['contact' => $exception->getMessage()]);
        }

        return back()
            ->withInput($request->only('identifier', 'channel', 'contact'))
            ->with('status', 'Kode OTP berhasil dikirim melalui email.')
            ->with('otp_requested', true);
    }

    public function resetWithOtp(Request $request, UserIdentifierLookup $lookup, OtpService $otpService): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:100'],
            'channel' => ['required', 'in:email,admin'],
            'contact' => ['nullable', 'string', 'max:255'],
            'otp_code' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Rules\Password::min(8)->letters()->mixedCase()->numbers()->symbols()],
        ]);

        $user = $lookup->find($validated['identifier']);

        if (! $user) {
            throw ValidationException::withMessages([
                'identifier' => 'Identitas pengguna tidak ditemukan.',
            ]);
        }

        $channel = $validated['channel'];
        $target = null;
        $purpose = match ($channel) {
            'email' => 'password_reset_email',
            default => 'password_reset_admin',
        };

        if ($channel === 'email') {
            [$target, $errorMessage] = $this->resolveVerifiedTarget($user, $validated['contact'] ?? null);

            if (! $target) {
                throw ValidationException::withMessages([
                    'contact' => $errorMessage,
                ]);
            }
        }

        $otp = $otpService->verify($user, $purpose, $channel, $validated['otp_code'], $target);

        if (! $otp) {
            throw ValidationException::withMessages([
                'otp_code' => 'Kode OTP tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        event(new PasswordReset($user));

        return redirect()->route('login')->with('status', 'Password berhasil direset. Silakan login dengan password baru Anda.');
    }

    private function resolveVerifiedTarget(User $user, ?string $inputContact): array
    {
        if (! $user->email || ! $user->email_verified_at) {
            return [null, 'Email utama belum diverifikasi pada profil.'];
        }

        if (strcasecmp($user->email, (string) $inputContact) !== 0) {
            return [null, 'Email yang dimasukkan harus sama dengan email utama yang sudah diverifikasi.'];
        }

        return [$user->email, null];
    }
}
