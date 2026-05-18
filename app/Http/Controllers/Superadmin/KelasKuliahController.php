<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasKuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $hari = $request->get('hari');
        $modePertemuan = $request->get('mode_pertemuan');
        $archived = $request->boolean('archived');

        $query = KelasKuliah::with([
            'tahunAkademik',
            'programStudi',
            'mataKuliah',
            'dosen',
        ]);

        if ($archived) {
            $query->onlyTrashed();
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_kelas', 'like', '%' . $search . '%')
                    ->orWhere('ruangan', 'like', '%' . $search . '%')
                    ->orWhereHas('mataKuliah', function ($mk) use ($search) {
                        $mk->where('nama_mk', 'like', '%' . $search . '%')
                            ->orWhere('kode_mk', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('dosen', function ($dosen) use ($search) {
                        $dosen->where('nama', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($hari) {
            $query->where('hari', $hari);
        }

        if ($modePertemuan) {
            $query->where('mode_pertemuan', $modePertemuan);
        }

        $kelasKuliahs = $query
            ->orderByRaw($this->hariOrderExpression())
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        $tahunAkademiks = TahunAkademik::orderByDesc('is_active')
            ->latest()
            ->get();

        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();
        $mataKuliahs = MataKuliah::orderBy('nama_mk')->get();
        $dosens = Dosen::orderBy('nama')->get();

        $totalKelas = KelasKuliah::count();
        $kelasAktif = KelasKuliah::where('is_active', true)->count();
        $tahunAktif = TahunAkademik::where('is_active', true)->first();

        return view('superadmin.kelas_kuliah.index', compact(
            'kelasKuliahs',
            'tahunAkademiks',
            'programStudis',
            'mataKuliahs',
            'dosens',
            'totalKelas',
            'kelasAktif',
            'tahunAktif',
            'search',
            'hari',
            'modePertemuan',
            'archived'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_akademik_id' => 'required|exists:tahun_akademiks,id',
            'program_studi_id' => 'required|exists:program_studis,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'dosen_id' => 'required|exists:dosens,id',
            'nama_kelas' => 'required|string|max:50',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'ruangan' => 'nullable|string|max:100',
            'kuota' => 'required|integer|min:1|max:200',
            'mode_pertemuan' => 'required|in:offline,online,hybrid',
            'platform_online' => 'nullable|string|max:100',
            'link_online' => 'nullable|url|max:500',
            'catatan_online' => 'nullable|string|max:1000',
        ]);

        $validated['is_active'] = true;

        KelasKuliah::create($validated);

        activityLog(
            'class-add',
            'Kelas kuliah ditambahkan',
            'Kelas ' . $validated['nama_kelas'] . ' berhasil dibuat',
            'success'
        );

        return back()->with('success', 'Kelas kuliah berhasil ditambahkan.');
    }

    public function update(Request $request, KelasKuliah $kelasKuliah)
    {
        $validated = $request->validate([
            'tahun_akademik_id' => 'required|exists:tahun_akademiks,id',
            'program_studi_id' => 'required|exists:program_studis,id',
            'mata_kuliah_id' => 'required|exists:mata_kuliahs,id',
            'dosen_id' => 'required|exists:dosens,id',
            'nama_kelas' => 'required|string|max:50',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'ruangan' => 'nullable|string|max:100',
            'kuota' => 'required|integer|min:1|max:200',
            'is_active' => 'required|boolean',
            'mode_pertemuan' => 'required|in:offline,online,hybrid',
            'platform_online' => 'nullable|string|max:100',
            'link_online' => 'nullable|url|max:500',
            'catatan_online' => 'nullable|string|max:1000',
        ]);

        $kelasKuliah->update($validated);

        activityLog(
            'class-edit',
            'Kelas kuliah diperbarui',
            'Kelas ' . $kelasKuliah->nama_kelas . ' berhasil diperbarui',
            'info'
        );

        return back()->with('success', 'Kelas kuliah berhasil diperbarui.');
    }

    public function destroy(KelasKuliah $kelasKuliah)
    {
        $nama = $kelasKuliah->nama_kelas;

        $hasAcademicHistory = $kelasKuliah->details()->exists()
            || $kelasKuliah->materiKuliahs()->exists()
            || $kelasKuliah->tugasKuliahs()->exists()
            || $kelasKuliah->presensiPertemuans()->exists();

        if ($hasAcademicHistory) {
            $kelasKuliah->update(['is_active' => false]);

            activityLog(
                'class-archive',
                'Kelas kuliah dinonaktifkan',
                'Kelas ' . $nama . ' dinonaktifkan karena sudah memiliki riwayat akademik.',
                'warning'
            );

            return back()->with('warning', 'Kelas kuliah yang sudah punya riwayat akademik dinonaktifkan, bukan dihapus.');
        }

        $kelasKuliah->delete();

        activityLog(
            'class-delete',
            'Kelas kuliah dihapus',
            'Kelas ' . $nama . ' berhasil dihapus',
            'warning'
        );

        return back()->with('success', 'Kelas kuliah berhasil dihapus.');
    }

    public function restore(int $id)
    {
        $kelasKuliah = KelasKuliah::onlyTrashed()->findOrFail($id);
        $kelasKuliah->restore();
        $kelasKuliah->update(['is_active' => true]);

        activityLog(
            'class-restore',
            'Kelas kuliah dipulihkan',
            'Kelas ' . $kelasKuliah->nama_kelas . ' dipulihkan.',
            'success'
        );

        return back()->with('success', 'Kelas kuliah berhasil dipulihkan.');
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
