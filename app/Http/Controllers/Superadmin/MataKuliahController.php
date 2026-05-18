<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\KelasKuliah;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $archived = $request->boolean('archived');

        $mataKuliahs = MataKuliah::with('programStudi')
            ->when($archived, fn ($query) => $query->onlyTrashed())
            ->when($search, function ($query) use ($search) {
                $query->where('kode_mk', 'like', "%{$search}%")
                      ->orWhere('nama_mk', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();

        return view('superadmin.mata_kuliah.index', compact(
            'mataKuliahs',
            'programStudis',
            'archived'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_studi_id' => 'required',
            'kode_mk'          => 'required|unique:mata_kuliahs,kode_mk',
            'nama_mk'          => 'required',
            'sks'              => 'required|integer|min:1|max:6',
        ]);

        MataKuliah::create($request->all());

        activityLog(
            'course-add',
            'Mata kuliah ditambahkan',
            'Mata kuliah ' . $request->nama_mk . ' ditambahkan oleh ' . Auth::user()?->name,
            'success'
        );

        return back()->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $request->validate([
            'program_studi_id' => 'required',
            'kode_mk' => 'required|unique:mata_kuliahs,kode_mk,' . $mataKuliah->id,
            'nama_mk' => 'required',
            'sks'     => 'required|integer|min:1|max:6',
        ]);

        $mataKuliah->update($request->all());

        activityLog(
            'course-edit',
            'Mata kuliah diperbarui',
            'Mata kuliah ' . $mataKuliah->nama_mk . ' diperbarui oleh ' . Auth::user()?->name,
            'info'
        );

        return back()->with('success', 'Mata kuliah berhasil diupdate.');
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        if (KelasKuliah::where('mata_kuliah_id', $mataKuliah->id)->exists()) {
            return back()->with('error', 'Mata kuliah yang sudah dipakai pada kelas kuliah tidak boleh dihapus.');
        }

        $namaMk = $mataKuliah->nama_mk;
        $mataKuliah->delete();

        activityLog(
            'course-delete',
            'Mata kuliah dihapus',
            'Mata kuliah ' . $namaMk . ' dihapus oleh ' . Auth::user()?->name,
            'warning'
        );

        return back()->with('success', 'Mata kuliah berhasil dihapus.');
    }

    public function restore(int $id)
    {
        $mataKuliah = MataKuliah::onlyTrashed()->findOrFail($id);
        $mataKuliah->restore();

        activityLog(
            'course-restore',
            'Mata kuliah dipulihkan',
            'Mata kuliah ' . $mataKuliah->nama_mk . ' dipulihkan oleh ' . Auth::user()?->name,
            'success'
        );

        return back()->with('success', 'Mata kuliah berhasil dipulihkan.');
    }
}
