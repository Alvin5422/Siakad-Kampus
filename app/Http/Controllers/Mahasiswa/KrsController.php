<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\StaffProfile;
use App\Models\TahunAkademik;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KrsController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()?->mahasiswa;
        abort_unless($mahasiswa, 403);

        AppSetting::ensureDefaults();

        $tahunAktif = TahunAkademik::where('is_active', true)->first();
        $krsAktif = null;
        $kelasKuliahs = collect();
        $maxSks = AppSetting::value('default_max_sks', 24);
        $krsEnabled = AppSetting::value('allow_student_krs', true);
        $krsStartDate = AppSetting::value('krs_start_date');
        $krsEndDate = AppSetting::value('krs_end_date');
        $krsWindowOpen = $this->isKrsWindowOpen($krsEnabled, $krsStartDate, $krsEndDate);
        $contactCards = $this->buildContactCards($mahasiswa);

        if ($tahunAktif) {
            $krsAktif = Krs::with([
                'tahunAkademik',
                'details.kelasKuliah.mataKuliah',
                'details.kelasKuliah.dosen',
            ])
                ->where('mahasiswa_id', $mahasiswa->id)
                ->where('tahun_akademik_id', $tahunAktif->id)
                ->first();

            $kelasKuliahs = KelasKuliah::with(['mataKuliah', 'dosen'])
                ->withCount('details')
                ->where('is_active', true)
                ->where('program_studi_id', $mahasiswa->program_studi_id)
                ->where('tahun_akademik_id', $tahunAktif->id)
                ->orderByRaw($this->hariOrderExpression())
                ->orderBy('jam_mulai')
                ->get();
        }

        return view('mahasiswa.krs.index', compact(
            'mahasiswa',
            'tahunAktif',
            'krsAktif',
            'kelasKuliahs',
            'maxSks',
            'krsEnabled',
            'krsStartDate',
            'krsEndDate',
            'krsWindowOpen',
            'contactCards'
        ));
    }

    public function saveDraft(Request $request)
    {
        return $this->persistKrs($request, 'draft', 'Draft KRS berhasil disimpan.');
    }

    public function submit(Request $request)
    {
        return $this->persistKrs($request, 'diajukan', 'KRS berhasil diajukan ke BAAK.');
    }

    private function persistKrs(Request $request, string $status, string $message)
    {
        $mahasiswa = Auth::user()?->mahasiswa;
        abort_unless($mahasiswa, 403);

        AppSetting::ensureDefaults();

        $krsEnabled = AppSetting::value('allow_student_krs', true);
        $krsStartDate = AppSetting::value('krs_start_date');
        $krsEndDate = AppSetting::value('krs_end_date');

        if (! $this->isKrsWindowOpen($krsEnabled, $krsStartDate, $krsEndDate)) {
            throw ValidationException::withMessages([
                'kelas_kuliah_ids' => $this->buildKrsUnavailableMessage($krsEnabled, $krsStartDate, $krsEndDate),
            ]);
        }

        $tahunAktif = TahunAkademik::where('is_active', true)->first();
        if (! $tahunAktif) {
            throw ValidationException::withMessages([
                'kelas_kuliah_ids' => 'Belum ada tahun akademik aktif.',
            ]);
        }

        $validated = $request->validate([
            'kelas_kuliah_ids' => ['required', 'array', 'min:1'],
            'kelas_kuliah_ids.*' => ['integer', 'exists:kelas_kuliahs,id'],
        ]);

        DB::transaction(function () use ($validated, $mahasiswa, $tahunAktif, $status) {
            $kelasKuliahIds = collect($validated['kelas_kuliah_ids'])
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            if ($kelasKuliahIds->count() !== count($validated['kelas_kuliah_ids'])) {
                throw ValidationException::withMessages([
                    'kelas_kuliah_ids' => 'Daftar kelas tidak boleh duplikat.',
                ]);
            }

            $kelasKuliahs = KelasKuliah::with('mataKuliah')
                ->withCount('details')
                ->whereIn('id', $kelasKuliahIds)
                ->get();

            if ($kelasKuliahs->count() !== $kelasKuliahIds->count()) {
                throw ValidationException::withMessages([
                    'kelas_kuliah_ids' => 'Ada kelas yang tidak ditemukan.',
                ]);
            }

            $krs = Krs::firstOrNew([
                'mahasiswa_id' => $mahasiswa->id,
                'tahun_akademik_id' => $tahunAktif->id,
            ]);

            if ($krs->exists && $krs->status === 'disetujui') {
                throw ValidationException::withMessages([
                    'kelas_kuliah_ids' => 'KRS yang sudah disetujui tidak dapat diubah mahasiswa.',
                ]);
            }

            $maxSks = (int) AppSetting::value('default_max_sks', 24);
            $totalSks = 0;

            foreach ($kelasKuliahs as $kelasKuliah) {
                if ((int) $kelasKuliah->tahun_akademik_id !== (int) $tahunAktif->id) {
                    throw ValidationException::withMessages([
                        'kelas_kuliah_ids' => 'Kelas harus berasal dari tahun akademik aktif.',
                    ]);
                }

                if ((int) $kelasKuliah->program_studi_id !== (int) $mahasiswa->program_studi_id) {
                    throw ValidationException::withMessages([
                        'kelas_kuliah_ids' => 'Kelas harus sesuai program studi mahasiswa.',
                    ]);
                }

                if (! $kelasKuliah->is_active) {
                    throw ValidationException::withMessages([
                        'kelas_kuliah_ids' => 'Hanya kelas aktif yang bisa dipilih.',
                    ]);
                }

                $existingOccupancy = KrsDetail::where('kelas_kuliah_id', $kelasKuliah->id)
                    ->when($krs->exists, fn ($query) => $query->where('krs_id', '!=', $krs->id))
                    ->whereHas('krs', function ($query) {
                        $query->whereIn('status', ['draft', 'diajukan', 'disetujui']);
                    })
                    ->count();

                if ($existingOccupancy >= $kelasKuliah->kuota) {
                    throw ValidationException::withMessages([
                        'kelas_kuliah_ids' => "Kuota kelas {$kelasKuliah->nama_kelas} sudah penuh.",
                    ]);
                }

                $totalSks += (int) ($kelasKuliah->mataKuliah->sks ?? 0);
            }

            if ($totalSks > $maxSks) {
                throw ValidationException::withMessages([
                    'kelas_kuliah_ids' => "Total SKS melebihi batas {$maxSks} SKS.",
                ]);
            }

            $krs->status = $status;
            $krs->submitted_at = $status === 'diajukan' ? now() : null;
            $krs->reviewed_by = null;
            $krs->reviewed_at = null;
            $krs->approval_note = null;
            $krs->save();

            KrsDetail::where('krs_id', $krs->id)->delete();

            foreach ($kelasKuliahs as $kelasKuliah) {
                KrsDetail::create([
                    'krs_id' => $krs->id,
                    'kelas_kuliah_id' => $kelasKuliah->id,
                    'sks' => $kelasKuliah->mataKuliah->sks ?? 0,
                ]);
            }

            if ($status === 'diajukan') {
                SystemNotifier::notifyKrsApprovers(
                    'Pengajuan KRS Baru',
                    'Mahasiswa ' . $mahasiswa->nama . ' mengajukan KRS untuk ' . $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) . '.',
                    route('baak.krs.index'),
                    [
                        'mahasiswa_id' => $mahasiswa->id,
                        'tahun_akademik_id' => $tahunAktif->id,
                    ]
                );
            }
        });

        return redirect()->route('mahasiswa.krs.index')->with('success', $message);
    }

    private function hariOrderExpression(): string
    {
        return "CASE hari
            WHEN 'Senin' THEN 1
            WHEN 'Selasa' THEN 2
            WHEN 'Rabu' THEN 3
            WHEN 'Kamis' THEN 4
            WHEN 'Jumat' THEN 5
            WHEN 'Sabtu' THEN 6
            ELSE 7
        END";
    }

    private function isKrsWindowOpen(bool $krsEnabled, ?string $krsStartDate, ?string $krsEndDate): bool
    {
        if (! $krsEnabled) {
            return false;
        }

        $today = now()->startOfDay();
        $start = $krsStartDate ? Carbon::parse($krsStartDate)->startOfDay() : null;
        $end = $krsEndDate ? Carbon::parse($krsEndDate)->endOfDay() : null;

        if ($start && $today->lt($start)) {
            return false;
        }

        if ($end && $today->gt($end)) {
            return false;
        }

        return true;
    }

    private function buildKrsUnavailableMessage(bool $krsEnabled, ?string $krsStartDate, ?string $krsEndDate): string
    {
        if (! $krsEnabled) {
            return 'KRS online mahasiswa sedang dinonaktifkan oleh admin kampus.';
        }

        $start = $krsStartDate ? Carbon::parse($krsStartDate)->translatedFormat('d F Y') : null;
        $end = $krsEndDate ? Carbon::parse($krsEndDate)->translatedFormat('d F Y') : null;

        if ($start && now()->lt(Carbon::parse($krsStartDate)->startOfDay())) {
            return 'Periode KRS belum dibuka. KRS online dijadwalkan mulai ' . $start . '.';
        }

        if ($end && now()->gt(Carbon::parse($krsEndDate)->endOfDay())) {
            return 'Periode KRS sudah ditutup pada ' . $end . '. Hubungi BAAK jika membutuhkan bantuan.';
        }

        if ($start && $end) {
            return 'KRS online hanya tersedia pada periode ' . $start . ' sampai ' . $end . '.';
        }

        return 'KRS online mahasiswa sedang tidak tersedia.';
    }

    private function buildContactCards($mahasiswa): array
    {
        $mahasiswa->loadMissing([
            'dosenWali.user',
            'programStudi.kaprodi.user',
        ]);

        $cards = [];

        if ($mahasiswa->dosenWali) {
            $cards[] = [
                'label' => 'Dosen Wali',
                'name' => $mahasiswa->dosenWali->nama_lengkap_dengan_gelar ?: $mahasiswa->dosenWali->nama,
                'title' => 'Pendamping akademik utama mahasiswa',
                'email' => $mahasiswa->dosenWali->user?->email,
                'phone' => $mahasiswa->dosenWali->user?->phone,
                'photo' => $mahasiswa->dosenWali->user?->profile_photo,
                'url' => route('directory.dosen.show', $mahasiswa->dosenWali),
                'badge' => 'Akademik',
                'note' => 'Hubungi dosen wali untuk konsultasi studi, beban SKS, dan arah akademik semester berjalan.',
            ];
        }

        if ($mahasiswa->programStudi?->kaprodi) {
            $cards[] = [
                'label' => 'Ketua Program Studi',
                'name' => $mahasiswa->programStudi->kaprodi->nama_lengkap_dengan_gelar ?: $mahasiswa->programStudi->kaprodi->nama,
                'title' => ($mahasiswa->programStudi->fakultas ?: 'Program Studi') . ' - ' . $mahasiswa->programStudi->nama_prodi,
                'email' => $mahasiswa->programStudi->kaprodi->user?->email,
                'phone' => $mahasiswa->programStudi->kaprodi->user?->phone,
                'photo' => $mahasiswa->programStudi->kaprodi->user?->profile_photo,
                'url' => route('directory.dosen.show', $mahasiswa->programStudi->kaprodi),
                'badge' => 'Prodi',
                'note' => 'Kaprodi dapat membantu kebijakan akademik tingkat program studi dan eskalasi kasus tertentu.',
            ];
        }

        $baak = StaffProfile::with('user')
            ->whereHas('user.roles', fn ($query) => $query->where('name', 'baak'))
            ->where('is_public_contact', true)
            ->orderByDesc('is_primary_contact')
            ->first();

        if ($baak) {
            $cards[] = [
                'label' => 'Kontak BAAK',
                'name' => $baak->display_name ?: $baak->user?->name ?: 'BAAK',
                'title' => $baak->jabatan ?: 'Staff Administrasi Akademik',
                'email' => $baak->contact_email ?: $baak->user?->email,
                'phone' => $baak->contact_phone ?: $baak->user?->phone,
                'photo' => $baak->photo_path ?: $baak->user?->profile_photo,
                'url' => route('directory.staff.show', $baak),
                'badge' => 'Administrasi',
                'note' => 'Hubungi BAAK untuk kendala validasi KRS, layanan akademik, dan dokumen administrasi.',
            ];
        }

        $superadmin = StaffProfile::with('user')
            ->whereHas('user.roles', fn ($query) => $query->where('name', 'superadmin'))
            ->where('is_public_contact', true)
            ->orderByDesc('is_primary_contact')
            ->first();

        if ($superadmin) {
            $cards[] = [
                'label' => 'Kontak Sistem',
                'name' => $superadmin->display_name ?: $superadmin->user?->name ?: 'Superadmin',
                'title' => $superadmin->jabatan ?: 'Administrator Sistem Akademik',
                'email' => $superadmin->contact_email ?: $superadmin->user?->email,
                'phone' => $superadmin->contact_phone ?: $superadmin->user?->phone,
                'photo' => $superadmin->photo_path ?: $superadmin->user?->profile_photo,
                'url' => route('directory.staff.show', $superadmin),
                'badge' => 'Sistem',
                'note' => 'Jika ada kendala akun, akses login, atau bug portal mahasiswa, kontak superadmin sistem.',
            ];
        }

        $campusLeaderName = AppSetting::value('campus_leader_name');
        if ($campusLeaderName) {
            $cards[] = [
                'label' => 'Pimpinan Kampus',
                'name' => $campusLeaderName,
                'title' => AppSetting::value('campus_leader_title') ?: 'Pimpinan Kampus',
                'email' => AppSetting::value('campus_leader_email'),
                'phone' => AppSetting::value('campus_leader_phone'),
                'photo' => null,
                'url' => route('directory.campus-leader.show'),
                'badge' => 'Kampus',
                'note' => 'Informasi ini membantu mahasiswa mengetahui struktur penanggung jawab institusi secara jelas.',
            ];
        }

        return $cards;
    }
}
