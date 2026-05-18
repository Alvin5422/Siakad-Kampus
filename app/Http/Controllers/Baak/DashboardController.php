<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->translatedFormat('l, d F Y');
        $tahunAktif = TahunAkademik::query()->where('is_active', true)->first();

        $stats = [
            'mahasiswa_aktif' => Schema::hasTable('mahasiswas')
                ? DB::table('mahasiswas')->where('status', 'aktif')->count()
                : 0,
            'total_dosen' => Schema::hasTable('dosens')
                ? DB::table('dosens')->count()
                : 0,
            'krs_pending' => Schema::hasTable('krs')
                ? DB::table('krs')->where('status', 'diajukan')->count()
                : 0,
            'krs_disetujui' => Schema::hasTable('krs')
                ? DB::table('krs')->where('status', 'disetujui')->count()
                : 0,
            'program_studi' => Schema::hasTable('program_studis')
                ? DB::table('program_studis')->whereNull('deleted_at')->count()
                : 0,
            'kelas_aktif' => Schema::hasTable('kelas_kuliahs')
                ? DB::table('kelas_kuliahs')->whereNull('deleted_at')->where('is_active', true)->count()
                : 0,
        ];

        $mahasiswaPerProdi = Schema::hasTable('mahasiswas') && Schema::hasTable('program_studis')
            ? DB::table('mahasiswas')
                ->join('program_studis', 'mahasiswas.program_studi_id', '=', 'program_studis.id')
                ->select('program_studis.nama_prodi', DB::raw('COUNT(mahasiswas.id) as total'))
                ->groupBy('program_studis.nama_prodi')
                ->orderByDesc('total')
                ->get()
            : collect();

        $krsPendingTerbaru = Schema::hasTable('krs') && Schema::hasTable('mahasiswas') && Schema::hasTable('tahun_akademiks')
            ? DB::table('krs')
                ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
                ->join('tahun_akademiks', 'krs.tahun_akademik_id', '=', 'tahun_akademiks.id')
                ->select(
                    'krs.id',
                    'mahasiswas.nama',
                    'mahasiswas.nim',
                    'tahun_akademiks.nama as tahun_akademik',
                    'tahun_akademiks.semester',
                    'krs.status',
                    'krs.created_at'
                )
                ->where('krs.status', 'diajukan')
                ->latest('krs.created_at')
                ->limit(6)
                ->get()
            : collect();

        $ringkasanProdi = ProgramStudi::query()
            ->select('program_studis.id', 'program_studis.nama_prodi')
            ->selectSub(function ($query) use ($tahunAktif) {
                $query->from('mahasiswas')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('mahasiswas.program_studi_id', 'program_studis.id');

                if ($tahunAktif) {
                    $query->whereExists(function ($exists) use ($tahunAktif) {
                        $exists->selectRaw(1)
                            ->from('krs')
                            ->whereColumn('krs.mahasiswa_id', 'mahasiswas.id')
                            ->where('krs.tahun_akademik_id', $tahunAktif->id);
                    });
                }
            }, 'mahasiswa_terlibat')
            ->selectSub(function ($query) use ($tahunAktif) {
                $query->from('krs')
                    ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('mahasiswas.program_studi_id', 'program_studis.id')
                    ->where('krs.status', 'diajukan');

                if ($tahunAktif) {
                    $query->where('krs.tahun_akademik_id', $tahunAktif->id);
                }
            }, 'pending_krs')
            ->orderBy('program_studis.nama_prodi')
            ->limit(5)
            ->get();

        $operationStatuses = [
            $this->makeWindowStatus(
                'Periode KRS',
                AppSetting::value('allow_student_krs', true),
                AppSetting::value('krs_start_date'),
                AppSetting::value('krs_end_date')
            ),
            $this->makeWindowStatus(
                'Input Nilai',
                AppSetting::value('allow_grade_input', true),
                AppSetting::value('grade_input_start_date'),
                AppSetting::value('grade_input_end_date')
            ),
        ];

        $agenda = collect([
            $this->makeAgendaItem('Penutupan KRS', AppSetting::value('krs_end_date'), 'amber'),
            $this->makeAgendaItem('Penutupan Input Nilai', AppSetting::value('grade_input_end_date'), 'blue'),
            $this->makeAgendaItem('Akhir Semester Aktif', $tahunAktif?->tanggal_selesai, 'emerald'),
        ])->filter()->values();

        return view('baak.dashboard', compact(
            'today',
            'stats',
            'tahunAktif',
            'mahasiswaPerProdi',
            'krsPendingTerbaru',
            'ringkasanProdi',
            'operationStatuses',
            'agenda'
        ));
    }

    protected function makeWindowStatus(string $label, bool $enabled, ?string $startDate, ?string $endDate): array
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
}
