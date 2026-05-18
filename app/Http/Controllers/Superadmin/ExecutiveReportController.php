<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\BackupLog;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Nilai;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ExecutiveReportController extends Controller
{
    public function index()
    {
        $tahunAktif = TahunAkademik::query()->where('is_active', true)->first();

        $summary = [
            'users' => User::query()->count(),
            'users_active' => User::query()->where('is_active', true)->count(),
            'users_pending' => User::query()->where('status', 'pending')->count(),
            'users_suspended' => User::query()->where('status', 'suspended')->count(),
            'mahasiswa' => Mahasiswa::query()->count(),
            'dosen' => DB::table('dosens')->count(),
            'program_studi' => ProgramStudi::query()->whereNull('deleted_at')->count(),
            'krs_pending' => Krs::query()->where('status', 'diajukan')->count(),
            'krs_disetujui' => Krs::query()->where('status', 'disetujui')->count(),
            'rata_nilai' => round((float) (Nilai::query()->avg('nilai_akhir') ?? 0), 2),
            'backup_ready' => BackupLog::query()->where('status', BackupLog::STATUS_READY)->count(),
            'backup_failed' => BackupLog::query()->where('status', BackupLog::STATUS_FAILED)->count(),
        ];

        $accountHealth = [
            'unlinked_users' => User::query()->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->whereHas('roles', fn ($r) => $r->where('name', 'mahasiswa'))
                        ->whereDoesntHave('mahasiswa');
                })->orWhere(function ($sub) {
                    $sub->whereHas('roles', fn ($r) => $r->where('name', 'dosen'))
                        ->whereDoesntHave('dosen');
                });
            })->count(),
            'verified_ratio' => User::query()->count() > 0
                ? round((User::query()->whereNotNull('email_verified_at')->count() / User::query()->count()) * 100, 2)
                : 0,
        ];

        $trenKrs = Krs::query()
            ->join('tahun_akademiks', 'krs.tahun_akademik_id', '=', 'tahun_akademiks.id')
            ->select(
                'tahun_akademiks.id',
                'tahun_akademiks.nama',
                'tahun_akademiks.semester',
                DB::raw('COUNT(krs.id) as total_krs'),
                DB::raw("SUM(CASE WHEN krs.status = 'disetujui' THEN 1 ELSE 0 END) as total_disetujui")
            )
            ->groupBy('tahun_akademiks.id', 'tahun_akademiks.nama', 'tahun_akademiks.semester')
            ->orderBy('tahun_akademiks.id')
            ->get();

        $statusMahasiswa = Mahasiswa::query()
            ->select('status', DB::raw('COUNT(id) as total'))
            ->groupBy('status')
            ->orderBy('status')
            ->get();

        $mutuNilai = Nilai::query()
            ->select('nilai_huruf', DB::raw('COUNT(id) as total'))
            ->groupBy('nilai_huruf')
            ->orderBy('nilai_huruf')
            ->get();

        $rataNilaiPerProdi = ProgramStudi::query()
            ->select('program_studis.nama_prodi')
            ->selectSub(function ($query) {
                $query->from('nilais')
                    ->join('krs_details', 'nilais.krs_detail_id', '=', 'krs_details.id')
                    ->join('krs', 'krs_details.krs_id', '=', 'krs.id')
                    ->join('mahasiswas', 'krs.mahasiswa_id', '=', 'mahasiswas.id')
                    ->selectRaw('ROUND(AVG(nilais.nilai_akhir), 2)')
                    ->whereColumn('mahasiswas.program_studi_id', 'program_studis.id');
            }, 'rata_nilai')
            ->orderBy('program_studis.nama_prodi')
            ->get();

        $recentBackups = BackupLog::query()
            ->with('creator')
            ->latest('generated_at')
            ->limit(5)
            ->get();

        $executiveNotes = collect([
            $tahunAktif
                ? 'Semester aktif saat ini: ' . $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) . '.'
                : 'Belum ada semester aktif yang ditetapkan di sistem.',
            $summary['krs_pending'] > 0
                ? $summary['krs_pending'] . ' KRS masih menunggu approval.'
                : 'Tidak ada antrean KRS yang tertunda saat ini.',
            $summary['backup_failed'] > 0
                ? $summary['backup_failed'] . ' riwayat backup berstatus gagal dan perlu ditinjau.'
                : 'Tidak ada backup gagal pada log terbaru.',
            $accountHealth['unlinked_users'] > 0
                ? $accountHealth['unlinked_users'] . ' akun belum terhubung ke profil akademik.'
                : 'Seluruh akun akademik utama sudah terhubung ke profilnya.',
        ]);

        return view('superadmin.executive-report.index', compact(
            'tahunAktif',
            'summary',
            'accountHealth',
            'trenKrs',
            'statusMahasiswa',
            'mutuNilai',
            'rataNilaiPerProdi',
            'recentBackups',
            'executiveNotes'
        ));
    }
}
