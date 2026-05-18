<?php

namespace Tests\Feature\Superadmin;

use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class KrsManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $superadmin;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->superadmin = User::factory()->create();
        $this->superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));
    }

    public function test_superadmin_can_create_krs_with_valid_classes(): void
    {
        $programStudi = $this->createProgramStudi('SI', 'Sistem Informasi');
        $mahasiswa = $this->createMahasiswa($programStudi, '001');
        $tahunAkademik = $this->createTahunAkademik();
        $kelasA = $this->createKelasKuliah($programStudi, $tahunAkademik, 'A');
        $kelasB = $this->createKelasKuliah($programStudi, $tahunAkademik, 'B');

        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.krs.store'), [
                'mahasiswa_id' => $mahasiswa->id,
                'tahun_akademik_id' => $tahunAkademik->id,
                'kelas_kuliah_ids' => [$kelasA->id, $kelasB->id],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('krs', [
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id,
            'status' => 'draft',
        ]);

        $krs = Krs::firstOrFail();

        $this->assertDatabaseCount('krs_details', 2);
        $this->assertDatabaseHas('krs_details', [
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelasA->id,
        ]);
        $this->assertDatabaseHas('krs_details', [
            'krs_id' => $krs->id,
            'kelas_kuliah_id' => $kelasB->id,
        ]);
    }

    public function test_superadmin_cannot_create_duplicate_krs_for_same_term(): void
    {
        $programStudi = $this->createProgramStudi('SI', 'Sistem Informasi');
        $mahasiswa = $this->createMahasiswa($programStudi, '002');
        $tahunAkademik = $this->createTahunAkademik();
        $kelas = $this->createKelasKuliah($programStudi, $tahunAkademik, 'A');

        Krs::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id,
            'status' => 'draft',
        ]);

        $response = $this
            ->actingAs($this->superadmin)
            ->from(route('superadmin.krs.index'))
            ->post(route('superadmin.krs.store'), [
                'mahasiswa_id' => $mahasiswa->id,
                'tahun_akademik_id' => $tahunAkademik->id,
                'kelas_kuliah_ids' => [$kelas->id],
            ]);

        $response->assertRedirect(route('superadmin.krs.index'));
        $response->assertSessionHasErrors('mahasiswa_id');
        $this->assertDatabaseCount('krs', 1);
    }

    public function test_superadmin_cannot_submit_duplicate_class_ids_in_one_krs(): void
    {
        $programStudi = $this->createProgramStudi('SI', 'Sistem Informasi');
        $mahasiswa = $this->createMahasiswa($programStudi, '003');
        $tahunAkademik = $this->createTahunAkademik();
        $kelas = $this->createKelasKuliah($programStudi, $tahunAkademik, 'A');

        $response = $this
            ->actingAs($this->superadmin)
            ->from(route('superadmin.krs.index'))
            ->post(route('superadmin.krs.store'), [
                'mahasiswa_id' => $mahasiswa->id,
                'tahun_akademik_id' => $tahunAkademik->id,
                'kelas_kuliah_ids' => [$kelas->id, $kelas->id],
            ]);

        $response->assertRedirect(route('superadmin.krs.index'));
        $response->assertSessionHasErrors('kelas_kuliah_ids');
        $this->assertDatabaseCount('krs', 0);
    }

    public function test_superadmin_cannot_create_krs_with_class_from_other_program_studi(): void
    {
        $programStudi = $this->createProgramStudi('SI', 'Sistem Informasi');
        $otherProgramStudi = $this->createProgramStudi('KA', 'Komputerisasi Akuntansi');
        $mahasiswa = $this->createMahasiswa($programStudi, '004');
        $tahunAkademik = $this->createTahunAkademik();
        $kelas = $this->createKelasKuliah($otherProgramStudi, $tahunAkademik, 'A');

        $response = $this
            ->actingAs($this->superadmin)
            ->from(route('superadmin.krs.index'))
            ->post(route('superadmin.krs.store'), [
                'mahasiswa_id' => $mahasiswa->id,
                'tahun_akademik_id' => $tahunAkademik->id,
                'kelas_kuliah_ids' => [$kelas->id],
            ]);

        $response->assertRedirect(route('superadmin.krs.index'));
        $response->assertSessionHasErrors('kelas_kuliah_ids');
        $this->assertDatabaseCount('krs', 0);
    }

    public function test_superadmin_cannot_create_krs_when_class_is_full(): void
    {
        $programStudi = $this->createProgramStudi('SI', 'Sistem Informasi');
        $tahunAkademik = $this->createTahunAkademik();
        $kelas = $this->createKelasKuliah($programStudi, $tahunAkademik, 'A', [
            'kuota' => 1,
        ]);

        $existingMahasiswa = $this->createMahasiswa($programStudi, '005');
        $existingKrs = Krs::create([
            'mahasiswa_id' => $existingMahasiswa->id,
            'tahun_akademik_id' => $tahunAkademik->id,
            'status' => 'disetujui',
        ]);

        KrsDetail::create([
            'krs_id' => $existingKrs->id,
            'kelas_kuliah_id' => $kelas->id,
            'sks' => $kelas->mataKuliah->sks,
        ]);

        $newMahasiswa = $this->createMahasiswa($programStudi, '006');

        $response = $this
            ->actingAs($this->superadmin)
            ->from(route('superadmin.krs.index'))
            ->post(route('superadmin.krs.store'), [
                'mahasiswa_id' => $newMahasiswa->id,
                'tahun_akademik_id' => $tahunAkademik->id,
                'kelas_kuliah_ids' => [$kelas->id],
            ]);

        $response->assertRedirect(route('superadmin.krs.index'));
        $response->assertSessionHasErrors('kelas_kuliah_ids');
        $this->assertDatabaseCount('krs', 1);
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
        string $suffix,
        array $overrides = []
    ): KelasKuliah {
        $dosen = $this->createDosen($programStudi, $suffix);
        $mataKuliah = $this->createMataKuliah($programStudi, $suffix);

        return KelasKuliah::create(array_merge([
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
        ], $overrides));
    }
}
