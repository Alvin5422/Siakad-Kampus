<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        AppSetting::ensureDefaults();

        $settings = AppSetting::orderBy('group')
            ->orderBy('label')
            ->get()
            ->groupBy('group');

        $channelReadiness = [
            'mail' => $this->mailChannelReadiness(),
            'admin' => $this->adminFallbackReadiness(),
        ];

        return view('superadmin.settings.index', compact('settings', 'channelReadiness'));
    }

    public function update(Request $request)
    {
        AppSetting::ensureDefaults();
        $before = AppSetting::query()->pluck('value', 'key');

        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.app_name' => ['required', 'string', 'max:120'],
            'settings.campus_name' => ['required', 'string', 'max:150'],
            'settings.campus_address' => ['nullable', 'string', 'max:500'],
            'settings.campus_phone' => ['nullable', 'string', 'max:50'],
            'settings.campus_email' => ['nullable', 'email', 'max:120'],
            'settings.campus_leader_name' => ['nullable', 'string', 'max:150'],
            'settings.campus_leader_title' => ['nullable', 'string', 'max:150'],
            'settings.campus_leader_email' => ['nullable', 'email', 'max:120'],
            'settings.campus_leader_phone' => ['nullable', 'string', 'max:50'],
            'settings.default_max_sks' => ['required', 'integer', 'min:1', 'max:30'],
            'settings.graduation_min_sks' => ['required', 'integer', 'min:1', 'max:200'],
            'settings.graduation_min_ipk' => ['required', 'numeric', 'min:0', 'max:4'],
            'settings.allow_student_krs' => ['nullable', 'boolean'],
            'settings.krs_start_date' => ['nullable', 'date'],
            'settings.krs_end_date' => ['nullable', 'date', 'after_or_equal:settings.krs_start_date'],
            'settings.krs_approval_role' => ['required', 'in:baak,superadmin,baak_superadmin'],
            'settings.allow_grade_input' => ['nullable', 'boolean'],
            'settings.grade_input_start_date' => ['nullable', 'date'],
            'settings.grade_input_end_date' => ['nullable', 'date', 'after_or_equal:settings.grade_input_start_date'],
            'settings.maintenance_message' => ['nullable', 'string', 'max:1000'],
            'settings.student_portal_notice' => ['nullable', 'string', 'max:1000'],
        ]);

        $payload = $validated['settings'];
        $payload['allow_student_krs'] = (string) ($request->boolean('settings.allow_student_krs') ? 1 : 0);
        $payload['allow_grade_input'] = (string) ($request->boolean('settings.allow_grade_input') ? 1 : 0);

        foreach (AppSetting::definitions() as $key => $meta) {
            AppSetting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'value' => (string) ($payload[$key] ?? $meta['value']),
                    'type' => $meta['type'],
                    'label' => $meta['label'],
                    'group' => $meta['group'],
                    'description' => $meta['description'],
                ]
            );
        }

        $notificationsUrl = route('notifications.index');

        if (
            ($before['allow_student_krs'] ?? null) !== $payload['allow_student_krs']
            || ($before['krs_start_date'] ?? null) !== ($payload['krs_start_date'] ?? null)
            || ($before['krs_end_date'] ?? null) !== ($payload['krs_end_date'] ?? null)
            || ($before['krs_approval_role'] ?? null) !== ($payload['krs_approval_role'] ?? null)
        ) {
            SystemNotifier::notifyRoles(
                ['mahasiswa', 'baak', 'superadmin'],
                'Pengaturan KRS Diperbarui',
                'Periode atau aturan approval KRS baru saja diperbarui oleh superadmin.',
                'info',
                $notificationsUrl,
                ['scope' => 'krs_settings']
            );
        }

        if (
            ($before['allow_grade_input'] ?? null) !== $payload['allow_grade_input']
            || ($before['grade_input_start_date'] ?? null) !== ($payload['grade_input_start_date'] ?? null)
            || ($before['grade_input_end_date'] ?? null) !== ($payload['grade_input_end_date'] ?? null)
        ) {
            SystemNotifier::notifyRoles(
                ['dosen', 'baak', 'superadmin'],
                'Pengaturan Input Nilai Diperbarui',
                'Periode input nilai baru saja diperbarui oleh superadmin.',
                'info',
                $notificationsUrl,
                ['scope' => 'grade_settings']
            );
        }

        if (
            ($before['maintenance_message'] ?? null) !== ($payload['maintenance_message'] ?? null)
            || ($before['student_portal_notice'] ?? null) !== ($payload['student_portal_notice'] ?? null)
        ) {
            SystemNotifier::notifyRoles(
                ['mahasiswa', 'dosen', 'baak', 'superadmin', 'operator_informasi'],
                'Informasi Sistem Diperbarui',
                'Ada pengumuman atau informasi sistem baru dari superadmin. Silakan cek pusat notifikasi.',
                'warning',
                $notificationsUrl,
                ['scope' => 'system_notice']
            );
        }

        activityLog(
            'settings-save',
            'Pengaturan sistem diperbarui',
            'Pengaturan umum, notifikasi, dan periode akademik berhasil disimpan.',
            'success'
        );

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    private function mailChannelReadiness(): array
    {
        $mailer = config('mail.default');
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');

        if (! $mailer) {
            return [
                'status' => 'not_configured',
                'label' => 'Belum Siap',
                'tone' => 'red',
                'summary' => 'Mailer default belum diatur.',
                'details' => [
                    'Isi MAIL_MAILER, MAIL_FROM_ADDRESS, dan MAIL_FROM_NAME di file .env.',
                ],
            ];
        }

        if ($mailer === 'log') {
            return [
                'status' => app()->environment('production') ? 'warning' : 'simulated',
                'label' => app()->environment('production') ? 'Perlu Mailer Nyata' : 'Mode Simulasi',
                'tone' => app()->environment('production') ? 'amber' : 'blue',
                'summary' => app()->environment('production')
                    ? 'Produksi tidak disarankan memakai MAIL_MAILER=log.'
                    : 'OTP email akan dicatat ke log, belum benar-benar dikirim ke inbox.',
                'details' => [
                    'Set MAIL_MAILER ke smtp, ses, resend, atau postmark untuk pengiriman nyata.',
                    'Pastikan MAIL_FROM_ADDRESS dan MAIL_FROM_NAME sudah diisi.',
                ],
            ];
        }

        $details = [];
        $ready = filled($fromAddress) && filled($fromName);

        if (! filled($fromAddress)) {
            $details[] = 'MAIL_FROM_ADDRESS belum diisi.';
        }

        if (! filled($fromName)) {
            $details[] = 'MAIL_FROM_NAME belum diisi.';
        }

        if ($mailer === 'smtp') {
            $host = config('mail.mailers.smtp.host');
            $port = config('mail.mailers.smtp.port');

            if (! filled($host)) {
                $details[] = 'MAIL_HOST belum diisi.';
            }

            if (! filled($port)) {
                $details[] = 'MAIL_PORT belum diisi.';
            }

            $ready = $ready && filled($host) && filled($port);
        }

        if ($mailer === 'ses') {
            $key = config('services.ses.key');
            $secret = config('services.ses.secret');
            $region = config('services.ses.region');

            if (! filled($key) || ! filled($secret) || ! filled($region)) {
                $details[] = 'AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, dan AWS_DEFAULT_REGION harus lengkap.';
            }

            $ready = $ready && filled($key) && filled($secret) && filled($region);
        }

        if ($mailer === 'resend' && ! filled(config('services.resend.key'))) {
            $details[] = 'RESEND_API_KEY belum diisi.';
            $ready = false;
        }

        if ($mailer === 'postmark' && ! filled(config('services.postmark.key'))) {
            $details[] = 'POSTMARK_API_KEY belum diisi.';
            $ready = false;
        }

        return [
            'status' => $ready ? 'ready' : 'warning',
            'label' => $ready ? 'Siap Dipakai' : 'Perlu Dilengkapi',
            'tone' => $ready ? 'emerald' : 'amber',
            'summary' => $ready
                ? 'OTP email siap dikirim memakai mailer ' . Str::upper($mailer) . '.'
                : 'Masih ada konfigurasi email yang perlu dilengkapi sebelum OTP email dipakai penuh.',
            'details' => $ready
                ? [
                    'Mailer aktif: ' . Str::upper($mailer),
                    'Pengirim: ' . $fromName . ' <' . $fromAddress . '>',
                ]
                : $details,
        ];
    }

    private function adminFallbackReadiness(): array
    {
        return [
            'status' => 'ready',
            'label' => 'Siap Dipakai',
            'tone' => 'emerald',
            'summary' => 'Fallback reset password melalui superadmin selalu tersedia saat user tidak bisa mengakses email.',
            'details' => [
                'Superadmin dapat membuat OTP manual dari detail user.',
                'Gunakan jalur ini hanya setelah identitas user diverifikasi langsung di kampus.',
                'Simpan SOP verifikasi identitas agar reset manual tetap aman.',
            ],
        ];
    }
}
