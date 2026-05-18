<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Krs;
use App\Models\PengumpulanTugas;
use App\Models\TugasKuliah;
use App\Models\TahunAkademik;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()?->mahasiswa;
        $tahunAktif = TahunAkademik::where('is_active', true)->first();

        $krsSemester = null;
        $krsDisetujui = null;
        $kelasHariIni = collect();
        $tugasTerdekat = collect();
        $totalSks = 0;
        $presensiPersen = 0;

        if ($mahasiswa && $tahunAktif) {
            $krsSemester = Krs::with([
                'details.kelasKuliah.mataKuliah',
                'details.kelasKuliah.dosen',
                'tahunAkademik',
            ])
                ->where('mahasiswa_id', $mahasiswa->id)
                ->where('tahun_akademik_id', $tahunAktif->id)
                ->latest('id')
                ->first();

            $krsDisetujui = Krs::with([
                'details.kelasKuliah.mataKuliah',
                'details.kelasKuliah.dosen',
                'tahunAkademik',
            ])
                ->where('mahasiswa_id', $mahasiswa->id)
                ->where('tahun_akademik_id', $tahunAktif->id)
                ->where('status', 'disetujui')
                ->first();

            if ($krsDisetujui) {
                $totalSks = $krsDisetujui->details->sum('sks');

                $hariIni = [
                    'Monday' => 'Senin',
                    'Tuesday' => 'Selasa',
                    'Wednesday' => 'Rabu',
                    'Thursday' => 'Kamis',
                    'Friday' => 'Jumat',
                    'Saturday' => 'Sabtu',
                    'Sunday' => 'Minggu',
                ][Carbon::now()->format('l')] ?? null;

                $kelasHariIni = $krsDisetujui->details
                    ->filter(fn ($detail) => $detail->kelasKuliah?->hari === $hariIni)
                    ->values();

                $kelasIds = $krsDisetujui->details
                    ->pluck('kelasKuliah.id')
                    ->filter()
                    ->values();

                $tugasTerdekatQuery = TugasKuliah::query()
                    ->with('kelasKuliah.mataKuliah')
                    ->whereIn('kelas_kuliah_id', $kelasIds)
                    ->whereNotNull('deadline')
                    ->where('deadline', '>=', now());

                if (Schema::hasColumn('tugas_kuliahs', 'is_active')) {
                    $tugasTerdekatQuery->where('is_active', true);
                }

                $tugasTerdekat = $tugasTerdekatQuery
                    ->orderBy('deadline')
                    ->limit(5)
                    ->get()
                    ->map(function ($tugas) use ($mahasiswa) {
                        $tugas->sudah_dikumpulkan = PengumpulanTugas::query()
                            ->where('tugas_kuliah_id', $tugas->id)
                            ->where('mahasiswa_id', $mahasiswa->id)
                            ->exists();

                        return $tugas;
                    });

                $presensiRecords = $mahasiswa->presensiMahasiswas()
                    ->whereHas('pertemuan.kelasKuliah', fn ($query) => $query->whereIn('id', $kelasIds))
                    ->get();

                $presensiPersen = $presensiRecords->count() > 0
                    ? (int) round(($presensiRecords->where('status', 'hadir')->count() / $presensiRecords->count()) * 100)
                    : 0;
            }
        }

        $operationStatuses = [
            $this->makeWindowStatus(
                'KRS Online',
                AppSetting::value('allow_student_krs', true),
                AppSetting::value('krs_start_date'),
                AppSetting::value('krs_end_date')
            ),
            [
                'label' => 'Status KRS',
                'state' => $krsSemester ? ucfirst($krsSemester->status) : 'Belum ada',
                'tone' => match ($krsSemester?->status) {
                    'disetujui' => 'emerald',
                    'diajukan' => 'amber',
                    'ditolak' => 'rose',
                    'draft' => 'blue',
                    default => 'slate',
                },
                'period' => $tahunAktif ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : 'Tahun akademik belum aktif',
            ],
        ];

        return view('mahasiswa.dashboard', compact(
            'mahasiswa',
            'tahunAktif',
            'krsSemester',
            'krsDisetujui',
            'kelasHariIni',
            'tugasTerdekat',
            'totalSks',
            'presensiPersen',
            'operationStatuses'
        ));
    }

    protected function makeWindowStatus(string $label, bool $enabled, ?string $startDate, ?string $endDate): array
    {
        $start = $startDate ? now()->parse($startDate) : null;
        $end = $endDate ? now()->parse($endDate) : null;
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
}
