<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramStudiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $jenjang = $request->get('jenjang');
        $archived = $request->boolean('archived');

        $query = ProgramStudi::query();

        if ($archived) {
            $query->onlyTrashed();
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_prodi', 'like', '%' . $search . '%')
                    ->orWhere('nama_prodi', 'like', '%' . $search . '%');
            });
        }

        if ($jenjang) {
            $query->where('jenjang', $jenjang);
        }

        $programStudis = $query->latest()->paginate(10)->withQueryString();

        $totalProdi = ProgramStudi::count();

        $jenjangTerbanyak = ProgramStudi::select('jenjang')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('jenjang')
            ->orderByDesc('total')
            ->first();

        $prodiHariIni = ProgramStudi::whereDate('created_at', today())->count();

        return view('superadmin.program-studi.index', compact(
            'programStudis',
            'totalProdi',
            'jenjangTerbanyak',
            'prodiHariIni',
            'search',
            'jenjang',
            'archived'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|unique:program_studis,kode_prodi',
            'nama_prodi' => 'required',
            'jenjang' => 'required',
        ]);

        $programStudi = ProgramStudi::create($validated);

        activityLog(
            'program-add',
            'Program Studi ' . $programStudi->nama_prodi . ' dibuat',
            'Master data program studi ditambahkan oleh ' . Auth::user()?->name,
            'success'
        );

        return back()->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function update(Request $request, ProgramStudi $programStudi)
    {
        $validated = $request->validate([
            'kode_prodi' => 'required|unique:program_studis,kode_prodi,' . $programStudi->id,
            'nama_prodi' => 'required',
            'jenjang' => 'required',
        ]);

        $programStudi->update($validated);

        activityLog(
            'program-edit',
            'Program Studi ' . $programStudi->nama_prodi . ' diperbarui',
            'Data program studi diperbarui oleh ' . Auth::user()?->name,
            'info'
        );

        return back()->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $programStudi)
    {
        $namaProdi = $programStudi->nama_prodi;

        $hasLinkedData = Mahasiswa::where('program_studi_id', $programStudi->id)->exists()
            || Dosen::where('program_studi_id', $programStudi->id)->exists()
            || MataKuliah::where('program_studi_id', $programStudi->id)->exists()
            || KelasKuliah::where('program_studi_id', $programStudi->id)->exists();

        if ($hasLinkedData) {
            $programStudi->update(['is_active' => false]);

            activityLog(
                'program-archive',
                'Program Studi ' . $namaProdi . ' dinonaktifkan',
                'Program studi dinonaktifkan karena sudah terhubung dengan data akademik oleh ' . Auth::user()?->name,
                'warning'
            );

            return back()->with('warning', 'Program studi sudah dipakai data akademik, sehingga dinonaktifkan dan tidak dihapus permanen.');
        }

        $programStudi->delete();

        activityLog(
            'program-delete',
            'Program Studi ' . $namaProdi . ' dihapus',
            'Data program studi dihapus oleh ' . Auth::user()?->name,
            'warning'
        );

        return back()->with('success', 'Program studi berhasil dihapus.');
    }

    public function restore(int $id)
    {
        $programStudi = ProgramStudi::onlyTrashed()->findOrFail($id);
        $programStudi->restore();
        $programStudi->update(['is_active' => true]);

        activityLog(
            'program-restore',
            'Program Studi ' . $programStudi->nama_prodi . ' dipulihkan',
            'Program studi dipulihkan oleh ' . Auth::user()?->name,
            'success'
        );

        return back()->with('success', 'Program studi berhasil dipulihkan.');
    }
}
