<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KrsDetail;
use App\Models\TahunAkademik;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class KhsController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Auth::user()?->mahasiswa;
        abort_unless($mahasiswa, 403);

        $tahunAkademiks = TahunAkademik::whereHas('krs', function ($query) use ($mahasiswa) {
            $query->where('mahasiswa_id', $mahasiswa->id)
                ->where('status', 'disetujui');
        })
            ->orderByDesc('id')
            ->get();

        $selectedTahun = $request->integer('tahun_akademik_id') ?: $tahunAkademiks->first()?->id;
        $tahunAktif = $selectedTahun ? TahunAkademik::find($selectedTahun) : null;

        $details = collect();
        $totalSks = 0;
        $ips = 0.0;

        if ($selectedTahun) {
            $details = KrsDetail::with([
                'krs',
                'kelasKuliah.mataKuliah',
                'nilai',
            ])
                ->whereHas('krs', function ($query) use ($mahasiswa, $selectedTahun) {
                    $query->where('mahasiswa_id', $mahasiswa->id)
                        ->where('tahun_akademik_id', $selectedTahun)
                        ->where('status', 'disetujui');
                })
                ->get();

            $totalSks = $details->sum('sks');
            $ips = $this->hitungIps($details, $totalSks);
        }

        return view('mahasiswa.khs.index', compact(
            'mahasiswa',
            'tahunAkademiks',
            'selectedTahun',
            'tahunAktif',
            'details',
            'totalSks',
            'ips'
        ));
    }

    public function print(Request $request)
    {
        $mahasiswa = Auth::user()?->mahasiswa;
        abort_unless($mahasiswa, 403);

        $validated = $request->validate([
            'tahun_akademik_id' => ['required', 'exists:tahun_akademiks,id'],
        ]);

        $tahun = TahunAkademik::findOrFail($validated['tahun_akademik_id']);

        $details = KrsDetail::with([
            'kelasKuliah.mataKuliah',
            'nilai',
        ])
            ->whereHas('krs', function ($query) use ($mahasiswa, $validated) {
                $query->where('mahasiswa_id', $mahasiswa->id)
                    ->where('tahun_akademik_id', $validated['tahun_akademik_id'])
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

        return Pdf::loadView('superadmin.khs.pdf', [
            'mahasiswa' => $mahasiswa->loadMissing('programStudi'),
            'tahun' => $tahun,
            'details' => $details,
            'totalSks' => $totalSks,
            'ips' => $ips,
            'verificationCode' => $verificationCode,
            'verificationUrl' => $verificationUrl,
            'qrCode' => $qrCode,
        ])->setPaper('a4', 'portrait')->stream('KHS-' . $mahasiswa->nim . '.pdf');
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

        return $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.0;
    }
}
