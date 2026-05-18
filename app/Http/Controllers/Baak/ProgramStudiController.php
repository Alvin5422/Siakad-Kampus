<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProgramStudiController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Schema::hasTable('tahun_akademiks')
            ? DB::table('tahun_akademiks')
                ->where('is_active', 1)
                ->first()
            : null;

        $search = $request->search;
        $jenjang = $request->jenjang;

        $programStudis = ProgramStudi::query()
            ->when($search, function ($query) use ($search) {
                $query->where('kode_prodi', 'like', '%' . $search . '%')
                    ->orWhere('nama_prodi', 'like', '%' . $search . '%');
            })
            ->when($jenjang, function ($query) use ($jenjang) {
                $query->where('jenjang', $jenjang);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('baak.program-studi.index', compact(
            'tahunAktif',
            'programStudis',
            'search',
            'jenjang'
        ));
    }
}