<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\KelasKuliah;
use App\Models\PengumpulanTugas;
use App\Models\PresensiPertemuan;
use App\Models\TugasKuliah;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $dosen = Auth::user()?->dosen;
        $hariIni = now()->locale('id')->translatedFormat('l');

        $kelasQuery = KelasKuliah::with([
            'mataKuliah',
            'details',
            'programStudi',
        ])->where('dosen_id', $dosen?->id);

        $kelasTerbaru = (clone $kelasQuery)
            ->latest('id')
            ->take(5)
            ->get();

        $kelasHariIni = (clone $kelasQuery)
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        $totalKelas = (clone $kelasQuery)->count();
        $totalMahasiswa = (clone $kelasQuery)->get()->sum(fn ($kelas) => $kelas->details->count());
        $kelasIds = (clone $kelasQuery)->pluck('id');

        $totalTugas = TugasKuliah::whereIn('kelas_kuliah_id', $kelasIds)->count();
        $presensiDibuka = PresensiPertemuan::whereIn('kelas_kuliah_id', $kelasIds)
            ->where('status', 'dibuka')
            ->count();

        $pengumpulanMenungguNilai = PengumpulanTugas::query()
            ->whereHas('tugasKuliah', fn ($query) => $query->whereIn('kelas_kuliah_id', $kelasIds))
            ->whereNull('nilai')
            ->count();

        $deadlineTerdekatQuery = TugasKuliah::query()
            ->with('kelasKuliah.mataKuliah')
            ->whereIn('kelas_kuliah_id', $kelasIds)
            ->whereNotNull('deadline')
            ->where('deadline', '>=', now());

        if (Schema::hasColumn('tugas_kuliahs', 'is_active')) {
            $deadlineTerdekatQuery->where('is_active', true);
        }

        $deadlineTerdekat = $deadlineTerdekatQuery
            ->orderBy('deadline')
            ->limit(5)
            ->get();

        $operationStatuses = [
            $this->makeWindowStatus(
                'Input Nilai',
                AppSetting::value('allow_grade_input', true),
                AppSetting::value('grade_input_start_date'),
                AppSetting::value('grade_input_end_date')
            ),
            [
                'label' => 'Presensi Dibuka',
                'state' => $presensiDibuka > 0 ? $presensiDibuka . ' sesi aktif' : 'Tidak ada sesi dibuka',
                'tone' => $presensiDibuka > 0 ? 'amber' : 'slate',
                'period' => 'Kontrol dari ruang kelas dosen',
            ],
        ];

        return view('dosen.dashboard', compact(
            'dosen',
            'kelasTerbaru',
            'kelasHariIni',
            'hariIni',
            'totalKelas',
            'totalMahasiswa',
            'totalTugas',
            'presensiDibuka',
            'pengumpulanMenungguNilai',
            'deadlineTerdekat',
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
