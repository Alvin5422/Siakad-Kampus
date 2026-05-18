<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\BackupLog;
use App\Models\TahunAkademik;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $hour = (int) now()->format('H');

        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        $today = now()->translatedFormat('l, d F Y');
        $semesterAktif = $this->resolveSemesterAktif();
        $stats = $this->buildStats();
        $operationStatuses = $this->buildOperationStatuses();
        $agenda = $this->buildAgenda();

        $activities = Schema::hasTable('activity_logs')
            ? DB::table('activity_logs')
                ->latest()
                ->limit(6)
                ->get()
            : collect();

        $mahasiswaPerProdi = Schema::hasTable('mahasiswas') && Schema::hasTable('program_studis')
            ? DB::table('mahasiswas')
                ->join('program_studis', 'mahasiswas.program_studi_id', '=', 'program_studis.id')
                ->select('program_studis.nama_prodi', DB::raw('COUNT(mahasiswas.id) as total'))
                ->groupBy('program_studis.nama_prodi')
                ->orderByDesc('total')
                ->get()
            : collect();

        $approvalQueue = Schema::hasTable('krs')
            ? DB::table('krs')
                ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
                ->join('tahun_akademiks', 'krs.tahun_akademik_id', '=', 'tahun_akademiks.id')
                ->select('krs.id', 'mahasiswas.nama as mahasiswa', 'mahasiswas.nim', 'tahun_akademiks.nama as tahun', 'krs.status', 'krs.created_at')
                ->where('krs.status', 'diajukan')
                ->latest('krs.created_at')
                ->limit(5)
                ->get()
            : collect();

        $recentBackups = Schema::hasTable('backup_logs')
            ? BackupLog::query()
                ->with('creator')
                ->latest('generated_at')
                ->limit(4)
                ->get()
            : collect();

        return view('superadmin.dashboard', compact(
            'greeting',
            'today',
            'semesterAktif',
            'stats',
            'operationStatuses',
            'agenda',
            'activities',
            'mahasiswaPerProdi',
            'approvalQueue',
            'recentBackups'
        ));
    }

    protected function resolveSemesterAktif(): array
    {
        $tahunAktif = Schema::hasTable('tahun_akademiks')
            ? TahunAkademik::query()->where('is_active', true)->first()
            : null;

        if (! $tahunAktif) {
            return [
                'nama' => 'Belum diatur',
                'status' => 'Belum aktif',
                'periode' => 'Segera tetapkan tahun akademik aktif.',
            ];
        }

        $periode = collect([$tahunAktif->tanggal_mulai, $tahunAktif->tanggal_selesai])
            ->filter()
            ->map(fn ($date) => Carbon::parse($date)->translatedFormat('d M Y'))
            ->values();

        return [
            'nama' => trim($tahunAktif->semester . ' ' . $tahunAktif->nama),
            'status' => 'Aktif',
            'periode' => $periode->isNotEmpty()
                ? $periode->join(' - ')
                : 'Periode belum dilengkapi',
        ];
    }

    protected function buildStats(): array
    {
        $activeClasses = Schema::hasTable('kelas_kuliahs')
            ? DB::table('kelas_kuliahs')->whereNull('deleted_at')->where('is_active', true)->count()
            : 0;

        $fullClasses = Schema::hasTable('kelas_kuliahs') && Schema::hasTable('krs_details')
            ? DB::table('kelas_kuliahs')
                ->leftJoin('krs_details', 'kelas_kuliahs.id', '=', 'krs_details.kelas_kuliah_id')
                ->whereNull('kelas_kuliahs.deleted_at')
                ->select('kelas_kuliahs.id', 'kelas_kuliahs.kuota')
                ->groupBy('kelas_kuliahs.id', 'kelas_kuliahs.kuota')
                ->havingRaw('COUNT(krs_details.id) >= kelas_kuliahs.kuota')
                ->count()
            : 0;

        return [
            'total_user' => Schema::hasTable('users') ? DB::table('users')->count() : 0,
            'active_user' => Schema::hasTable('users') ? DB::table('users')->where('is_active', true)->count() : 0,
            'mahasiswa' => Schema::hasTable('mahasiswas') ? DB::table('mahasiswas')->count() : 0,
            'dosen' => Schema::hasTable('dosens') ? DB::table('dosens')->count() : 0,
            'program_studi' => Schema::hasTable('program_studis') ? DB::table('program_studis')->whereNull('deleted_at')->count() : 0,
            'kelas_aktif' => $activeClasses,
            'kelas_penuh' => $fullClasses,
            'krs_pending' => Schema::hasTable('krs') ? DB::table('krs')->where('status', 'diajukan')->count() : 0,
            'nilai_terisi' => Schema::hasTable('nilais') ? DB::table('nilais')->count() : 0,
            'unlinked_users' => Schema::hasTable('users')
                ? \App\Models\User::where(function ($q) {
                    $q->where(function ($sub) {
                        $sub->whereHas('roles', fn ($r) => $r->where('name', 'mahasiswa'))
                            ->whereDoesntHave('mahasiswa');
                    })->orWhere(function ($sub) {
                        $sub->whereHas('roles', fn ($r) => $r->where('name', 'dosen'))
                            ->whereDoesntHave('dosen');
                    });
                })->count()
                : 0,
        ];
    }

    protected function buildOperationStatuses(): array
    {
        return [
            $this->makeWindowStatus(
                'Periode KRS',
                AppSetting::value('allow_student_krs', true),
                AppSetting::value('krs_start_date'),
                AppSetting::value('krs_end_date'),
                'Mahasiswa bisa susun dan ajukan KRS mandiri.'
            ),
            $this->makeWindowStatus(
                'Input Nilai',
                AppSetting::value('allow_grade_input', true),
                AppSetting::value('grade_input_start_date'),
                AppSetting::value('grade_input_end_date'),
                'Dosen dan admin bisa input serta koreksi nilai.'
            ),
            [
                'label' => 'Approval KRS',
                'state' => $this->approvalRoleLabel(AppSetting::value('krs_approval_role', 'baak')),
                'tone' => 'blue',
                'description' => 'Role approver aktif untuk verifikasi KRS.',
                'period' => 'Atur dari Pengaturan Sistem',
            ],
        ];
    }

    protected function buildAgenda(): array
    {
        return collect([
            $this->makeAgendaItem('Batas KRS', AppSetting::value('krs_end_date'), 'amber'),
            $this->makeAgendaItem('Batas Input Nilai', AppSetting::value('grade_input_end_date'), 'blue'),
            $this->makeAgendaItem('Awal Semester Aktif', optional(TahunAkademik::query()->where('is_active', true)->first())->tanggal_mulai, 'emerald'),
        ])->filter()->values()->all();
    }

    protected function makeWindowStatus(string $label, bool $enabled, ?string $startDate, ?string $endDate, string $description): array
    {
        $start = $startDate ? Carbon::parse($startDate) : null;
        $end = $endDate ? Carbon::parse($endDate) : null;
        $now = now();

        $tone = 'slate';
        $state = 'Belum diatur';

        if (! $enabled) {
            $state = 'Dinonaktifkan';
            $tone = 'rose';
        } elseif ($start && $now->lt($start)) {
            $state = 'Belum dibuka';
            $tone = 'amber';
        } elseif ($end && $now->gt($end)) {
            $state = 'Sudah ditutup';
            $tone = 'slate';
        } else {
            $state = 'Sedang aktif';
            $tone = 'emerald';
        }

        return [
            'label' => $label,
            'state' => $state,
            'tone' => $tone,
            'description' => $description,
            'period' => $start && $end
                ? $start->translatedFormat('d M Y') . ' - ' . $end->translatedFormat('d M Y')
                : 'Tanggal belum lengkap',
        ];
    }

    protected function makeAgendaItem(string $label, ?string $date, string $tone): ?array
    {
        if (! $date) {
            return null;
        }

        $target = Carbon::parse($date);
        $days = (int) now()->startOfDay()->diffInDays($target->startOfDay(), false);

        $countdown = match (true) {
            $days > 1 => $days . ' hari lagi',
            $days === 1 => 'Besok',
            $days === 0 => 'Hari ini',
            $days === -1 => 'Kemarin',
            default => abs($days) . ' hari lalu',
        };

        return [
            'label' => $label,
            'date' => $target->translatedFormat('d M Y'),
            'countdown' => $countdown,
            'tone' => $tone,
        ];
    }

    protected function approvalRoleLabel(?string $role): string
    {
        return match ($role) {
            'superadmin' => 'Superadmin',
            'baak_superadmin' => 'BAAK dan Superadmin',
            default => 'BAAK',
        };
    }
}
