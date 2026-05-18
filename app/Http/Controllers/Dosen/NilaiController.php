<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasKuliah;
use App\Models\KrsDetail;
use App\Models\Nilai;
use App\Support\AcademicWorkflow;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class NilaiController extends Controller
{
    public function index(KelasKuliah $kelas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);

        $kelas->load([
            'mataKuliah',
            'programStudi',
        ]);

        $krsDetails = KrsDetail::with([
                'krs.mahasiswa',
                'nilai',
            ])
            ->where('kelas_kuliah_id', $kelas->id)
            ->whereHas('krs', function ($q) {
                $q->where('status', 'disetujui');
            })
            ->get();

        $gradeInputOpen = AcademicWorkflow::gradeInputWindowOpen();
        $gradeInputMessage = AcademicWorkflow::gradeInputMessage();

        return view('dosen.kelas.nilai', compact('kelas', 'dosen', 'krsDetails', 'gradeInputOpen', 'gradeInputMessage'));
    }

    public function store(Request $request, KelasKuliah $kelas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);

        $validated = $request->validate([
            'nilai' => ['required', 'array'],
            'nilai.*.nilai_tugas' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.nilai_uts' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai.*.nilai_uas' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        if (! AcademicWorkflow::gradeInputWindowOpen()) {
            throw ValidationException::withMessages([
                'nilai' => AcademicWorkflow::gradeInputMessage(),
            ]);
        }

        foreach ($validated['nilai'] as $krsDetailId => $row) {
            $krsDetail = KrsDetail::where('id', $krsDetailId)
                ->where('kelas_kuliah_id', $kelas->id)
                ->first();

            if (! $krsDetail) {
                continue;
            }

            $nilaiTugas = $row['nilai_tugas'] ?? 0;
            $nilaiUts = $row['nilai_uts'] ?? 0;
            $nilaiUas = $row['nilai_uas'] ?? 0;

            $nilaiAkhir = round(
                ($nilaiTugas * 0.30) +
                ($nilaiUts * 0.30) +
                ($nilaiUas * 0.40),
                2
            );

            $nilaiHuruf = $this->konversiNilaiHuruf($nilaiAkhir);

            $nilai = Nilai::updateOrCreate(
                [
                    'krs_detail_id' => $krsDetail->id,
                ],
                [
                    'nilai_tugas' => $nilaiTugas,
                    'nilai_uts' => $nilaiUts,
                    'nilai_uas' => $nilaiUas,
                    'nilai_akhir' => $nilaiAkhir,
                    'nilai_huruf' => $nilaiHuruf,
                ]
            );

            $krsDetail->loadMissing('krs.mahasiswa');

            if ($krsDetail->krs?->mahasiswa) {
                SystemNotifier::notifyMahasiswa(
                    $krsDetail->krs->mahasiswa,
                    'Nilai Diperbarui',
                    'Nilai untuk mata kuliah ' . $kelas->mataKuliah?->nama_mk . ' pada kelas ' . $kelas->nama_kelas . ' sudah diperbarui.',
                    'success',
                    route('mahasiswa.khs.index'),
                    [
                        'kelas_kuliah_id' => $kelas->id,
                        'krs_detail_id' => $krsDetail->id,
                        'nilai_id' => $nilai->id,
                    ]
                );
            }
        }

        return back()->with('success', 'Nilai mahasiswa berhasil disimpan.');
    }

    public function dashboard()
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen, 403);

        $kelas = KelasKuliah::with([
                'mataKuliah',
                'programStudi',
                'details.nilai',
            ])
            ->where('dosen_id', $dosen->id)
            ->latest()
            ->get();

        return view('dosen.nilai.index', compact('dosen', 'kelas'));
    }
    
    private function konversiNilaiHuruf(float $nilai): string
    {
        return match (true) {
            $nilai >= 85 => 'A',
            $nilai >= 80 => 'A-',
            $nilai >= 75 => 'B+',
            $nilai >= 70 => 'B',
            $nilai >= 65 => 'B-',
            $nilai >= 60 => 'C+',
            $nilai >= 55 => 'C',
            $nilai >= 45 => 'D',
            default => 'E',
        };
    }
}
