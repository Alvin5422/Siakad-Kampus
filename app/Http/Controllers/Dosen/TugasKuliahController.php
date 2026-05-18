<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasKuliah;
use App\Models\TugasKuliah;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\PengumpulanTugas;
use App\Models\KrsDetail;

class TugasKuliahController extends Controller
{
    public function index(KelasKuliah $kelas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);

        $kelas->load([
            'mataKuliah',
            'programStudi',
            'tugasKuliahs',
        ]);

        return view('dosen.kelas.tugas', compact('kelas', 'dosen'));
    }

    public function store(Request $request, KelasKuliah $kelas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);

        $validated = $request->validate([
            'pertemuan' => ['nullable', 'integer', 'min:1'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'deadline' => ['nullable', 'date'],
            'file_tugas' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx,zip,rar',
                'max:10240',
            ],
        ]);

        $fileTugasPath = null;

        if ($request->hasFile('file_tugas')) {
            $fileTugasPath = $request->file('file_tugas')
                ->store('tugas/file', 'public');
        }

        $tugas = TugasKuliah::create([
            'kelas_kuliah_id' => $kelas->id,
            'dosen_id' => $dosen->id,
            'pertemuan' => $validated['pertemuan'] ?? null,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_tugas' => $fileTugasPath,
            'deadline' => $validated['deadline'] ?? null,
            'is_published' => true,
        ]);

        SystemNotifier::notifyClassParticipants(
            $kelas,
            'Tugas Baru Tersedia',
            'Dosen menambahkan tugas baru "' . $tugas->judul . '" pada kelas ' . $kelas->nama_kelas . '.',
            'warning',
            route('mahasiswa.kelas.tugas', $kelas),
            [
                'kelas_kuliah_id' => $kelas->id,
                'tugas_kuliah_id' => $tugas->id,
            ]
        );

        return back()->with('success', 'Tugas kuliah berhasil dibuat.');
    }

    public function destroy(KelasKuliah $kelas, TugasKuliah $tugas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);
        abort_unless($tugas->kelas_kuliah_id === $kelas->id, 404);

        if ($tugas->file_tugas) {
            Storage::disk('public')->delete($tugas->file_tugas);
        }

        $tugas->delete();

        return back()->with('success', 'Tugas kuliah berhasil dihapus.');
    }

    public function pengumpulan(KelasKuliah $kelas, TugasKuliah $tugas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);
        abort_unless($tugas->kelas_kuliah_id === $kelas->id, 404);

        $kelas->load([
            'mataKuliah',
            'programStudi',
        ]);

        $tugas->load([
            'pengumpulanTugas.mahasiswa',
        ]);

        $mahasiswaKelas = KrsDetail::with('krs.mahasiswa')
            ->where('kelas_kuliah_id', $kelas->id)
            ->whereHas('krs', function ($q) {
                $q->where('status', 'disetujui');
            })
            ->get()
            ->pluck('krs.mahasiswa')
            ->filter()
            ->values();

        return view('dosen.kelas.pengumpulan-tugas', compact(
            'kelas',
            'tugas',
            'mahasiswaKelas'
        ));
    }

    public function nilaiPengumpulan(Request $request, KelasKuliah $kelas, TugasKuliah $tugas, PengumpulanTugas $pengumpulan)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);
        abort_unless($tugas->kelas_kuliah_id === $kelas->id, 404);
        abort_unless($pengumpulan->tugas_kuliah_id === $tugas->id, 404);

        $validated = $request->validate([
            'nilai' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string'],
        ]);

        $pengumpulan->update([
            'nilai' => $validated['nilai'] ?? null,
            'feedback' => $validated['feedback'] ?? null,
        ]);

        $pengumpulan->loadMissing('mahasiswa');

        if ($pengumpulan->mahasiswa) {
            SystemNotifier::notifyMahasiswa(
                $pengumpulan->mahasiswa,
                'Tugas Sudah Dinilai',
                'Tugas "' . $tugas->judul . '" pada kelas ' . $kelas->nama_kelas . ' sudah diberi nilai atau feedback oleh dosen.',
                'success',
                route('mahasiswa.kelas.tugas', $kelas),
                [
                    'kelas_kuliah_id' => $kelas->id,
                    'tugas_kuliah_id' => $tugas->id,
                    'pengumpulan_tugas_id' => $pengumpulan->id,
                ]
            );
        }

        return back()->with('success', 'Nilai dan feedback berhasil disimpan.');
    }
}
