<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\TahunAkademik;
use App\Support\SystemNotifier;
use Illuminate\Http\Request;

class TahunAkademikController extends Controller
{
    public function index(Request $request)
    {
        $archived = $request->boolean('archived');

        $tahunAkademiks = TahunAkademik::query()
            ->when($archived, fn ($query) => $query->onlyTrashed())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $total = TahunAkademik::count();
        $aktif = TahunAkademik::where('is_active', true)->first();

        return view('superadmin.tahun-akademik.index', compact(
            'tahunAkademiks',
            'total',
            'aktif',
            'archived'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|max:100',
            'semester' => 'required|in:ganjil,genap,pendek',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        TahunAkademik::create([
            'nama' => $validated['nama'],
            'semester' => $validated['semester'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'is_active' => false,
        ]);

        activityLog(
            'term-add',
            'Tahun akademik ditambahkan',
            $validated['nama'] . ' - ' . $validated['semester'] . ' (' . $validated['tanggal_mulai'] . ' s/d ' . $validated['tanggal_selesai'] . ')',
            'success'
        );

        return back()->with('success', 'Tahun akademik berhasil ditambahkan.');
    }

    public function update(Request $request, TahunAkademik $tahunAkademik)
    {
        $validated = $request->validate([
            'nama' => 'required|max:100',
            'semester' => 'required|in:ganjil,genap,pendek',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $tahunAkademik->update($validated);

        activityLog(
            'term-edit',
            'Tahun akademik diperbarui',
            $tahunAkademik->nama,
            'info'
        );

        return back()->with('success', 'Tahun akademik berhasil diperbarui.');
    }

    public function destroy(TahunAkademik $tahunAkademik)
    {
        if ($tahunAkademik->is_active) {
            return back()->withErrors([
                'tahun_akademik' => 'Tahun akademik aktif tidak boleh dihapus. Nonaktifkan dan pindahkan periode aktif terlebih dahulu.',
            ]);
        }

        $hasLinkedData = Krs::where('tahun_akademik_id', $tahunAkademik->id)->exists()
            || KelasKuliah::where('tahun_akademik_id', $tahunAkademik->id)->exists();

        if ($hasLinkedData) {
            return back()->with('error', 'Tahun akademik yang sudah dipakai pada KRS atau kelas kuliah tidak boleh dihapus.');
        }

        $nama = $tahunAkademik->nama;

        $tahunAkademik->delete();

        activityLog(
            'term-delete',
            'Tahun akademik dihapus',
            $nama,
            'warning'
        );

        return back()->with('success', 'Tahun akademik berhasil dihapus.');
    }

    public function activate(TahunAkademik $tahunAkademik)
    {
        TahunAkademik::query()->update([
            'is_active' => false,
        ]);

        $tahunAkademik->update([
            'is_active' => true,
        ]);

        activityLog(
            'term-activate',
            'Tahun akademik diaktifkan',
            $tahunAkademik->nama,
            'success'
        );

        SystemNotifier::notifyRoles(
            ['mahasiswa', 'dosen', 'baak', 'superadmin'],
            'Periode Akademik Aktif Diperbarui',
            'Tahun akademik aktif kini berubah ke ' . $tahunAkademik->nama . ' semester ' . $tahunAkademik->semester . '.',
            'info',
            route('notifications.index'),
            [
                'tahun_akademik_id' => $tahunAkademik->id,
                'scope' => 'active_term',
            ]
        );

        return back()->with('success', 'Tahun akademik aktif diperbarui.');
    }

    public function restore(int $id)
    {
        $tahunAkademik = TahunAkademik::onlyTrashed()->findOrFail($id);
        $tahunAkademik->restore();

        activityLog(
            'term-restore',
            'Tahun akademik dipulihkan',
            $tahunAkademik->nama,
            'success'
        );

        return back()->with('success', 'Tahun akademik berhasil dipulihkan.');
    }
}
