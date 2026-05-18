<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $tahunAktif = Schema::hasTable('tahun_akademiks')
            ? DB::table('tahun_akademiks')
                ->where('is_active', 1)
                ->first()
            : null;

        $search = $request->search;
        $status = $request->status;
        $jenisMahasiswa = $request->jenis_mahasiswa;

        $mahasiswas = Mahasiswa::with('programStudi')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('nim', 'like', '%' . $search . '%');
                });
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($jenisMahasiswa, function ($query) use ($jenisMahasiswa) {
                $query->where('jenis_mahasiswa', $jenisMahasiswa);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('baak.mahasiswa.index', compact(
            'tahunAktif',
            'mahasiswas',
            'search',
            'status',
            'jenisMahasiswa'
        ));
    }
}