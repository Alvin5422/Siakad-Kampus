<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TranskripController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Schema::hasTable('tahun_akademiks')
            ? DB::table('tahun_akademiks')
                ->where('is_active', 1)
                ->first()
            : null;

        $mahasiswas = Mahasiswa::with('programStudi')
            ->orderBy('nama')
            ->get();

        $selectedMahasiswa = $request->mahasiswa_id;

        $mahasiswa = null;
        $details = collect();
        $totalSks = 0;
        $ipk = 0;
                if ($selectedMahasiswa) {
            $mahasiswa = Mahasiswa::with('programStudi')
                ->find($selectedMahasiswa);

            $details = KrsDetail::with([
                'krs.tahunAkademik',
                'kelasKuliah.mataKuliah',
                'nilai',
            ])
                ->whereHas('krs', function ($q) use ($selectedMahasiswa) {
                    $q->where('mahasiswa_id', $selectedMahasiswa)
                        ->where('status', 'disetujui');
                })
                ->whereHas('nilai')
                ->get();
                
        }
                if ($details->count() > 0) {
            $totalSks = $details->sum('sks');

            $totalBobot = $details->sum(function ($detail) {
                $huruf = $detail->nilai?->nilai_huruf;

                $bobot = match ($huruf) {
                    'A' => 4,
                    'B' => 3,
                    'C' => 2,
                    'D' => 1,
                    'E' => 0,
                    default => 0,
                };

                return $detail->sks * $bobot;
            });

            $ipk = $totalSks > 0 ? $totalBobot / $totalSks : 0;
        }
                return view('baak.transkrip.index', compact(
            'tahunAktif',
            'mahasiswas',
            'selectedMahasiswa',
            'mahasiswa',
            'details',
            'totalSks',
            'ipk'
        ));
    }

    public function print(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => ['required', 'exists:mahasiswas,id'],
        ]);

        $mahasiswa = Mahasiswa::with('programStudi')
            ->findOrFail($request->mahasiswa_id);

        $details = KrsDetail::with([
            'krs.tahunAkademik',
            'kelasKuliah.mataKuliah',
            'nilai',
        ])
            ->whereHas('krs', function ($q) use ($request) {
                $q->where('mahasiswa_id', $request->mahasiswa_id)
                    ->where('status', 'disetujui');
            })
            ->whereHas('nilai')
            ->get();
                    $totalSks = $details->sum('sks');

        $totalBobot = $details->sum(function ($detail) {
            $huruf = $detail->nilai?->nilai_huruf;

            $bobot = match ($huruf) {
                'A' => 4,
                'B' => 3,
                'C' => 2,
                'D' => 1,
                'E' => 0,
                default => 0,
            };

            return $detail->sks * $bobot;
        });

        $ipk = $totalSks > 0 ? $totalBobot / $totalSks : 0;

        $verificationCode = 'TRANSKRIP-' . $mahasiswa->nim . '-' . now()->format('YmdHis');

        $qrCode = base64_encode(
            QrCode::format('svg')
                ->size(120)
                ->generate($verificationCode)
        );

        $pdf = Pdf::loadView('baak.transkrip.print', compact(
            'mahasiswa',
            'details',
            'totalSks',
            'ipk',
            'verificationCode',
            'qrCode'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('TRANSKRIP-' . $mahasiswa->nim . '.pdf');
    }
}