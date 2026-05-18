<?php

namespace Tests\Feature;

use App\Models\AppSetting;
use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\PresensiMahasiswa;
use App\Models\PresensiPertemuan;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\User;
use App\Models\BackupLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class BatchTwoModuleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_superadmin_can_open_role_and_settings_pages(): void
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        Permission::findOrCreate('roles.manage', 'web');
        Permission::findOrCreate('settings.manage', 'web');

        $rolesResponse = $this
            ->actingAs($superadmin)
            ->get(route('superadmin.roles.index'));

        $rolesResponse->assertOk();
        $rolesResponse->assertSee('Role & Permission');

        $settingsResponse = $this
            ->actingAs($superadmin)
            ->get(route('superadmin.settings.index'));

        $settingsResponse->assertOk();
        $settingsResponse->assertSee('Pengaturan Sistem');
        $settingsResponse->assertSee('Kesiapan Reset Password');
        $settingsResponse->assertSee('Fallback Admin');

        $executiveResponse = $this
            ->actingAs($superadmin)
            ->get(route('superadmin.executive-report.index'));

        $executiveResponse->assertOk();
        $executiveResponse->assertSee('Laporan Eksekutif Superadmin');
        $executiveResponse->assertSee('Kesehatan Akun');

        $apiDocsResponse = $this
            ->actingAs($superadmin)
            ->get(route('superadmin.api-docs.index'));

        $apiDocsResponse->assertOk();
        $apiDocsResponse->assertSee('API Docs & Mobile Kit', false);
        $apiDocsResponse->assertSee('Postman Collection');
        $apiDocsResponse->assertSee('Payload Mahasiswa');
        $apiDocsResponse->assertSee('Preset Token Swagger');
        $apiDocsResponse->assertSee('Flutter Helper');
        $apiDocsResponse->assertSee('Android Kotlin Helper');
    }

    public function test_superadmin_dashboard_shows_operational_panels(): void
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'tanggal_mulai' => now()->subWeek()->format('Y-m-d'),
            'tanggal_selesai' => now()->addMonths(5)->format('Y-m-d'),
            'is_active' => true,
        ]);

        BackupLog::create([
            'created_by' => $superadmin->id,
            'label' => 'Backup Uji Dashboard',
            'backup_type' => BackupLog::TYPE_LOGICAL,
            'status' => BackupLog::STATUS_READY,
            'file_path' => 'backups/test-dashboard.json',
            'file_size' => 1024,
            'tables' => ['users'],
            'generated_at' => now(),
        ]);

        $response = $this
            ->actingAs($superadmin)
            ->get(route('superadmin.dashboard'));

        $response->assertOk();
        $response->assertSee('Panel Operasional Superadmin');
        $response->assertSee('Status Operasional Akademik');
        $response->assertSee('Backup Terbaru');
        $response->assertSee('Antrean Approval KRS');
    }

    public function test_baak_can_open_laporan_page(): void
    {
        $baak = User::factory()->create();
        $baak->assignRole(Role::findOrCreate('baak', 'web'));

        $response = $this
            ->actingAs($baak)
            ->get(route('baak.laporan.index'));

        $response->assertOk();
        $response->assertSee('Laporan Akademik');
        $response->assertSee('Tren KRS per Semester');
        $response->assertSee('Distribusi Nilai Huruf');
        $response->assertSee('Status Mahasiswa');
    }

    public function test_baak_dashboard_shows_operational_panels(): void
    {
        $baak = User::factory()->create();
        $baak->assignRole(Role::findOrCreate('baak', 'web'));

        TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'tanggal_mulai' => now()->subWeek()->format('Y-m-d'),
            'tanggal_selesai' => now()->addMonths(5)->format('Y-m-d'),
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($baak)
            ->get(route('baak.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Operasional BAAK');
        $response->assertSee('Status Periode Akademik');
        $response->assertSee('Antrean KRS Terbaru');
        $response->assertSee('Aksi Cepat BAAK');
    }

    public function test_baak_can_export_nilai_report(): void
    {
        $baak = User::factory()->create();
        $baak->assignRole(Role::findOrCreate('baak', 'web'));

        $programStudi = $this->createProgramStudi('MI', 'Manajemen Informatika');
        $tahunAkademik = TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_active' => true,
        ]);

        $mahasiswa = $this->createMahasiswa($programStudi, '515');
        $kelas = $this->createKelasKuliah($programStudi, $tahunAkademik, '515');
        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id,
            'status' => 'disetujui',
        ]);

        $detail = KrsDetail::create([
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelas->id,
            'sks' => 3,
        ]);

        Nilai::create([
            'krs_detail_id' => $detail->id,
            'nilai_tugas' => 88,
            'nilai_uts' => 86,
            'nilai_uas' => 90,
            'nilai_akhir' => 88,
            'nilai_huruf' => 'A',
        ]);

        $pertemuan = PresensiPertemuan::create([
            'kelas_kuliah_id' => $kelas->id,
            'pertemuan' => 1,
            'tanggal' => '2026-07-10',
            'topik' => 'Kontrak Kuliah',
            'catatan' => null,
            'status' => 'dibuka',
        ]);

        PresensiMahasiswa::create([
            'presensi_pertemuan_id' => $pertemuan->id,
            'mahasiswa_id' => $mahasiswa->id,
            'status' => 'hadir',
            'keterangan' => 'Hadir tepat waktu',
            'waktu_presensi' => now(),
        ]);

        $response = $this
            ->actingAs($baak)
            ->get(route('baak.laporan.export', [
                'type' => 'nilai',
                'tahun_akademik_id' => $tahunAkademik->id,
                'program_studi_id' => $programStudi->id,
            ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $response->assertDownload();
        $this->assertStringContainsString('Mahasiswa 515', $response->streamedContent());
        $this->assertStringContainsString('A', $response->streamedContent());
    }

    public function test_mahasiswa_can_save_krs_draft_online(): void
    {
        AppSetting::create([
            'key' => 'allow_student_krs',
            'value' => '1',
            'type' => 'boolean',
            'label' => 'Aktifkan KRS Online Mahasiswa',
            'group' => 'academic',
        ]);

        AppSetting::create([
            'key' => 'default_max_sks',
            'value' => '24',
            'type' => 'integer',
            'label' => 'Batas Default SKS',
            'group' => 'academic',
        ]);

        $programStudi = $this->createProgramStudi('SI', 'Sistem Informasi');
        $tahunAktif = TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $mahasiswa = $this->createMahasiswa($programStudi, '901');
        $kelas = $this->createKelasKuliah($programStudi, $tahunAktif, '901');

        $response = $this
            ->actingAs($mahasiswa->user)
            ->post(route('mahasiswa.krs.save-draft'), [
                'kelas_kuliah_ids' => [$kelas->id],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('mahasiswa.krs.index'));

        $this->assertDatabaseHas('krs', [
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAktif->id,
            'status' => 'draft',
        ]);
    }

    public function test_mahasiswa_cannot_save_krs_outside_open_period(): void
    {
        AppSetting::create([
            'key' => 'allow_student_krs',
            'value' => '1',
            'type' => 'boolean',
            'label' => 'Aktifkan KRS Online Mahasiswa',
            'group' => 'academic',
        ]);

        AppSetting::create([
            'key' => 'default_max_sks',
            'value' => '24',
            'type' => 'integer',
            'label' => 'Batas Default SKS',
            'group' => 'academic',
        ]);

        AppSetting::create([
            'key' => 'krs_start_date',
            'value' => Carbon::tomorrow()->format('Y-m-d'),
            'type' => 'date',
            'label' => 'Tanggal Buka KRS',
            'group' => 'academic',
        ]);

        AppSetting::create([
            'key' => 'krs_end_date',
            'value' => Carbon::tomorrow()->addDays(7)->format('Y-m-d'),
            'type' => 'date',
            'label' => 'Tanggal Tutup KRS',
            'group' => 'academic',
        ]);

        $programStudi = $this->createProgramStudi('TI', 'Teknik Informatika');
        $tahunAktif = TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_active' => true,
        ]);

        $mahasiswa = $this->createMahasiswa($programStudi, '777');
        $kelas = $this->createKelasKuliah($programStudi, $tahunAktif, '777');

        $response = $this
            ->actingAs($mahasiswa->user)
            ->from(route('mahasiswa.krs.index'))
            ->post(route('mahasiswa.krs.save-draft'), [
                'kelas_kuliah_ids' => [$kelas->id],
            ]);

        $response->assertRedirect(route('mahasiswa.krs.index'));
        $response->assertSessionHasErrors('kelas_kuliah_ids');

        $this->assertDatabaseMissing('krs', [
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAktif->id,
        ]);
    }

    public function test_baak_cannot_approve_krs_when_role_is_restricted_to_superadmin(): void
    {
        AppSetting::create([
            'key' => 'krs_approval_role',
            'value' => 'superadmin',
            'type' => 'string',
            'label' => 'Role Approval KRS',
            'group' => 'academic',
        ]);

        $baak = User::factory()->create();
        $baak->assignRole(Role::findOrCreate('baak', 'web'));

        $programStudi = $this->createProgramStudi('SI', 'Sistem Informasi');
        $tahunAktif = TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $mahasiswa = $this->createMahasiswa($programStudi, '333');
        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAktif->id,
            'status' => 'diajukan',
        ]);

        $response = $this
            ->actingAs($baak)
            ->from(route('baak.krs.index'))
            ->patch(route('baak.krs.update-status', $krs), [
                'status' => 'disetujui',
            ]);

        $response->assertRedirect(route('baak.krs.index'));
        $response->assertSessionHasErrors('status');

        $this->assertDatabaseHas('krs', [
            'id' => $krs->id,
            'status' => 'diajukan',
        ]);
    }

    public function test_dosen_cannot_input_nilai_outside_grade_period(): void
    {
        AppSetting::create([
            'key' => 'allow_grade_input',
            'value' => '1',
            'type' => 'boolean',
            'label' => 'Aktifkan Input Nilai',
            'group' => 'academic',
        ]);

        AppSetting::create([
            'key' => 'grade_input_start_date',
            'value' => Carbon::tomorrow()->format('Y-m-d'),
            'type' => 'date',
            'label' => 'Tanggal Buka Input Nilai',
            'group' => 'academic',
        ]);

        AppSetting::create([
            'key' => 'grade_input_end_date',
            'value' => Carbon::tomorrow()->addDays(5)->format('Y-m-d'),
            'type' => 'date',
            'label' => 'Tanggal Tutup Input Nilai',
            'group' => 'academic',
        ]);

        $programStudi = $this->createProgramStudi('TI', 'Teknik Informatika');
        $tahunAktif = TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $kelas = $this->createKelasKuliah($programStudi, $tahunAktif, '444');
        $mahasiswa = $this->createMahasiswa($programStudi, '444');
        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAktif->id,
            'status' => 'disetujui',
        ]);
        $detail = KrsDetail::create([
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelas->id,
            'sks' => 3,
        ]);

        $response = $this
            ->actingAs($kelas->dosen->user)
            ->from(route('dosen.kelas.nilai', $kelas))
            ->post(route('dosen.kelas.nilai.store', $kelas), [
                'nilai' => [
                    $detail->id => [
                        'nilai_tugas' => 80,
                        'nilai_uts' => 82,
                        'nilai_uas' => 84,
                    ],
                ],
            ]);

        $response->assertRedirect(route('dosen.kelas.nilai', $kelas));
        $response->assertSessionHasErrors('nilai');

        $this->assertDatabaseMissing('nilais', [
            'krs_detail_id' => $detail->id,
        ]);
    }

    private function createProgramStudi(string $kode, string $nama): ProgramStudi
    {
        return ProgramStudi::create([
            'kode_prodi' => $kode,
            'nama_prodi' => $nama,
            'jenjang' => 'S1',
            'is_active' => true,
        ]);
    }

    private function createMahasiswa(ProgramStudi $programStudi, string $suffix): Mahasiswa
    {
        $user = User::factory()->create([
            'email' => "mahasiswa{$suffix}@example.com",
        ]);
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        return Mahasiswa::create([
            'user_id' => $user->id,
            'program_studi_id' => $programStudi->id,
            'nim' => '2026' . $suffix,
            'nama' => 'Mahasiswa ' . $suffix,
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);
    }

    private function createDosen(ProgramStudi $programStudi, string $suffix): Dosen
    {
        $user = User::factory()->create([
            'email' => "dosen{$suffix}@example.com",
        ]);
        $user->assignRole(Role::findOrCreate('dosen', 'web'));

        return Dosen::create([
            'user_id' => $user->id,
            'program_studi_id' => $programStudi->id,
            'nidn' => '09123456' . $suffix,
            'nama' => 'Dosen ' . $suffix,
        ]);
    }

    private function createMataKuliah(ProgramStudi $programStudi, string $suffix): MataKuliah
    {
        return MataKuliah::create([
            'program_studi_id' => $programStudi->id,
            'kode_mk' => 'MK' . $suffix,
            'nama_mk' => 'Mata Kuliah ' . $suffix,
            'sks' => 3,
        ]);
    }

    private function createKelasKuliah(ProgramStudi $programStudi, TahunAkademik $tahunAkademik, string $suffix): KelasKuliah
    {
        $dosen = $this->createDosen($programStudi, $suffix);
        $mataKuliah = $this->createMataKuliah($programStudi, $suffix);

        return KelasKuliah::create([
            'tahun_akademik_id' => $tahunAkademik->id,
            'program_studi_id' => $programStudi->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => $dosen->id,
            'nama_kelas' => 'Kelas ' . $suffix,
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'Lab ' . $suffix,
            'kuota' => 30,
            'is_active' => true,
            'mode_pertemuan' => 'offline',
            'platform_online' => null,
            'link_online' => null,
            'catatan_online' => null,
        ]);
    }
}
