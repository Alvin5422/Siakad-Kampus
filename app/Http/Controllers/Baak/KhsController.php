<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class KhsController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Schema::hasTable('tahun_akademiks')
            ? DB::table('tahun_akademiks')->where('is_active', 1)->first()
            : null;

        $mahasiswas = Mahasiswa::with('programStudi')
            ->orderBy('nama')
            ->get();

        $tahunAkademiks = TahunAkademik::orderByDesc('id')->get();

        $selectedMahasiswa = $request->mahasiswa_id;
        $selectedTahun = $request->tahun_akademik_id;

        $details = collect();
        $mahasiswa = null;
        $tahunAkademik = null;

        if ($selectedMahasiswa && $selectedTahun) {
            $mahasiswa = Mahasiswa::with('programStudi')->find($selectedMahasiswa);
            $tahunAkademik = TahunAkademik::find($selectedTahun);

            $details = KrsDetail::with([
                'krs.mahasiswa.programStudi',
                'krs.tahunAkademik',
                'kelasKuliah.mataKuliah',
                'nilai',
            ])
                ->whereHas('krs', function ($q) use ($selectedMahasiswa, $selectedTahun) {
                    $q->where('mahasiswa_id', $selectedMahasiswa)
                        ->where('tahun_akademik_id', $selectedTahun)
                        ->where('status', 'disetujui');
                })
                ->get();
        }

        return view('baak.khs.index', compact(
            'tahunAktif',
            'mahasiswas',
            'tahunAkademiks',
            'selectedMahasiswa',
            'selectedTahun',
            'details',
            'mahasiswa',
            'tahunAkademik'
        ));
    }

   public function print(Request $request)
{
    $request->validate([
        'mahasiswa_id' => ['required', 'exists:mahasiswas,id'],
        'tahun_akademik_id' => ['required', 'exists:tahun_akademiks,id'],
    ]);

    $mahasiswa = Mahasiswa::with('programStudi')
        ->findOrFail($request->mahasiswa_id);

    $tahun = TahunAkademik::findOrFail($request->tahun_akademik_id);

    $details = KrsDetail::with([
        'kelasKuliah.mataKuliah',
        'nilai',
    ])
        ->whereHas('krs', function ($q) use ($request) {
            $q->where('mahasiswa_id', $request->mahasiswa_id)
                ->where('tahun_akademik_id', $request->tahun_akademik_id)
                ->where('status', 'disetujui');
        })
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

    $ips = $totalSks > 0 ? $totalBobot / $totalSks : 0;

    $verificationCode = 'KHS-' . $mahasiswa->nim . '-' . $tahun->id . '-' . now()->format('YmdHis');

    $qrCode = base64_encode(
        QrCode::format('svg')
            ->size(120)
            ->generate($verificationCode)
    );

    $pdf = Pdf::loadView('baak.khs.print', compact(
        'mahasiswa',
        'tahun',
        'details',
        'totalSks',
        'ips',
        'verificationCode',
        'qrCode'
    ))->setPaper('a4', 'portrait');

    return $pdf->stream('KHS-' . $mahasiswa->nim . '.pdf');
}
}
