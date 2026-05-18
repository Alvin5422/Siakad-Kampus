<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\KelasKuliah;
use App\Models\MateriKuliah;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MateriKuliahController extends Controller
{
    public function index(KelasKuliah $kelas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);

        $kelas->load([
            'mataKuliah',
            'programStudi',
            'materiKuliahs.dosen',
        ]);

        return view('dosen.kelas.materi', compact('kelas', 'dosen'));
    }

    public function store(Request $request, KelasKuliah $kelas)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],

            'file_materi' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,ppt,pptx',
                'max:10240',
            ],

            'video_materi' => [
                'nullable',
                'file',
                'mimes:mp4,webm,mov',
                'max:51200',
            ],

            'link_video' => ['nullable', 'url', 'max:255'],
            'link_referensi' => ['nullable', 'string'],
        ]);

        $fileMateriPath = null;
        $videoMateriPath = null;

        if ($request->hasFile('file_materi')) {
            $fileMateriPath = $request->file('file_materi')
                ->store('materi/file', 'public');
        }

        if ($request->hasFile('video_materi')) {
            $videoMateriPath = $request->file('video_materi')
                ->store('materi/video', 'public');
        }

        $materi = MateriKuliah::create([
            'kelas_kuliah_id' => $kelas->id,
            'dosen_id' => $dosen->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'file_materi' => $fileMateriPath,
            'video_materi' => $videoMateriPath,
            'link_video' => $validated['link_video'] ?? null,
            'link_referensi' => $validated['link_referensi'] ?? null,
        ]);

        SystemNotifier::notifyClassParticipants(
            $kelas,
            'Materi Baru Ditambahkan',
            'Dosen menambahkan materi baru "' . $materi->judul . '" pada kelas ' . $kelas->nama_kelas . '.',
            'info',
            route('mahasiswa.kelas.materi', $kelas),
            [
                'kelas_kuliah_id' => $kelas->id,
                'materi_kuliah_id' => $materi->id,
            ]
        );

        return back()->with('success', 'Materi kuliah berhasil ditambahkan.');
    }

    public function destroy(KelasKuliah $kelas, MateriKuliah $materi)
    {
        $dosen = Auth::user()?->dosen;

        abort_unless($dosen && $kelas->dosen_id === $dosen->id, 403);
        abort_unless($materi->kelas_kuliah_id === $kelas->id, 404);

        if ($materi->file_materi) {
            Storage::disk('public')->delete($materi->file_materi);
        }

        if ($materi->video_materi) {
            Storage::disk('public')->delete($materi->video_materi);
        }

        $materi->delete();

        return back()->with('success', 'Materi kuliah berhasil dihapus.');
    }
}
