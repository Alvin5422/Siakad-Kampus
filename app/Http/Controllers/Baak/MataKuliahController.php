<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Schema::hasTable('tahun_akademiks')
            ? DB::table('tahun_akademiks')
                ->where('is_active', 1)
                ->first()
            : null;

        $search = $request->search;
        $programStudiId = $request->program_studi_id;

        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();

        $mataKuliahs = MataKuliah::with('programStudi')
            ->when($search, function ($query) use ($search) {
                $query->where('kode_mk', 'like', '%' . $search . '%')
                    ->orWhere('nama_mk', 'like', '%' . $search . '%');
            })
            ->when($programStudiId, function ($query) use ($programStudiId) {
                $query->where('program_studi_id', $programStudiId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('baak.mata-kuliah.index', compact(
            'tahunAktif',
            'mataKuliahs',
            'programStudis',
            'search',
            'programStudiId'
        ));
    }
}