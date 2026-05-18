<?php

namespace App\Http\Controllers\Baak;

use App\Http\Controllers\Controller;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\Nilai;
use App\Models\PresensiMahasiswa;
use App\Models\PresensiPertemuan;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $selectedTahunId = $request->integer('tahun_akademik_id');
        $selectedProgramStudiId = $request->integer('program_studi_id');
        $tahunAkademiks = TahunAkademik::orderByDesc('is_active')->orderByDesc('id')->get();
        $programStudis = ProgramStudi::orderBy('nama_prodi')->get();
        $tahunAktif = $tahunAkademiks->firstWhere('is_active', true);
        $tahunDipilih = $selectedTahunId
            ? $tahunAkademiks->firstWhere('id', $selectedTahunId)
            : $tahunAktif;
        $programStudiDipilih = $selectedProgramStudiId
            ? $programStudis->firstWhere('id', $selectedProgramStudiId)
            : null;

        $tahunId = $tahunDipilih?->id;
        $programStudiId = $programStudiDipilih?->id;

        $krsQuery = Krs::query();
        $nilaiQuery = Nilai::query()->whereHas('krsDetail.krs');
        $mahasiswaQuery = Mahasiswa::query();
        $kelasQuery = DB::table('kelas_kuliahs');
        $presensiQuery = PresensiMahasiswa::query()->whereHas('pertemuan.kelasKuliah');

        if ($tahunId) {
            $krsQuery->where('tahun_akademik_id', $tahunId);
            $nilaiQuery->whereHas('krsDetail.krs', fn ($query) => $query->where('tahun_akademik_id', $tahunId));
            $mahasiswaQuery->whereHas('krs', fn ($query) => $query->where('tahun_akademik_id', $tahunId));
            $kelasQuery->where('tahun_akademik_id', $tahunId);
            $presensiQuery->whereHas('pertemuan.kelasKuliah', fn ($query) => $query->where('tahun_akademik_id', $tahunId));
        }

        if ($programStudiId) {
            $krsQuery->whereHas('mahasiswa', fn ($query) => $query->where('program_studi_id', $programStudiId));
            $nilaiQuery->whereHas('krsDetail.krs.mahasiswa', fn ($query) => $query->where('program_studi_id', $programStudiId));
            $mahasiswaQuery->where('program_studi_id', $programStudiId);
            $kelasQuery->where('program_studi_id', $programStudiId);
            $presensiQuery->whereHas('pertemuan.kelasKuliah', fn ($query) => $query->where('program_studi_id', $programStudiId));
        }

        $kelasPenuh = KrsDetail::query()
            ->join('kelas_kuliahs', 'krs_details.kelas_kuliah_id', '=', 'kelas_kuliahs.id')
            ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
            ->select('kelas_kuliahs.id', 'kelas_kuliahs.kuota')
            ->when($tahunId, fn ($query) => $query->where('kelas_kuliahs.tahun_akademik_id', $tahunId))
            ->when($programStudiId, fn ($query) => $query->where('kelas_kuliahs.program_studi_id', $programStudiId))
            ->whereIn('krs.status', ['draft', 'diajukan', 'disetujui'])
            ->groupBy('kelas_kuliahs.id', 'kelas_kuliahs.kuota')
            ->havingRaw('COUNT(krs_details.id) >= kelas_kuliahs.kuota')
            ->get()
            ->count();

        $totalPresensi = (clone $presensiQuery)->count();
        $totalHadir = (clone $presensiQuery)->where('status', 'hadir')->count();

        $stats = [
            'total_krs' => (clone $krsQuery)->count(),
            'krs_diajukan' => (clone $krsQuery)->where('status', 'diajukan')->count(),
            'krs_disetujui' => (clone $krsQuery)->where('status', 'disetujui')->count(),
            'rata_nilai' => round((float) ((clone $nilaiQuery)->avg('nilai_akhir') ?? 0), 2),
            'mahasiswa_terlibat' => (clone $mahasiswaQuery)->count(),
            'total_kelas' => (clone $kelasQuery)->count(),
            'kelas_penuh' => $kelasPenuh,
            'persentase_hadir' => $totalPresensi > 0 ? round(($totalHadir / $totalPresensi) * 100, 2) : 0,
        ];

        $ringkasanProdi = ProgramStudi::query()
            ->select('program_studis.id', 'program_studis.nama_prodi')
            ->selectSub(function ($query) use ($tahunId) {
                $query->from('mahasiswas')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('mahasiswas.program_studi_id', 'program_studis.id');

                if ($tahunId) {
                    $query->whereExists(function ($exists) use ($tahunId) {
                        $exists->selectRaw(1)
                            ->from('krs')
                            ->whereColumn('krs.mahasiswa_id', 'mahasiswas.id')
                            ->where('krs.tahun_akademik_id', $tahunId);
                    });
                }
            }, 'total_mahasiswa')
            ->selectSub(function ($query) use ($tahunId) {
                $query->from('kelas_kuliahs')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('kelas_kuliahs.program_studi_id', 'program_studis.id');

                if ($tahunId) {
                    $query->where('kelas_kuliahs.tahun_akademik_id', $tahunId);
                }
            }, 'total_kelas')
            ->selectSub(function ($query) use ($tahunId) {
                $query->from('krs')
                    ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('mahasiswas.program_studi_id', 'program_studis.id')
                    ->where('krs.status', 'disetujui');

                if ($tahunId) {
                    $query->where('krs.tahun_akademik_id', $tahunId);
                }
            }, 'krs_disetujui')
            ->selectSub(function ($query) use ($tahunId) {
                $query->from('nilais')
                    ->join('krs_details', 'nilais.krs_detail_id', '=', 'krs_details.id')
                    ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
                    ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
                    ->selectRaw('ROUND(AVG(nilais.nilai_akhir), 2)')
                    ->whereColumn('mahasiswas.program_studi_id', 'program_studis.id');

                if ($tahunId) {
                    $query->where('krs.tahun_akademik_id', $tahunId);
                }
            }, 'rata_nilai')
            ->when($programStudiId, fn ($query) => $query->where('program_studis.id', $programStudiId))
            ->orderBy('program_studis.nama_prodi')
            ->get();

        $topMahasiswa = KrsDetail::query()
            ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
            ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
            ->join('nilais', 'nilais.krs_detail_id', '=', 'krs_details.id')
            ->select(
                'mahasiswas.nama',
                'mahasiswas.nim',
                DB::raw('ROUND(AVG(nilais.nilai_akhir), 2) as rata_nilai'),
                DB::raw('SUM(krs_details.sks) as total_sks')
            )
            ->when($tahunId, fn ($query) => $query->where('krs.tahun_akademik_id', $tahunId))
            ->where('krs.status', 'disetujui')
            ->groupBy('mahasiswas.id', 'mahasiswas.nama', 'mahasiswas.nim')
            ->orderByDesc('rata_nilai')
            ->limit(10)
            ->get();

        $rekapNilaiPerKelas = KrsDetail::query()
            ->join('kelas_kuliahs', 'krs_details.kelas_kuliah_id', '=', 'kelas_kuliahs.id')
            ->join('mata_kuliahs', 'kelas_kuliahs.mata_kuliah_id', '=', 'mata_kuliahs.id')
            ->join('nilais', 'nilais.krs_detail_id', '=', 'krs_details.id')
            ->select(
                'kelas_kuliahs.id',
                'kelas_kuliahs.nama_kelas',
                'mata_kuliahs.kode_mk',
                'mata_kuliahs.nama_mk',
                DB::raw('ROUND(AVG(nilais.nilai_akhir), 2) as rata_nilai'),
                DB::raw("SUM(CASE WHEN nilais.nilai_huruf = 'A' THEN 1 ELSE 0 END) as total_a"),
                DB::raw("SUM(CASE WHEN nilais.nilai_huruf IN ('D', 'E') THEN 1 ELSE 0 END) as total_remedial")
            )
            ->when($tahunId, fn ($query) => $query->where('kelas_kuliahs.tahun_akademik_id', $tahunId))
            ->when($programStudiId, fn ($query) => $query->where('kelas_kuliahs.program_studi_id', $programStudiId))
            ->groupBy('kelas_kuliahs.id', 'kelas_kuliahs.nama_kelas', 'mata_kuliahs.kode_mk', 'mata_kuliahs.nama_mk')
            ->orderByDesc('rata_nilai')
            ->limit(10)
            ->get();

        $rekapPresensiPerKelas = PresensiMahasiswa::query()
            ->join('presensi_pertemuans', 'presensi_mahasiswas.presensi_pertemuan_id', '=', 'presensi_pertemuans.id')
            ->join('kelas_kuliahs', 'presensi_pertemuans.kelas_kuliah_id', '=', 'kelas_kuliahs.id')
            ->join('mata_kuliahs', 'kelas_kuliahs.mata_kuliah_id', '=', 'mata_kuliahs.id')
            ->select(
                'kelas_kuliahs.id',
                'kelas_kuliahs.nama_kelas',
                'mata_kuliahs.kode_mk',
                'mata_kuliahs.nama_mk',
                DB::raw('COUNT(presensi_mahasiswas.id) as total_presensi'),
                DB::raw("SUM(CASE WHEN presensi_mahasiswas.status = 'hadir' THEN 1 ELSE 0 END) as total_hadir"),
                DB::raw("SUM(CASE WHEN presensi_mahasiswas.status = 'izin' THEN 1 ELSE 0 END) as total_izin"),
                DB::raw("SUM(CASE WHEN presensi_mahasiswas.status = 'sakit' THEN 1 ELSE 0 END) as total_sakit"),
                DB::raw("SUM(CASE WHEN presensi_mahasiswas.status = 'alfa' THEN 1 ELSE 0 END) as total_alfa")
            )
            ->when($tahunId, fn ($query) => $query->where('kelas_kuliahs.tahun_akademik_id', $tahunId))
            ->when($programStudiId, fn ($query) => $query->where('kelas_kuliahs.program_studi_id', $programStudiId))
            ->groupBy('kelas_kuliahs.id', 'kelas_kuliahs.nama_kelas', 'mata_kuliahs.kode_mk', 'mata_kuliahs.nama_mk')
            ->orderByDesc('total_presensi')
            ->limit(10)
            ->get();

        $trenKrsPerSemester = Krs::query()
            ->join('tahun_akademiks', 'krs.tahun_akademik_id', '=', 'tahun_akademiks.id')
            ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
            ->select(
                'tahun_akademiks.id',
                'tahun_akademiks.nama',
                'tahun_akademiks.semester',
                DB::raw('COUNT(krs.id) as total_krs'),
                DB::raw("SUM(CASE WHEN krs.status = 'disetujui' THEN 1 ELSE 0 END) as total_disetujui"),
                DB::raw("SUM(CASE WHEN krs.status = 'diajukan' THEN 1 ELSE 0 END) as total_diajukan")
            )
            ->when($programStudiId, fn ($query) => $query->where('mahasiswas.program_studi_id', $programStudiId))
            ->groupBy('tahun_akademiks.id', 'tahun_akademiks.nama', 'tahun_akademiks.semester')
            ->orderBy('tahun_akademiks.id')
            ->get();

        $distribusiNilaiHuruf = Nilai::query()
            ->join('krs_details', 'nilais.krs_detail_id', '=', 'krs_details.id')
            ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
            ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
            ->select('nilais.nilai_huruf', DB::raw('COUNT(nilais.id) as total'))
            ->when($tahunId, fn ($query) => $query->where('krs.tahun_akademik_id', $tahunId))
            ->when($programStudiId, fn ($query) => $query->where('mahasiswas.program_studi_id', $programStudiId))
            ->groupBy('nilais.nilai_huruf')
            ->orderBy('nilais.nilai_huruf')
            ->get();

        $distribusiNilaiPerProdi = ProgramStudi::query()
            ->select('program_studis.nama_prodi')
            ->selectSub(function ($query) use ($tahunId) {
                $query->from('nilais')
                    ->join('krs_details', 'nilais.krs_detail_id', '=', 'krs_details.id')
                    ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
                    ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
                    ->selectRaw('ROUND(AVG(nilais.nilai_akhir), 2)')
                    ->whereColumn('mahasiswas.program_studi_id', 'program_studis.id');

                if ($tahunId) {
                    $query->where('krs.tahun_akademik_id', $tahunId);
                }
            }, 'rata_nilai')
            ->when($programStudiId, fn ($query) => $query->where('program_studis.id', $programStudiId))
            ->orderBy('program_studis.nama_prodi')
            ->get();

        $statusMahasiswa = Mahasiswa::query()
            ->select('status', DB::raw('COUNT(id) as total'))
            ->when($programStudiId, fn ($query) => $query->where('program_studi_id', $programStudiId))
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        $rekapPresensiMahasiswa = PresensiMahasiswa::query()
            ->select('status', DB::raw('COUNT(presensi_mahasiswas.id) as total'))
            ->whereHas('pertemuan.kelasKuliah', function ($query) use ($tahunId, $programStudiId) {
                if ($tahunId) {
                    $query->where('tahun_akademik_id', $tahunId);
                }

                if ($programStudiId) {
                    $query->where('program_studi_id', $programStudiId);
                }
            })
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        $rekapAktivitasDosen = PresensiPertemuan::query()
            ->join('kelas_kuliahs', 'presensi_pertemuans.kelas_kuliah_id', '=', 'kelas_kuliahs.id')
            ->join('dosens', 'kelas_kuliahs.dosen_id', '=', 'dosens.id')
            ->select(
                'dosens.nama',
                DB::raw('COUNT(presensi_pertemuans.id) as total_pertemuan'),
                DB::raw("SUM(CASE WHEN presensi_pertemuans.status = 'dibuka' THEN 1 ELSE 0 END) as sesi_dibuka"),
                DB::raw("SUM(CASE WHEN presensi_pertemuans.status = 'ditutup' THEN 1 ELSE 0 END) as sesi_ditutup")
            )
            ->when($tahunId, fn ($query) => $query->where('kelas_kuliahs.tahun_akademik_id', $tahunId))
            ->when($programStudiId, fn ($query) => $query->where('kelas_kuliahs.program_studi_id', $programStudiId))
            ->groupBy('dosens.id', 'dosens.nama')
            ->orderByDesc('total_pertemuan')
            ->limit(10)
            ->get();

        return view('baak.laporan.index', compact(
            'tahunAkademiks',
            'programStudis',
            'tahunAktif',
            'tahunDipilih',
            'programStudiDipilih',
            'stats',
            'ringkasanProdi',
            'topMahasiswa',
            'trenKrsPerSemester',
            'distribusiNilaiHuruf',
            'distribusiNilaiPerProdi',
            'statusMahasiswa',
            'rekapPresensiMahasiswa',
            'rekapAktivitasDosen',
            'rekapNilaiPerKelas',
            'rekapPresensiPerKelas'
        ));
    }

    public function export(Request $request, string $type = 'krs'): StreamedResponse
    {
        $selectedTahunId = $request->integer('tahun_akademik_id');
        $selectedProgramStudiId = $request->integer('program_studi_id');
        $tahun = $selectedTahunId ? TahunAkademik::find($selectedTahunId) : TahunAkademik::where('is_active', true)->first();
        $programStudi = $selectedProgramStudiId ? ProgramStudi::find($selectedProgramStudiId) : null;

        return match ($type) {
            'nilai' => $this->exportNilai($tahun?->id, $programStudi?->id),
            'presensi' => $this->exportPresensi($tahun?->id, $programStudi?->id),
            default => $this->exportKrs($tahun?->id, $programStudi?->id),
        };
    }

    private function exportKrs(?int $tahunId, ?int $programStudiId): StreamedResponse
    {
        $rows = Krs::with(['mahasiswa.programStudi', 'tahunAkademik', 'details'])
            ->when($tahunId, fn ($query) => $query->where('tahun_akademik_id', $tahunId))
            ->when($programStudiId, fn ($query) => $query->whereHas('mahasiswa', fn ($subQuery) => $subQuery->where('program_studi_id', $programStudiId)))
            ->latest()
            ->get();

        $filename = 'laporan-krs-' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Mahasiswa', 'NIM', 'Program Studi', 'Tahun Akademik', 'Status', 'Total SKS']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->mahasiswa->nama ?? '-',
                    $row->mahasiswa->nim ?? '-',
                    $row->mahasiswa->programStudi->nama_prodi ?? '-',
                    $row->tahunAkademik ? $row->tahunAkademik->nama . ' - ' . ucfirst($row->tahunAkademik->semester) : '-',
                    $row->status,
                    $row->details->sum('sks'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function exportNilai(?int $tahunId, ?int $programStudiId): StreamedResponse
    {
        $rows = Nilai::with(['krsDetail.krs.mahasiswa.programStudi', 'krsDetail.kelasKuliah.mataKuliah'])
            ->when($tahunId, fn ($query) => $query->whereHas('krsDetail.krs', fn ($subQuery) => $subQuery->where('tahun_akademik_id', $tahunId)))
            ->when($programStudiId, fn ($query) => $query->whereHas('krsDetail.krs.mahasiswa', fn ($subQuery) => $subQuery->where('program_studi_id', $programStudiId)))
            ->get();

        $filename = 'laporan-nilai-' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Mahasiswa', 'NIM', 'Program Studi', 'Kode MK', 'Mata Kuliah', 'Kelas', 'Nilai Akhir', 'Nilai Huruf']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->krsDetail->krs->mahasiswa->nama ?? '-',
                    $row->krsDetail->krs->mahasiswa->nim ?? '-',
                    $row->krsDetail->krs->mahasiswa->programStudi->nama_prodi ?? '-',
                    $row->krsDetail->kelasKuliah->mataKuliah->kode_mk ?? '-',
                    $row->krsDetail->kelasKuliah->mataKuliah->nama_mk ?? '-',
                    $row->krsDetail->kelasKuliah->nama_kelas ?? '-',
                    $row->nilai_akhir,
                    $row->nilai_huruf,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function exportPresensi(?int $tahunId, ?int $programStudiId): StreamedResponse
    {
        $rows = PresensiMahasiswa::with(['mahasiswa.programStudi', 'pertemuan.kelasKuliah.mataKuliah'])
            ->when($tahunId, fn ($query) => $query->whereHas('pertemuan.kelasKuliah', fn ($subQuery) => $subQuery->where('tahun_akademik_id', $tahunId)))
            ->when($programStudiId, fn ($query) => $query->whereHas('mahasiswa', fn ($subQuery) => $subQuery->where('program_studi_id', $programStudiId)))
            ->orderByDesc('id')
            ->get();

        $filename = 'laporan-presensi-' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Mahasiswa', 'NIM', 'Program Studi', 'Kode MK', 'Mata Kuliah', 'Kelas', 'Pertemuan', 'Tanggal', 'Status']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->mahasiswa->nama ?? '-',
                    $row->mahasiswa->nim ?? '-',
                    $row->mahasiswa->programStudi->nama_prodi ?? '-',
                    $row->pertemuan->kelasKuliah->mataKuliah->kode_mk ?? '-',
                    $row->pertemuan->kelasKuliah->mataKuliah->nama_mk ?? '-',
                    $row->pertemuan->kelasKuliah->nama_kelas ?? '-',
                    $row->pertemuan->pertemuan ?? '-',
                    $row->pertemuan->tanggal?->format('Y-m-d') ?? '-',
                    $row->status,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
