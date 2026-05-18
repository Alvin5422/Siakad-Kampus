<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Schema::hasTable('tahun_akademiks')
            ? DB::table('tahun_akademiks')
                ->where('is_active', 1)
                ->first()
            : null;

        $data = Nilai::with([
            'krsDetail.krs.mahasiswa',
            'krsDetail.kelasKuliah.mataKuliah',
        ])
            ->latest()
            ->paginate(15);

        return view('baak.nilai.index', compact(
            'data',
            'tahunAktif'
        ));
    }
}