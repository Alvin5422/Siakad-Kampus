<?php

namespace Tests\Feature\Api;

use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\PresensiPertemuan;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\TugasKuliah;
use App\Models\User;
use App\Support\ApiTokenService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class V1AcademicModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_mahasiswa_can_access_khs_and_transkrip_api(): void
    {
        [$user, $mahasiswa, $kelas] = $this->createAcademicFixture('mahasiswa');

        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $kelas->tahun_akademik_id,
            'status' => 'disetujui',
        ]);

        $detail = KrsDetail::create([
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelas->id,
            'sks' => 3,
        ]);

        Nilai::create([
            'krs_detail_id' => $detail->id,
            'nilai_tugas' => 80,
            'nilai_uts' => 82,
            'nilai_uas' => 90,
            'nilai_akhir' => 84.6,
            'nilai_huruf' => 'A-',
        ]);

        [$token] = app(ApiTokenService::class)->issue($user, 'API Test');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson(route('api.v1.mahasiswa.khs'))
            ->assertOk()
            ->assertJsonPath('data.items.0.kode_mk', 'MK001');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson(route('api.v1.mahasiswa.transkrip'))
            ->assertOk()
            ->assertJsonPath('data.summary.total_sks_lulus', 3);
    }

    public function test_dosen_can_store_grade_via_api(): void
    {
        [$mahasiswaUser, $mahasiswa, $kelas, $dosenUser] = $this->createAcademicFixture('dosen');

        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $kelas->tahun_akademik_id,
            'status' => 'disetujui',
        ]);

        $detail = KrsDetail::create([
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelas->id,
            'sks' => 3,
        ]);

        [$token] = app(ApiTokenService::class)->issue($dosenUser, 'API Dosen');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson(route('api.v1.dosen.grades.store'), [
                'nilai' => [[
                    'krs_detail_id' => $detail->id,
                    'nilai_tugas' => 85,
                    'nilai_uts' => 80,
                    'nilai_uas' => 90,
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('data.updated', 1);

        $this->assertDatabaseHas('nilais', [
            'krs_detail_id' => $detail->id,
            'nilai_huruf' => 'A',
        ]);
    }

    public function test_baak_can_approve_krs_via_api(): void
    {
        [$mahasiswaUser, $mahasiswa, $kelas] = $this->createAcademicFixture('baak');

        $baakUser = User::factory()->create([
            'email' => 'baak-api@example.com',
            'password' => 'Password123!',
            'is_active' => true,
            'status' => User::STATUS_ACTIVE,
        ]);
        $baakUser->assignRole(Role::findOrCreate('baak', 'web'));

        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $kelas->tahun_akademik_id,
            'status' => 'diajukan',
        ]);

        [$token] = app(ApiTokenService::class)->issue($baakUser, 'API BAAK');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->patchJson(route('api.v1.baak.krs-approve', $krs), [
                'status' => 'disetujui',
                'approval_note' => 'Disetujui dari API',
            ])
            ->assertOk()
            ->assertJsonPath('data.item.status', 'disetujui');
    }

    public function test_mahasiswa_can_submit_attendance_via_api(): void
    {
        [$mahasiswaUser, $mahasiswa, $kelas] = $this->createAcademicFixture('mahasiswa');

        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $kelas->tahun_akademik_id,
            'status' => 'disetujui',
        ]);

        KrsDetail::create([
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelas->id,
            'sks' => 3,
        ]);

        $pertemuan = PresensiPertemuan::create([
            'kelas_kuliah_id' => $kelas->id,
            'pertemuan' => 1,
            'tanggal' => '2026-07-10',
            'topik' => 'Kontrak Kuliah',
            'status' => 'dibuka',
        ]);

        [$token] = app(ApiTokenService::class)->issue($mahasiswaUser, 'API Mahasiswa');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson(route('api.v1.mahasiswa.attendance.submit'), [
                'kelas_kuliah_id' => $kelas->id,
                'presensi_pertemuan_id' => $pertemuan->id,
            ])
            ->assertOk()
            ->assertJsonPath('data.item.status', 'hadir');
    }

    public function test_mahasiswa_can_submit_task_via_api(): void
    {
        Storage::fake('public');

        [$mahasiswaUser, $mahasiswa, $kelas, $dosenUser] = $this->createAcademicFixture('mahasiswa');

        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $kelas->tahun_akademik_id,
            'status' => 'disetujui',
        ]);

        KrsDetail::create([
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelas->id,
            'sks' => 3,
        ]);

        $tugas = TugasKuliah::create([
            'kelas_kuliah_id' => $kelas->id,
            'dosen_id' => $kelas->dosen_id,
            'judul' => 'Tugas API',
            'deskripsi' => 'Upload dari API',
            'deadline' => now()->addDay(),
            'is_published' => true,
        ]);

        [$token] = app(ApiTokenService::class)->issue($mahasiswaUser, 'API Mahasiswa');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post(route('api.v1.mahasiswa.tasks.submit'), [
                'kelas_kuliah_id' => $kelas->id,
                'tugas_kuliah_id' => $tugas->id,
                'catatan' => 'Pengumpulan lewat API',
                'file' => UploadedFile::fake()->create('jawaban.pdf', 200, 'application/pdf'),
            ])
            ->assertOk();
    }

    public function test_dosen_can_see_task_submissions_via_api(): void
    {
        [$mahasiswaUser, $mahasiswa, $kelas, $dosenUser] = $this->createAcademicFixture('dosen');

        $tugas = TugasKuliah::create([
            'kelas_kuliah_id' => $kelas->id,
            'dosen_id' => $kelas->dosen_id,
            'judul' => 'Tugas API Dosen',
            'deskripsi' => 'Cek pengumpulan',
            'deadline' => now()->addDay(),
            'is_published' => true,
        ]);

        \App\Models\PengumpulanTugas::create([
            'tugas_kuliah_id' => $tugas->id,
            'mahasiswa_id' => $mahasiswa->id,
            'catatan' => 'Sudah dikumpulkan',
            'submitted_at' => now(),
        ]);

        [$token] = app(ApiTokenService::class)->issue($dosenUser, 'API Dosen');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson(route('api.v1.dosen.tasks.submissions', $tugas))
            ->assertOk()
            ->assertJsonPath('data.items.0.nim', '20260001');
    }

    public function test_dosen_can_grade_task_submission_via_api(): void
    {
        [$mahasiswaUser, $mahasiswa, $kelas, $dosenUser] = $this->createAcademicFixture('dosen');

        $tugas = TugasKuliah::create([
            'kelas_kuliah_id' => $kelas->id,
            'dosen_id' => $kelas->dosen_id,
            'judul' => 'Tugas Dinilai API',
            'deskripsi' => 'Nilai pengumpulan',
            'deadline' => now()->addDay(),
            'is_published' => true,
        ]);

        $pengumpulan = \App\Models\PengumpulanTugas::create([
            'tugas_kuliah_id' => $tugas->id,
            'mahasiswa_id' => $mahasiswa->id,
            'catatan' => 'Jawaban siap dinilai',
            'submitted_at' => now(),
        ]);

        [$token] = app(ApiTokenService::class)->issue($dosenUser, 'API Dosen');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson(route('api.v1.dosen.tasks.submissions.grade', [$tugas, $pengumpulan]), [
                'nilai' => 88,
                'feedback' => 'Bagus',
            ])
            ->assertOk()
            ->assertJsonPath('data.item.nilai', '88.00');
    }

    public function test_baak_can_batch_approve_krs_via_api(): void
    {
        [$mahasiswaUser, $mahasiswa, $kelas] = $this->createAcademicFixture('baak');

        $baakUser = User::factory()->create([
            'email' => 'baak-batch-api@example.com',
            'password' => 'Password123!',
            'is_active' => true,
            'status' => User::STATUS_ACTIVE,
        ]);
        $baakUser->assignRole(Role::findOrCreate('baak', 'web'));

        $krsOne = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $kelas->tahun_akademik_id,
            'status' => 'diajukan',
        ]);

        $mahasiswaDuaUser = User::factory()->create([
            'email' => 'mahasiswa-api-2@example.com',
            'password' => 'Password123!',
            'is_active' => true,
            'status' => User::STATUS_ACTIVE,
        ]);
        $mahasiswaDuaUser->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $mahasiswaDua = Mahasiswa::create([
            'user_id' => $mahasiswaDuaUser->id,
            'program_studi_id' => $mahasiswa->program_studi_id,
            'nim' => '20260002',
            'nama' => 'Mahasiswa API Dua',
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);

        $krsTwo = Krs::create([
            'mahasiswa_id' => $mahasiswaDua->id,
            'tahun_akademik_id' => $kelas->tahun_akademik_id,
            'status' => 'diajukan',
        ]);

        [$token] = app(ApiTokenService::class)->issue($baakUser, 'API BAAK Batch');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson(route('api.v1.baak.krs-approve-batch'), [
                'krs_ids' => [$krsOne->id, $krsTwo->id],
                'status' => 'disetujui',
                'approval_note' => 'Batch API',
            ])
            ->assertOk()
            ->assertJsonCount(2, 'data.processed');
    }

    private function createAcademicFixture(string $role): array
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $tahun = TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
        ]);

        $dosenUser = User::factory()->create([
            'email' => 'dosen-api@example.com',
            'password' => 'Password123!',
            'is_active' => true,
            'status' => User::STATUS_ACTIVE,
        ]);
        $dosenUser->assignRole(Role::findOrCreate('dosen', 'web'));

        $dosen = \App\Models\Dosen::create([
            'user_id' => $dosenUser->id,
            'program_studi_id' => $programStudi->id,
            'nidn' => '1234567890',
            'nama' => 'Dosen API',
        ]);

        $mataKuliah = MataKuliah::create([
            'program_studi_id' => $programStudi->id,
            'kode_mk' => 'MK001',
            'nama_mk' => 'Pemrograman API',
            'sks' => 3,
        ]);

        $kelas = KelasKuliah::create([
            'tahun_akademik_id' => $tahun->id,
            'program_studi_id' => $programStudi->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => $dosen->id,
            'nama_kelas' => 'API-A',
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'Lab API',
            'kuota' => 30,
            'is_active' => true,
            'mode_pertemuan' => 'offline',
        ]);

        $mahasiswaUser = User::factory()->create([
            'email' => 'mahasiswa-api@example.com',
            'password' => 'Password123!',
            'is_active' => true,
            'status' => User::STATUS_ACTIVE,
        ]);
        $mahasiswaUser->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $mahasiswa = Mahasiswa::create([
            'user_id' => $mahasiswaUser->id,
            'program_studi_id' => $programStudi->id,
            'nim' => '20260001',
            'nama' => 'Mahasiswa API',
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);

        return match ($role) {
            'mahasiswa' => [$mahasiswaUser, $mahasiswa, $kelas, $dosenUser],
            'dosen' => [$mahasiswaUser, $mahasiswa, $kelas, $dosenUser],
            default => [$mahasiswaUser, $mahasiswa, $kelas, $dosenUser],
        };
    }
}
