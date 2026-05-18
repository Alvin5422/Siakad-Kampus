<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DosenController extends Controller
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

        $dosens = Dosen::with(['programStudi', 'user'])
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('nidn', 'like', '%' . $search . '%');
            })
            ->when($status !== null && $status !== '', function ($query) use ($status) {
                $query->whereHas('user', function ($q) use ($status) {
                    $q->where('is_active', $status);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('baak.dosen.index', compact(
            'tahunAktif',
            'dosens',
            'search',
            'status'
        ));
    }
}