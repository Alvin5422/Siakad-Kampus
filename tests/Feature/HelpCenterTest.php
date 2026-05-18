<?php

namespace Tests\Feature;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class HelpCenterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_mahasiswa_can_open_help_center_with_role_specific_guidance(): void
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $dosenUser = User::factory()->create(['email' => 'dosen-guide@example.com']);
        $dosenUser->assignRole(Role::findOrCreate('dosen', 'web'));

        $dosen = Dosen::create([
            'user_id' => $dosenUser->id,
            'program_studi_id' => $programStudi->id,
            'nidn' => '1002003004',
            'nama' => 'Dosen Pembimbing',
        ]);

        $baakUser = User::factory()->create(['email' => 'baak-guide@example.com']);
        $baakUser->assignRole(Role::findOrCreate('baak', 'web'));
        StaffProfile::create([
            'user_id' => $baakUser->id,
            'display_name' => 'Kontak BAAK Kampus',
            'jabatan' => 'Staff BAAK',
            'is_primary_contact' => true,
            'is_public_contact' => true,
        ]);

        $mahasiswaUser = User::factory()->create(['email' => 'mahasiswa-guide@example.com']);
        $mahasiswaUser->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        Mahasiswa::create([
            'user_id' => $mahasiswaUser->id,
            'program_studi_id' => $programStudi->id,
            'dosen_wali_id' => $dosen->id,
            'nim' => '20260001',
            'nama' => 'Mahasiswa Bantu',
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);

        $response = $this
            ->actingAs($mahasiswaUser)
            ->get(route('help-center.index'));

        $response->assertOk();
        $response->assertSee('Panduan Mahasiswa');
        $response->assertSee('Mengambil KRS dengan benar');
        $response->assertSee('Dosen Wali');
        $response->assertSee('Kontak BAAK');
    }

    public function test_dosen_dashboard_renders_role_assistant_bar(): void
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'TI',
            'nama_prodi' => 'Teknik Informatika',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $user = User::factory()->create(['email' => 'dosen-bar@example.com']);
        $user->assignRole(Role::findOrCreate('dosen', 'web'));

        Dosen::create([
            'user_id' => $user->id,
            'program_studi_id' => $programStudi->id,
            'nidn' => '2003004005',
            'nama' => 'Dosen Bar',
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('dosen.dashboard'));

        $response->assertOk();
        $response->assertSee('Asisten AI SIAKAD Beta');
        $response->assertSee('Buka Panduan Role Lengkap');
    }
}
