<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TranskripController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswas = Mahasiswa::with('programStudi')
            ->orderBy('nama')
            ->get();

        $selectedMahasiswa = $request->mahasiswa_id;

        $mahasiswaAktif = null;
        $details = collect();

        $totalSks = 0;
        $totalBobot = 0;
        $ipk = 0;

        if ($selectedMahasiswa) {
            $mahasiswaAktif = Mahasiswa::with('programStudi')->find($selectedMahasiswa);

            $details = KrsDetail::with([
                'krs.tahunAkademik',
                'kelasKuliah.mataKuliah',
                'nilai',
            ])
                ->whereHas('krs', function ($q) use ($selectedMahasiswa) {
                    $q->where('mahasiswa_id', $selectedMahasiswa)
                        ->where('status', 'disetujui');
                })
                ->get();

            $hasil = $this->hitungIpk($details);
            $totalSks = $hasil['totalSks'];
            $ipk = $hasil['ipk'];
        }

        return view('superadmin.transkrip.index', compact(
            'mahasiswas',
            'selectedMahasiswa',
            'mahasiswaAktif',
            'details',
            'totalSks',
            'ipk'
        ));
    }

    public function print(Request $request)
    {
        $selectedMahasiswa = $request->mahasiswa_id;

        $mahasiswa = Mahasiswa::with('programStudi')->findOrFail($selectedMahasiswa);

        $details = KrsDetail::with([
            'krs.tahunAkademik',
            'kelasKuliah.mataKuliah',
            'nilai',
        ])
            ->whereHas('krs', function ($q) use ($selectedMahasiswa) {
                $q->where('mahasiswa_id', $selectedMahasiswa)
                    ->where('status', 'disetujui');
            })
            ->get();

        $hasil = $this->hitungIpk($details);

        $totalSks = $hasil['totalSks'];
        $ipk = $hasil['ipk'];

        $verificationCode = 'TRANSKRIP-' . $mahasiswa->nim;

        $verificationUrl = url('/verifikasi-transkrip/' . $verificationCode);

        $qrCode = base64_encode(
            QrCode::format('svg')
                ->size(90)
                ->generate($verificationUrl)
        );

        $pdf = Pdf::loadView('superadmin.transkrip.pdf', compact(
            'mahasiswa',
            'details',
            'totalSks',
            'ipk',
            'verificationCode',
            'verificationUrl',
            'qrCode'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('Transkrip-' . $mahasiswa->nim . '.pdf');
    }

    private function hitungIpk($details): array
    {
        $bobotMap = [
            'A' => 4,
            'B' => 3,
            'C' => 2,
            'D' => 1,
            'E' => 0,
        ];

        $totalSks = 0;
        $totalBobot = 0;

        foreach ($details as $detail) {
            $huruf = $detail->nilai->nilai_huruf ?? null;
            $sks = $detail->sks ?? 0;

            if ($huruf && isset($bobotMap[$huruf])) {
                $totalSks += $sks;
                $totalBobot += $bobotMap[$huruf] * $sks;
            }
        }

        return [
            'totalSks' => $totalSks,
            'ipk' => $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0,
        ];
    }
}