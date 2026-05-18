<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class KhsController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswas = Mahasiswa::orderBy('nama')->get();
        $tahunAkademiks = TahunAkademik::orderByDesc('id')->get();

        $selectedMahasiswa = $request->mahasiswa_id;
        $selectedTahun = $request->tahun_akademik_id;

        $mahasiswaAktif = null;
        $tahunAktif = null;
        $details = collect();
        $totalSks = 0;
        $ips = 0;

        if ($selectedMahasiswa && $selectedTahun) {
            $mahasiswaAktif = Mahasiswa::with('programStudi')->find($selectedMahasiswa);
            $tahunAktif = TahunAkademik::find($selectedTahun);

            $details = KrsDetail::with([
                'krs',
                'kelasKuliah.mataKuliah',
                'nilai',
            ])
                ->whereHas('krs', function ($q) use ($selectedMahasiswa, $selectedTahun) {
                    $q->where('mahasiswa_id', $selectedMahasiswa)
                        ->where('tahun_akademik_id', $selectedTahun)
                        ->where('status', 'disetujui');
                })
                ->get();

            $totalSks = $details->sum('sks');
            $ips = $this->hitungIps($details, $totalSks);
        }

        return view('superadmin.khs.index', compact(
            'mahasiswas',
            'tahunAkademiks',
            'selectedMahasiswa',
            'selectedTahun',
            'mahasiswaAktif',
            'tahunAktif',
            'details',
            'totalSks',
            'ips'
        ));
    }

   public function print(Request $request)
{
    $selectedMahasiswa = $request->mahasiswa_id;
    $selectedTahun = $request->tahun_akademik_id;

    $mahasiswa = Mahasiswa::with('programStudi')->findOrFail($selectedMahasiswa);
    $tahun = TahunAkademik::findOrFail($selectedTahun);

    $details = KrsDetail::with([
        'kelasKuliah.mataKuliah',
        'nilai',
    ])
        ->whereHas('krs', function ($q) use ($selectedMahasiswa, $selectedTahun) {
            $q->where('mahasiswa_id', $selectedMahasiswa)
                ->where('tahun_akademik_id', $selectedTahun)
                ->where('status', 'disetujui');
        })
        ->get();

    $totalSks = $details->sum('sks');
    $ips = $this->hitungIps($details, $totalSks);

    $verificationCode = 'KHS-' . $mahasiswa->nim . '-' . $tahun->id;

    $verificationUrl = url('/verifikasi-khs/' . $verificationCode);

    $qrCode = base64_encode(
        QrCode::format('svg')
            ->size(90)
            ->generate($verificationUrl)
    );

    $pdf = Pdf::loadView('superadmin.khs.pdf', compact(
        'mahasiswa',
        'tahun',
        'details',
        'totalSks',
        'ips',
        'verificationCode',
        'verificationUrl',
        'qrCode'
    ))->setPaper('a4', 'portrait');

    return $pdf->stream('KHS-' . $mahasiswa->nim . '.pdf');
}

    private function hitungIps($details, int $totalSks): float
    {
        $bobotMap = [
            'A' => 4,
            'B' => 3,
            'C' => 2,
            'D' => 1,
            'E' => 0,
        ];

        $totalBobot = 0;

        foreach ($details as $detail) {
            $huruf = $detail->nilai->nilai_huruf ?? null;
            $sks = $detail->sks ?? 0;

            if ($huruf && isset($bobotMap[$huruf])) {
                $totalBobot += $bobotMap[$huruf] * $sks;
            }
        }

        return $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0;
    }
}