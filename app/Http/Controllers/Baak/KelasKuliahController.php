<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\KelasKuliah;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasKuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = (string) $request->input('search', '');
        $hari = (string) $request->input('hari', '');
        $modePertemuan = (string) $request->input('mode_pertemuan', '');
        $programStudiId = $request->integer('program_studi_id');
        $tahunAkademikId = $request->integer('tahun_akademik_id');

        $query = KelasKuliah::with([
            'tahunAkademik',
            'programStudi',
            'mataKuliah',
            'dosen',
        ]);

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_kelas', 'like', '%' . $search . '%')
                    ->orWhere('ruangan', 'like', '%' . $search . '%')
                    ->orWhereHas('mataKuliah', function ($mataKuliahQuery) use ($search) {
                        $mataKuliahQuery->where('nama_mk', 'like', '%' . $search . '%')
                            ->orWhere('kode_mk', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('dosen', function ($dosenQuery) use ($search) {
                        $dosenQuery->where('nama', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($hari !== '') {
            $query->where('hari', $hari);
        }

        if ($modePertemuan !== '') {
            $query->where('mode_pertemuan', $modePertemuan);
        }

        if ($programStudiId) {
            $query->where('program_studi_id', $programStudiId);
        }

        if ($tahunAkademikId) {
            $query->where('tahun_akademik_id', $tahunAkademikId);
        }

        $kelasKuliahs = $query
            ->orderByDesc('is_active')
            ->orderByRaw($this->hariOrderExpression())
            ->orderBy('jam_mulai')
            ->paginate(12)
            ->withQueryString();

        return view('baak.kelas_kuliah.index', [
            'kelasKuliahs' => $kelasKuliahs,
            'search' => $search,
            'hari' => $hari,
            'modePertemuan' => $modePertemuan,
            'programStudiId' => $programStudiId,
            'tahunAkademikId' => $tahunAkademikId,
            'programStudis' => ProgramStudi::orderBy('nama_prodi')->get(),
            'tahunAkademiks' => TahunAkademik::orderByDesc('is_active')->orderByDesc('id')->get(),
            'tahunAktif' => TahunAkademik::where('is_active', true)->first(),
            'totalKelas' => KelasKuliah::count(),
            'kelasAktif' => KelasKuliah::where('is_active', true)->count(),
            'kelasOnline' => KelasKuliah::whereIn('mode_pertemuan', ['online', 'hybrid'])->count(),
        ]);
    }

    private function hariOrderExpression(): string
    {
        if (DB::getDriverName() === 'mysql') {
            return "FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')";
        }

        return "CASE hari
            WHEN 'Senin' THEN 1
            WHEN 'Selasa' THEN 2
            WHEN 'Rabu' THEN 3
            WHEN 'Kamis' THEN 4
            WHEN 'Jumat' THEN 5
            WHEN 'Sabtu' THEN 6
            ELSE 7
        END";
    }
}
