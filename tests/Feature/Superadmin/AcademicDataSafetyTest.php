<?php

namespace Tests\Feature\Superadmin;

use App\Models\Dosen;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PresensiPertemuan;
use App\Models\ProgramStudi;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AcademicDataSafetyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_linked_program_studi_is_deactivated_instead_of_deleted(): void
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $studentUser = User::factory()->create();
        Mahasiswa::create([
            'user_id' => $studentUser->id,
            'program_studi_id' => $programStudi->id,
            'nim' => '20260077',
            'nama' => 'Mahasiswa Uji',
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);

        $response = $this
            ->actingAs($superadmin)
            ->delete(route('superadmin.program-studi.destroy', $programStudi));

        $response->assertRedirect();
        $response->assertSessionHas('warning');

        $this->assertDatabaseHas('program_studis', [
            'id' => $programStudi->id,
            'is_active' => false,
        ]);
    }

    public function test_unlinked_program_studi_can_be_restored_after_soft_delete(): void
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'RS',
            'nama_prodi' => 'Rekayasa Sistem',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $this->actingAs($superadmin)
            ->delete(route('superadmin.program-studi.destroy', $programStudi))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSoftDeleted('program_studis', [
            'id' => $programStudi->id,
        ]);

        $this->actingAs($superadmin)
            ->patch(route('superadmin.program-studi.restore', $programStudi->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('program_studis', [
            'id' => $programStudi->id,
            'deleted_at' => null,
            'is_active' => true,
        ]);
    }

    public function test_linked_mata_kuliah_cannot_be_deleted(): void
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'KA',
            'nama_prodi' => 'Komputerisasi Akuntansi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $tahun = TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_active' => true,
        ]);

        $mataKuliah = MataKuliah::create([
            'program_studi_id' => $programStudi->id,
            'kode_mk' => 'MK001',
            'nama_mk' => 'Algoritma',
            'sks' => 3,
        ]);

        $dosenUser = User::factory()->create();
        $dosenUser->assignRole(Role::findOrCreate('dosen', 'web'));
        $dosen = Dosen::create([
            'user_id' => $dosenUser->id,
            'program_studi_id' => $programStudi->id,
            'nidn' => '0900000011',
            'nama' => 'Dosen Uji',
        ]);

        KelasKuliah::create([
            'tahun_akademik_id' => $tahun->id,
            'program_studi_id' => $programStudi->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => $dosen->id,
            'nama_kelas' => 'A',
            'hari' => 'Senin',
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R-101',
            'kuota' => 30,
            'is_active' => true,
            'mode_pertemuan' => 'offline',
        ]);

        $response = $this
            ->actingAs($superadmin)
            ->delete(route('superadmin.mata-kuliah.destroy', $mataKuliah));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('mata_kuliahs', ['id' => $mataKuliah->id]);
    }

    public function test_unlinked_mata_kuliah_can_be_restored_after_soft_delete(): void
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'DKV',
            'nama_prodi' => 'Desain Komunikasi Visual',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $mataKuliah = MataKuliah::create([
            'program_studi_id' => $programStudi->id,
            'kode_mk' => 'DKV101',
            'nama_mk' => 'Dasar Visual',
            'sks' => 2,
        ]);

        $this->actingAs($superadmin)
            ->delete(route('superadmin.mata-kuliah.destroy', $mataKuliah))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSoftDeleted('mata_kuliahs', [
            'id' => $mataKuliah->id,
        ]);

        $this->actingAs($superadmin)
            ->patch(route('superadmin.mata-kuliah.restore', $mataKuliah->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('mata_kuliahs', [
            'id' => $mataKuliah->id,
            'deleted_at' => null,
        ]);
    }

    public function test_linked_kelas_kuliah_is_deactivated_instead_of_deleted(): void
    {
        $superadmin = User::factory()->create();
        $superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'TI',
            'nama_prodi' => 'Teknik Informatika',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $tahun = TahunAkademik::create([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_active' => true,
        ]);

        $mataKuliah = MataKuliah::create([
            'program_studi_id' => $programStudi->id,
            'kode_mk' => 'MK777',
            'nama_mk' => 'Basis Data',
            'sks' => 3,
        ]);

        $dosenUser = User::factory()->create();
        $dosenUser->assignRole(Role::findOrCreate('dosen', 'web'));
        $dosen = Dosen::create([
            'user_id' => $dosenUser->id,
            'program_studi_id' => $programStudi->id,
            'nidn' => '0900000077',
            'nama' => 'Dosen Basis Data',
        ]);

        $kelas = KelasKuliah::create([
            'tahun_akademik_id' => $tahun->id,
            'program_studi_id' => $programStudi->id,
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => $dosen->id,
            'nama_kelas' => 'BD-A',
            'hari' => 'Selasa',
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
            'ruangan' => 'Lab 1',
            'kuota' => 30,
            'is_active' => true,
            'mode_pertemuan' => 'offline',
        ]);

        PresensiPertemuan::create([
            'kelas_kuliah_id' => $kelas->id,
            'pertemuan' => 1,
            'tanggal' => '2026-07-10',
            'topik' => 'Pengantar Basis Data',
            'catatan' => null,
            'status' => 'dibuka',
        ]);

        $response = $this
            ->actingAs($superadmin)
            ->delete(route('superadmin.kelas-kuliah.destroy', $kelas));

        $response->assertRedirect();
        $response->assertSessionHas('warning');
        $this->assertDatabaseHas('kelas_kuliahs', [
            'id' => $kelas->id,
            'is_active' => false,
        ]);
    }
}
