<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KrsDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TranskripController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()?->mahasiswa;
        abort_unless($mahasiswa, 403);

        $details = KrsDetail::with([
            'krs.tahunAkademik',
            'kelasKuliah.mataKuliah',
            'nilai',
        ])
            ->whereHas('krs', function ($query) use ($mahasiswa) {
                $query->where('mahasiswa_id', $mahasiswa->id)
                    ->where('status', 'disetujui');
            })
            ->whereHas('nilai')
            ->get();

        $hasil = $this->hitungIpk($details);

        return view('mahasiswa.transkrip.index', [
            'mahasiswa' => $mahasiswa->loadMissing('programStudi'),
            'details' => $details,
            'totalSks' => $hasil['totalSks'],
            'ipk' => $hasil['ipk'],
        ]);
    }

    public function print()
    {
        $mahasiswa = Auth::user()?->mahasiswa;
        abort_unless($mahasiswa, 403);

        $details = KrsDetail::with([
            'krs.tahunAkademik',
            'kelasKuliah.mataKuliah',
            'nilai',
        ])
            ->whereHas('krs', function ($query) use ($mahasiswa) {
                $query->where('mahasiswa_id', $mahasiswa->id)
                    ->where('status', 'disetujui');
            })
            ->whereHas('nilai')
            ->get();

        $hasil = $this->hitungIpk($details);
        $verificationCode = 'TRANSKRIP-' . $mahasiswa->nim;
        $verificationUrl = url('/verifikasi-transkrip/' . $verificationCode);
        $qrCode = base64_encode(
            QrCode::format('svg')
                ->size(90)
                ->generate($verificationUrl)
        );

        return Pdf::loadView('superadmin.transkrip.pdf', [
            'mahasiswa' => $mahasiswa->loadMissing('programStudi'),
            'details' => $details,
            'totalSks' => $hasil['totalSks'],
            'ipk' => $hasil['ipk'],
            'verificationCode' => $verificationCode,
            'verificationUrl' => $verificationUrl,
            'qrCode' => $qrCode,
        ])->setPaper('a4', 'portrait')->stream('Transkrip-' . $mahasiswa->nim . '.pdf');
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
            'ipk' => $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.0,
        ];
    }
}
