<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\AppSetting;
use App\Models\Dosen;
use App\Models\StaffProfile;
use App\Support\PhoneNumberService;
use App\Support\OtpDeliveryService;
use App\Support\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        AppSetting::ensureDefaults();

        $user = $request->user()->load([
            'mahasiswa.programStudi.kaprodi.user',
            'mahasiswa.dosenWali.user',
            'dosen.programStudi.kaprodi.user',
            'staffProfile',
        ]);

        return view('profile.edit', [
            'user' => $user,
            'availableDosenWali' => Dosen::with('programStudi')
                ->when($user->mahasiswa?->program_studi_id, fn ($query, $prodiId) => $query->where('program_studi_id', $prodiId))
                ->orderBy('nama')
                ->get(),
            'campusContact' => [
                'campus_name' => AppSetting::value('campus_name'),
                'campus_leader_name' => AppSetting::value('campus_leader_name'),
                'campus_leader_title' => AppSetting::value('campus_leader_title'),
                'campus_leader_email' => AppSetting::value('campus_leader_email'),
                'campus_leader_phone' => AppSetting::value('campus_leader_phone'),
            ],
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request, PhoneNumberService $phoneNumbers): RedirectResponse
    {
        $user = $request->user()->loadMissing(['mahasiswa', 'dosen', 'staffProfile']);
        $validated = $request->validated();
        $user->fill([
            'name' => $validated['name'],
            'username' => $validated['username'] ?? null,
            'email' => $validated['email'],
            'phone' => filled($validated['phone'] ?? null) ? $phoneNumbers->normalize($validated['phone']) : null,
            'recovery_email' => $validated['recovery_email'] ?? null,
            'recovery_phone' => $validated['recovery_phone'] ?? null,
            'two_factor_enabled' => $request->boolean('two_factor_enabled'),
        ]);

        if ($request->hasFile('profile_photo')) {
            $storedPath = $request->file('profile_photo')->store('profile-photos', 'public');
            $this->applyProfilePhoto($user, $storedPath);
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
        $this->syncRoleSpecificProfile($request, $user, $validated);

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->hasAnyRole(['superadmin', 'baak', 'dosen', 'mahasiswa']) || $user->mahasiswa || $user->dosen) {
            return Redirect::route('profile.edit')->withErrors([
                'account' => 'Akun akademik kampus tidak dapat dihapus sendiri. Hubungi superadmin jika membutuhkan penonaktifan akun.',
            ], 'userDeletion');
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function sendContactOtp(Request $request, OtpService $otpService, OtpDeliveryService $deliveryService): RedirectResponse
    {
        $validated = $request->validate([
            'channel' => ['required', 'in:email'],
        ]);

        $user = $request->user();
        $channel = $validated['channel'];
        $target = $user->email;

        if (! $target) {
            throw ValidationException::withMessages([
                'channel' => 'Email utama belum diisi pada profil.',
            ]);
        }

        [, $code] = $otpService->issue($user, 'verify_email', 'email', $target);

        try {
            $deliveryService->send(
                $user,
                'email',
                $target,
                $code,
                'Kode Verifikasi Email SIAKAD',
                'Gunakan kode ini untuk memverifikasi email utama akun SIAKAD Anda.'
            );
        } catch (RuntimeException $exception) {
            return back()->withErrors([
                'channel' => $exception->getMessage(),
            ]);
        }

        return back()->with('success', 'Kode OTP email berhasil dikirim.');
    }

    public function verifyContactOtp(Request $request, OtpService $otpService): RedirectResponse
    {
        $validated = $request->validate([
            'channel' => ['required', 'in:email'],
            'otp_code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();
        $target = $user->email;
        $purpose = 'verify_email';

        $otp = $otpService->verify($user, $purpose, 'email', $validated['otp_code'], $target);

        if (! $otp) {
            throw ValidationException::withMessages([
                'otp_code' => 'Kode OTP tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        $user->forceFill(['email_verified_at' => now()])->save();

        return back()->with('success', 'Email utama berhasil diverifikasi.');
    }

    private function syncRoleSpecificProfile(Request $request, $user, array $validated): void
    {
        if ($user->mahasiswa) {
            $mahasiswaData = $validated['mahasiswa'] ?? [];
            $profileData = $mahasiswaData['profile_data'] ?? [];
            $profileData['documents'] = $this->syncProfileDocuments(
                $request,
                data_get($user->mahasiswa->profile_data, 'documents', []),
                'mahasiswa.documents',
                'mahasiswa-documents'
            );

            $user->mahasiswa->update([
                'nama' => $user->name,
                'nama_panggilan' => $mahasiswaData['nama_panggilan'] ?? null,
                'tempat_lahir' => $mahasiswaData['tempat_lahir'] ?? null,
                'tanggal_lahir' => $mahasiswaData['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $mahasiswaData['jenis_kelamin'] ?? null,
                'agama' => $mahasiswaData['agama'] ?? null,
                'email_kampus' => $mahasiswaData['email_kampus'] ?? null,
                'dosen_wali_id' => $mahasiswaData['dosen_wali_id'] ?? null,
                'profile_data' => $profileData,
            ]);
        }

        if ($user->dosen) {
            $dosenData = $validated['dosen'] ?? [];
            $profileData = $dosenData['profile_data'] ?? [];
            $profileData['documents'] = $this->syncProfileDocuments(
                $request,
                data_get($user->dosen->profile_data, 'documents', []),
                'dosen.documents',
                'dosen-documents'
            );

            $user->dosen->update([
                'nama' => $user->name,
                'gelar_depan' => $dosenData['gelar_depan'] ?? null,
                'gelar_belakang' => $dosenData['gelar_belakang'] ?? null,
                'nama_tanpa_gelar' => $dosenData['nama_tanpa_gelar'] ?? null,
                'tempat_lahir' => $dosenData['tempat_lahir'] ?? null,
                'tanggal_lahir' => $dosenData['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $dosenData['jenis_kelamin'] ?? null,
                'agama' => $dosenData['agama'] ?? null,
                'status_kepegawaian' => $dosenData['status_kepegawaian'] ?? null,
                'jabatan_akademik' => $dosenData['jabatan_akademik'] ?? null,
                'pangkat_golongan' => $dosenData['pangkat_golongan'] ?? null,
                'status_aktif' => $dosenData['status_aktif'] ?? null,
                'profile_data' => $profileData,
            ]);
        }

        if ($user->hasAnyRole(['baak', 'superadmin'])) {
            $staffData = $validated['staff'] ?? [];
            $existingDocuments = data_get($user->staffProfile?->profile_data, 'documents', []);
            $profileData = $staffData['profile_data'] ?? [];
            $profileData['documents'] = $this->syncProfileDocuments(
                $request,
                $existingDocuments,
                'staff.documents',
                'staff-documents'
            );

            $user->staffProfile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'display_name' => $staffData['display_name'] ?? $user->name,
                    'staff_code' => $staffData['staff_code'] ?? null,
                    'tempat_lahir' => $staffData['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $staffData['tanggal_lahir'] ?? null,
                    'jenis_kelamin' => $staffData['jenis_kelamin'] ?? null,
                    'agama' => $staffData['agama'] ?? null,
                    'jabatan' => $staffData['jabatan'] ?? null,
                    'unit_kerja' => $staffData['unit_kerja'] ?? null,
                    'status_kepegawaian' => $staffData['status_kepegawaian'] ?? null,
                    'contact_email' => $staffData['contact_email'] ?? $user->email,
                    'contact_phone' => $staffData['contact_phone'] ?? $user->phone,
                    'profile_data' => $profileData,
                ]
            );
        }
    }

    private function applyProfilePhoto($user, string $storedPath): void
    {
        if ($user->mahasiswa) {
            if ($user->mahasiswa->foto_path) {
                Storage::disk('public')->delete($user->mahasiswa->foto_path);
            }

            $user->mahasiswa->update(['foto_path' => $storedPath]);

            return;
        }

        if ($user->dosen) {
            if ($user->dosen->foto_path) {
                Storage::disk('public')->delete($user->dosen->foto_path);
            }

            $user->dosen->update(['foto_path' => $storedPath]);

            return;
        }

        $staffProfile = $user->staffProfile ?: $user->staffProfile()->make(['user_id' => $user->id]);

        if ($staffProfile->photo_path) {
            Storage::disk('public')->delete($staffProfile->photo_path);
        }

        $staffProfile->photo_path = $storedPath;
        $staffProfile->save();
    }

    private function syncProfileDocuments(Request $request, array $existingDocuments, string $inputRoot, string $directory): array
    {
        $documents = $existingDocuments;
        $uploadedFiles = data_get($request->allFiles(), $inputRoot, []);

        foreach ($uploadedFiles as $key => $file) {
            if (! $file) {
                continue;
            }

            if (! empty($documents[$key])) {
                Storage::disk('public')->delete($documents[$key]);
            }

            $documents[$key] = $file->store($directory, 'public');
        }

        return $documents;
    }
}
