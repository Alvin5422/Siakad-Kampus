<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasKuliah;
use App\Models\TahunAkademik;
use App\Models\PresensiPertemuan;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{

    public function presensi(KelasKuliah $kelas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);

        $kelas->load([
            'mataKuliah',
            'programStudi',
            'tahunAkademik',
            'presensiPertemuans.presensiMahasiswas',
        ]);

        return view('dosen.kelas.presensi', compact('kelas', 'dosen'));
    }

    public function storePresensi(Request $request, KelasKuliah $kelas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);

        $validated = $request->validate([
            'pertemuan' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'topik' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ]);

        $pertemuan = PresensiPertemuan::updateOrCreate(
            [
                'kelas_kuliah_id' => $kelas->id,
                'pertemuan' => $validated['pertemuan'],
            ],
            [
                'tanggal' => $validated['tanggal'],
                'topik' => $validated['topik'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'dibuka',
            ]
        );

        SystemNotifier::notifyClassParticipants(
            $kelas,
            'Presensi Dibuka',
            'Presensi pertemuan ' . $pertemuan->pertemuan . ' untuk kelas ' . $kelas->nama_kelas . ' sudah dibuka oleh dosen.',
            'info',
            route('mahasiswa.kelas.presensi', $kelas),
            [
                'kelas_kuliah_id' => $kelas->id,
                'presensi_pertemuan_id' => $pertemuan->id,
            ]
        );

        return back()->with('success', 'Pertemuan presensi berhasil dibuat.');
    }

    public function updateStatusPresensi(Request $request, KelasKuliah $kelas, PresensiPertemuan $pertemuan)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);
        abort_unless($pertemuan->kelas_kuliah_id === $kelas->id, 404);

        $validated = $request->validate([
            'status' => ['required', 'in:dibuka,ditutup'],
        ]);

        $pertemuan->update([
            'status' => $validated['status'],
        ]);

        if ($validated['status'] === 'ditutup') {
            SystemNotifier::notifyClassParticipants(
                $kelas,
                'Presensi Ditutup',
                'Presensi pertemuan ' . $pertemuan->pertemuan . ' untuk kelas ' . $kelas->nama_kelas . ' sudah ditutup oleh dosen.',
                'warning',
                route('mahasiswa.kelas.presensi', $kelas),
                [
                    'kelas_kuliah_id' => $kelas->id,
                    'presensi_pertemuan_id' => $pertemuan->id,
                ]
            );
        }

        return back()->with('success', 'Status presensi berhasil diperbarui.');
    }

    public function index()
    {
        $dosen = Auth::user()?->dosen;

        $tahunAktif = TahunAkademik::where('is_active', true)->first();

        $kelas = collect();

        if ($dosen) {
            $kelas = KelasKuliah::with([
                'mataKuliah',
                'programStudi',
                'tahunAkademik',
                'details.krs.mahasiswa',
            ])
                ->where('dosen_id', $dosen->id)
                ->when($tahunAktif, function ($q) use ($tahunAktif) {
                    $q->where('tahun_akademik_id', $tahunAktif->id);
                })
                ->latest()
                ->get();
        }

        return view('dosen.kelas.index', compact(
            'dosen',
            'tahunAktif',
            'kelas'
        ));
    }
}
