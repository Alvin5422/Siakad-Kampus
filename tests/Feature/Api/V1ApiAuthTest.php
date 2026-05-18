<?php

namespace Tests\Feature\Api;

use App\Models\BackupLog;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class V1ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function test_api_user_can_login_and_fetch_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'api-user@example.com',
            'password' => 'Password123!',
            'is_active' => true,
            'status' => User::STATUS_ACTIVE,
        ]);
        $user->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $loginResponse = $this->postJson(route('api.v1.auth.login'), [
            'email' => 'api-user@example.com',
            'password' => 'Password123!',
            'device_name' => 'Postman',
        ]);

        $loginResponse->assertOk();
        $token = $loginResponse->json('data.token');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson(route('api.v1.auth.me'))
            ->assertOk()
            ->assertJsonPath('data.user.email', 'api-user@example.com');
    }

    public function test_api_requires_token_for_protected_reference_endpoint(): void
    {
        $this->getJson(route('api.v1.reference.program-studi'))
            ->assertUnauthorized()
            ->assertJsonPath('error.code', 'API_TOKEN_MISSING')
            ->assertJsonPath('error.status', 401);
    }

    public function test_api_role_protection_blocks_wrong_role(): void
    {
        $user = User::factory()->create([
            'email' => 'api-dosen@example.com',
            'password' => 'Password123!',
            'is_active' => true,
            'status' => User::STATUS_ACTIVE,
        ]);
        $user->assignRole(Role::findOrCreate('dosen', 'web'));

        $loginResponse = $this->postJson(route('api.v1.auth.login'), [
            'email' => 'api-dosen@example.com',
            'password' => 'Password123!',
        ]);

        $token = $loginResponse->json('data.token');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson(route('api.v1.mahasiswa.dashboard'))
            ->assertForbidden()
            ->assertJsonPath('error.code', 'API_ROLE_FORBIDDEN')
            ->assertJsonPath('error.status', 403);
    }

    public function test_superadmin_can_access_user_and_backup_api(): void
    {
        Storage::fake('local');

        $superadmin = User::factory()->create([
            'email' => 'api-superadmin@example.com',
            'password' => 'Password123!',
            'is_active' => true,
            'status' => User::STATUS_ACTIVE,
        ]);
        $superadmin->assignRole(Role::findOrCreate('superadmin', 'web'));

        $loginResponse = $this->postJson(route('api.v1.auth.login'), [
            'email' => 'api-superadmin@example.com',
            'password' => 'Password123!',
        ]);

        $token = $loginResponse->json('data.token');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson(route('api.v1.superadmin.users.index'))
            ->assertOk()
            ->assertJsonPath('data.items.0.email', 'api-superadmin@example.com');

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson(route('api.v1.superadmin.backups.logical'))
            ->assertCreated();

        $this->assertDatabaseCount('backup_logs', 1);
    }

    public function test_api_returns_standard_validation_error_shape(): void
    {
        $this->postJson(route('api.v1.auth.login'), [])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validasi request gagal.')
            ->assertJsonPath('error.code', 'API_VALIDATION_ERROR')
            ->assertJsonPath('error.status', 422);
    }

    public function test_api_returns_standard_not_found_error_shape(): void
    {
        $this->getJson('/api/v1/endpoint-tidak-ada')
            ->assertNotFound()
            ->assertJsonPath('success', false)
            ->assertJsonPath('error.code', 'API_ENDPOINT_NOT_FOUND')
            ->assertJsonPath('error.status', 404);
    }
}
