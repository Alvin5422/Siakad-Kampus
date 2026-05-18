<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\KrsDetail;
use App\Models\Nilai;
use App\Support\AcademicWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $query = KrsDetail::with([
            'krs.mahasiswa.programStudi',
            'krs.tahunAkademik',
            'kelasKuliah.mataKuliah',
            'kelasKuliah.dosen',
            'nilai',
        ])->whereHas('krs', function ($q) {
            $q->where('status', 'disetujui');
        });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('krs.mahasiswa', function ($mhs) use ($search) {
                    $mhs->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('nim', 'like', '%' . $search . '%');
                })
                    ->orWhereHas('kelasKuliah.mataKuliah', function ($mk) use ($search) {
                        $mk->where('nama_mk', 'like', '%' . $search . '%')
                            ->orWhere('kode_mk', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('kelasKuliah.dosen', function ($dosen) use ($search) {
                        $dosen->where('nama', 'like', '%' . $search . '%');
                    });
            });
        }

        $krsDetails = $query->latest()->paginate(10)->withQueryString();

        $totalData = KrsDetail::whereHas('krs', function ($q) {
            $q->where('status', 'disetujui');
        })->count();

        $sudahDinilai = Nilai::count();
        $belumDinilai = max($totalData - $sudahDinilai, 0);
        $gradeInputOpen = AcademicWorkflow::gradeInputWindowOpen();
        $gradeInputMessage = AcademicWorkflow::gradeInputMessage();

        return view('superadmin.nilai.index', compact(
            'krsDetails',
            'totalData',
            'sudahDinilai',
            'belumDinilai',
            'search',
            'gradeInputOpen',
            'gradeInputMessage'
        ));
    }

    public function storeOrUpdate(Request $request, KrsDetail $krsDetail)
    {
        $validated = $request->validate([
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        if (! AcademicWorkflow::gradeInputWindowOpen()) {
            throw ValidationException::withMessages([
                'nilai_tugas' => AcademicWorkflow::gradeInputMessage(),
            ]);
        }

        $nilaiAkhir =
            ($validated['nilai_tugas'] * 0.30) +
            ($validated['nilai_uts'] * 0.30) +
            ($validated['nilai_uas'] * 0.40);

        $nilaiHuruf = $this->konversiNilaiHuruf($nilaiAkhir);

        Nilai::updateOrCreate(
            [
                'krs_detail_id' => $krsDetail->id,
            ],
            [
                'nilai_tugas' => $validated['nilai_tugas'],
                'nilai_uts' => $validated['nilai_uts'],
                'nilai_uas' => $validated['nilai_uas'],
                'nilai_akhir' => $nilaiAkhir,
                'nilai_huruf' => $nilaiHuruf,
            ]
        );

        activityLog(
            'grade-save',
            'Nilai mahasiswa disimpan',
            'Nilai berhasil disimpan oleh ' . Auth::user()?->name,
            'success'
        );

        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    private function konversiNilaiHuruf(float $nilai): string
    {
        if ($nilai >= 85) {
            return 'A';
        }

        if ($nilai >= 75) {
            return 'B';
        }

        if ($nilai >= 65) {
            return 'C';
        }

        if ($nilai >= 55) {
            return 'D';
        }

        return 'E';
    }
}
