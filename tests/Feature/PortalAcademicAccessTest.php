<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Nilai;
use App\Models\ProgramStudi;
use App\Models\StaffProfile;
use App\Models\TugasKuliah;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PortalAcademicAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_mahasiswa_can_open_khs_and_transkrip_pages(): void
    {
        $programStudi = $this->createProgramStudi('SI', 'Sistem Informasi');
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi, '101');
        $kelas = $this->createKelasKuliah($programStudi, $tahunAkademik, '101');

        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id,
            'status' => 'disetujui',
        ]);

        $detail = KrsDetail::create([
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelas->id,
            'sks' => $kelas->mataKuliah->sks,
        ]);

        Nilai::create([
            'krs_detail_id' => $detail->id,
            'nilai_tugas' => 80,
            'nilai_uts' => 82,
            'nilai_uas' => 84,
            'nilai_akhir' => 83,
            'nilai_huruf' => 'B',
        ]);

        $khsResponse = $this
            ->actingAs($mahasiswa->user)
            ->get(route('mahasiswa.khs.index'));

        $khsResponse->assertOk();
        $khsResponse->assertSee('Kartu Hasil Studi');
        $khsResponse->assertSee($mahasiswa->nim);

        $transkripResponse = $this
            ->actingAs($mahasiswa->user)
            ->get(route('mahasiswa.transkrip.index'));

        $transkripResponse->assertOk();
        $transkripResponse->assertSee('Transkrip Nilai');
        $transkripResponse->assertSee($mahasiswa->nim);
    }

    public function test_dosen_dashboard_shows_operational_panels(): void
    {
        $programStudi = $this->createProgramStudi('DKV', 'Desain Komunikasi Visual');
        $tahunAkademik = $this->createTahunAkademik();
        $kelas = $this->createKelasKuliah($programStudi, $tahunAkademik, '303');

        TugasKuliah::create([
            'kelas_kuliah_id' => $kelas->id,
            'dosen_id' => $kelas->dosen_id,
            'judul' => 'Tugas Dashboard',
            'deskripsi' => 'Uji dashboard dosen',
            'deadline' => now()->addDays(3),
        ]);

        $response = $this
            ->actingAs($kelas->dosen->user)
            ->get(route('dosen.dashboard'));

        $response->assertOk();
        $response->assertSee('Status Operasional Dosen');
        $response->assertSee('Deadline Tugas Terdekat');
        $response->assertSee('Aksi Cepat');
    }

    public function test_mahasiswa_dashboard_shows_operational_panels(): void
    {
        $programStudi = $this->createProgramStudi('SIA', 'Sistem Informasi Akuntansi');
        $tahunAkademik = $this->createTahunAkademik();
        $mahasiswa = $this->createMahasiswa($programStudi, '304');
        $kelas = $this->createKelasKuliah($programStudi, $tahunAkademik, '304');

        $krs = Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id,
            'status' => 'disetujui',
        ]);

        KrsDetail::create([
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelas->id,
            'sks' => 3,
        ]);

        TugasKuliah::create([
            'kelas_kuliah_id' => $kelas->id,
            'dosen_id' => $kelas->dosen_id,
            'judul' => 'Tugas Mahasiswa',
            'deskripsi' => 'Uji dashboard mahasiswa',
            'deadline' => now()->addDays(2),
        ]);

        $response = $this
            ->actingAs($mahasiswa->user)
            ->get(route('mahasiswa.dashboard'));

        $response->assertOk();
        $response->assertSee('Status Akademik Semester Ini');
        $response->assertSee('Tugas Terdekat');
        $response->assertSee('Akses Cepat');
    }

    public function test_baak_can_open_kelas_kuliah_page(): void
    {
        $baak = User::factory()->create();
        $baak->assignRole(Role::findOrCreate('baak', 'web'));

        $programStudi = $this->createProgramStudi('KA', 'Komputerisasi Akuntansi');
        $tahunAkademik = $this->createTahunAkademik();
        $this->createKelasKuliah($programStudi, $tahunAkademik, '202');

        $response = $this
            ->actingAs($baak)
            ->get(route('baak.kelas-kuliah.index'));

        $response->assertOk();
        $response->assertSee('Kelas Kuliah');
        $response->assertSee('Kelas 202');
    }

    public function test_mahasiswa_can_open_directory_profiles(): void
    {
        $programStudi = $this->createProgramStudi('SI', 'Sistem Informasi');
        $mahasiswa = $this->createMahasiswa($programStudi, '201');
        $dosen = $this->createDosen($programStudi, '201');

        $baakUser = User::factory()->create(['email' => 'baak@example.com']);
        $baakUser->assignRole(Role::findOrCreate('baak', 'web'));
        $staffProfile = StaffProfile::create([
            'user_id' => $baakUser->id,
            'display_name' => 'Kontak BAAK',
            'jabatan' => 'Staff BAAK',
            'is_primary_contact' => true,
            'is_public_contact' => true,
        ]);

        $this->actingAs($mahasiswa->user)
            ->get(route('directory.mahasiswa.show', $mahasiswa))
            ->assertOk()
            ->assertSee($mahasiswa->nim);

        $this->actingAs($mahasiswa->user)
            ->get(route('directory.dosen.show', $dosen))
            ->assertOk()
            ->assertSee($dosen->nama);

        $this->actingAs($mahasiswa->user)
            ->get(route('directory.staff.show', $staffProfile))
            ->assertOk()
            ->assertSee('Kontak BAAK');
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

    private function createTahunAkademik(): TahunAkademik
    {
        return TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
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

    private function createKelasKuliah(
        ProgramStudi $programStudi,
        TahunAkademik $tahunAkademik,
        string $suffix
    ): KelasKuliah {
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
