<?php

namespace Tests\Feature\Superadmin;

use App\Models\User;
use App\Models\UserAudit;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\SystemNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $superadmin;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->superadmin = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $this->superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));
    }

    public function test_superadmin_can_view_pending_and_suspended_tabs(): void
    {
        $pendingUser = User::factory()->create([
            'name' => 'Pending User',
            'status' => User::STATUS_PENDING,
            'is_active' => false,
        ]);
        $pendingUser->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $suspendedUser = User::factory()->create([
            'name' => 'Suspended User',
            'status' => User::STATUS_SUSPENDED,
            'is_active' => false,
        ]);
        $suspendedUser->assignRole(Role::findOrCreate('dosen', 'web'));

        $pendingResponse = $this
            ->actingAs($this->superadmin)
            ->get(route('superadmin.users.index', ['tab' => 'pending']));

        $pendingResponse->assertOk();
        $pendingResponse->assertSee('User Pending');
        $pendingResponse->assertSee('Pending User');
        $pendingResponse->assertDontSee('Suspended User');

        $suspendedResponse = $this
            ->actingAs($this->superadmin)
            ->get(route('superadmin.users.index', ['tab' => 'suspended']));

        $suspendedResponse->assertOk();
        $suspendedResponse->assertSee('User Suspended');
        $suspendedResponse->assertSee('Suspended User');
        $suspendedResponse->assertDontSee('Pending User');
    }

    public function test_superadmin_can_bulk_suspend_users(): void
    {
        $user = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.users.bulk-action'), [
                'action' => 'suspend',
                'selected_users' => [$user->id],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => User::STATUS_SUSPENDED,
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('user_audits', [
            'target_user_id' => $user->id,
            'action' => 'bulk_suspend',
        ]);
    }

    public function test_superadmin_can_bulk_change_role(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.users.bulk-action'), [
                'action' => 'change_role',
                'selected_role' => 'baak',
                'selected_users' => [$user->id],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertTrue($user->fresh()->hasRole('baak'));
        $this->assertDatabaseHas('user_audits', [
            'target_user_id' => $user->id,
            'action' => 'bulk_change_role',
        ]);
    }

    public function test_bulk_action_skips_last_active_superadmin(): void
    {
        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.users.bulk-action'), [
                'action' => 'deactivate',
                'selected_users' => [$this->superadmin->id],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $this->superadmin->id,
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);

        $this->assertDatabaseMissing('user_audits', [
            'target_user_id' => $this->superadmin->id,
            'action' => 'bulk_deactivate',
        ]);
    }

    public function test_superadmin_can_open_user_audits_page(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        UserAudit::create([
            'admin_user_id' => $this->superadmin->id,
            'target_user_id' => $user->id,
            'action' => 'create',
            'ip_address' => '127.0.0.1',
            'before_data' => null,
            'after_data' => ['name' => $user->name],
        ]);

        $response = $this
            ->actingAs($this->superadmin)
            ->get(route('superadmin.users.audits', ['target_user_id' => $user->id]));

        $response->assertOk();
        $response->assertSee('Activity Log User');
        $response->assertSee($user->name);
        $response->assertSee('Create');
    }

    public function test_superadmin_can_set_user_status_to_pending_from_quick_action(): void
    {
        $user = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $response = $this
            ->actingAs($this->superadmin)
            ->patch(route('superadmin.users.update-status', $user), [
                'status' => User::STATUS_PENDING,
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => User::STATUS_PENDING,
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $user->id,
            'title' => 'Status Akun Diperbarui',
        ]);
    }

    public function test_user_export_returns_xlsx_file(): void
    {
        $user = User::factory()->create([
            'name' => 'Export User',
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $response = $this
            ->actingAs($this->superadmin)
            ->get(route('superadmin.users.export'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->assertHeader('content-disposition');
    }

    public function test_superadmin_cannot_claim_mahasiswa_profile_linked_to_another_user(): void
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $existingOwner = User::factory()->create();
        $existingOwner->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $linkedProfile = Mahasiswa::create([
            'user_id' => $existingOwner->id,
            'program_studi_id' => $programStudi->id,
            'nim' => '2026001',
            'nama' => 'Mahasiswa Lama',
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);

        $targetUser = User::factory()->create();
        $targetUser->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $response = $this
            ->actingAs($this->superadmin)
            ->from(route('superadmin.users.edit', $targetUser))
            ->patch(route('superadmin.users.update', $targetUser), [
                'name' => $targetUser->name,
                'email' => $targetUser->email,
                'role' => 'mahasiswa',
                'status' => User::STATUS_ACTIVE,
                'mahasiswa_id' => $linkedProfile->id,
            ]);

        $response->assertRedirect(route('superadmin.users.edit', $targetUser));
        $response->assertSessionHasErrors('mahasiswa_id');
        $this->assertSame($existingOwner->id, $linkedProfile->fresh()->user_id);
        $this->assertNull($targetUser->fresh()->mahasiswa);
    }

    public function test_store_user_ignores_irrelevant_profile_relation_fields(): void
    {
        $programStudi = ProgramStudi::create([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
        ]);

        $dosen = Dosen::create([
            'program_studi_id' => $programStudi->id,
            'nidn' => '1988000011',
            'nama' => 'Dosen Uji',
        ]);

        $response = $this
            ->actingAs($this->superadmin)
            ->post(route('superadmin.users.store'), [
                'name' => 'Mahasiswa Baru',
                'email' => 'mahasiswa-baru@example.com',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'role' => 'mahasiswa',
                'status' => User::STATUS_INACTIVE,
                'dosen_id' => $dosen->id,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $user = User::where('email', 'mahasiswa-baru@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('mahasiswa'));
        $this->assertNull($user->dosen);
        $this->assertSame($dosen->id, $dosen->fresh()->id);
        $this->assertNull($dosen->fresh()->user_id);

        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $user->id,
            'title' => 'Akun SIAKAD Dibuat',
        ]);
    }
}
