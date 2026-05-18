<?php

namespace Tests\Feature\Superadmin;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AcademicProfileProvisioningTest extends TestCase
{
    use RefreshDatabase;

    protected User $superadmin;
    protected ProgramStudi $programStudi;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->superadmin = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $this->superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        $this->programStudi = ProgramStudi::create([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);
    }

    public function test_superadmin_can_create_mahasiswa_profile_without_login_account(): void
    {
        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.mahasiswa.store'), [
                'program_studi_id' => $this->programStudi->id,
                'nim' => '20269901',
                'nama' => 'Mahasiswa Tanpa Akun',
                'angkatan' => '2026',
                'status' => 'aktif',
                'jenis_mahasiswa' => 'reguler',
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('mahasiswas', [
            'nim' => '20269901',
            'user_id' => null,
        ]);
    }

    public function test_superadmin_can_generate_login_for_existing_mahasiswa_profile(): void
    {
        $mahasiswa = Mahasiswa::create([
            'program_studi_id' => $this->programStudi->id,
            'nim' => '20269902',
            'nama' => 'Mahasiswa Generate',
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);

        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.mahasiswa.generate-account', $mahasiswa));

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $mahasiswa->refresh();

        $this->assertNotNull($mahasiswa->user_id);
        $this->assertTrue($mahasiswa->user->hasRole('mahasiswa'));
    }

    public function test_superadmin_can_import_mahasiswa_profiles_from_csv(): void
    {
        Storage::fake('local');

        $csv = implode("\n", [
            'nim,nama,program_studi_kode,angkatan,status,jenis_mahasiswa',
            '20269903,Mahasiswa Import,SI,2026,aktif,reguler',
        ]);

        $file = UploadedFile::fake()->createWithContent('mahasiswa.csv', $csv);

        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.mahasiswa.import'), [
                'file' => $file,
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('mahasiswas', [
            'nim' => '20269903',
            'nama' => 'Mahasiswa Import',
        ]);
    }

    public function test_superadmin_can_create_dosen_profile_with_internal_code_without_nidn(): void
    {
        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.dosen.store'), [
                'program_studi_id' => $this->programStudi->id,
                'kode_dosen' => 'DSN-UJI-01',
                'nama' => 'Dosen Tanpa NIDN',
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('dosens', [
            'kode_dosen' => 'DSN-UJI-01',
            'nidn' => null,
            'user_id' => null,
        ]);
    }
}
