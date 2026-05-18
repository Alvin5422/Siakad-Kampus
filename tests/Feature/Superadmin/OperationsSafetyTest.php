<?php

namespace Tests\Feature\Superadmin;

use App\Models\BackupLog;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use App\Support\DatabaseSnapshotService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class OperationsSafetyTest extends TestCase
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

    public function test_archived_mahasiswa_can_be_restored(): void
    {
        $studentUser = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $studentUser->assignRole(Role::findOrCreate('mahasiswa', 'web'));

        $mahasiswa = Mahasiswa::create([
            'user_id' => $studentUser->id,
            'program_studi_id' => $this->programStudi->id,
            'nim' => '20269990',
            'nama' => 'Mahasiswa Restore',
            'angkatan' => '2026',
            'status' => 'aktif',
            'jenis_mahasiswa' => 'reguler',
        ]);

        $this->actingAs($this->superadmin)
            ->delete(route('superadmin.mahasiswa.destroy', $mahasiswa))
            ->assertSessionHas('success');

        $studentUser->refresh();
        $this->assertSame(User::STATUS_SUSPENDED, $studentUser->status);

        $this->actingAs($this->superadmin)
            ->patch(route('superadmin.mahasiswa.restore', $mahasiswa))
            ->assertSessionHas('success');

        $studentUser->refresh();
        $this->assertTrue($studentUser->is_active);
        $this->assertSame(User::STATUS_ACTIVE, $studentUser->status);
    }

    public function test_archived_dosen_can_be_restored(): void
    {
        $lecturerUser = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $lecturerUser->assignRole(Role::findOrCreate('dosen', 'web'));

        $dosen = Dosen::create([
            'user_id' => $lecturerUser->id,
            'program_studi_id' => $this->programStudi->id,
            'nidn' => '0911111111',
            'nama' => 'Dosen Restore',
        ]);

        $this->actingAs($this->superadmin)
            ->delete(route('superadmin.dosen.destroy', $dosen))
            ->assertSessionHas('success');

        $lecturerUser->refresh();
        $this->assertSame(User::STATUS_SUSPENDED, $lecturerUser->status);

        $this->actingAs($this->superadmin)
            ->patch(route('superadmin.dosen.restore', $dosen))
            ->assertSessionHas('success');

        $lecturerUser->refresh();
        $this->assertTrue($lecturerUser->is_active);
        $this->assertSame(User::STATUS_ACTIVE, $lecturerUser->status);
    }

    public function test_superadmin_can_create_backup_logical_snapshot(): void
    {
        Storage::fake('local');

        $response = $this->actingAs($this->superadmin)
            ->post(route('superadmin.backups.store'));

        $response->assertSessionHas('success');

        $backup = BackupLog::query()->latest('id')->first();

        $this->assertNotNull($backup);
        Storage::disk('local')->assertExists($backup->file_path);
    }

    public function test_superadmin_can_create_full_database_backup(): void
    {
        Storage::fake('local');

        $snapshotService = Mockery::mock(DatabaseSnapshotService::class);
        $snapshotService->shouldReceive('supportsFullBackup')->once()->andReturnTrue();
        $snapshotService->shouldReceive('createFullBackup')
            ->once()
            ->andReturnUsing(function (string $path) {
                Storage::disk('local')->put($path, '-- sql dump');

                return strlen('-- sql dump');
            });

        $this->app->instance(DatabaseSnapshotService::class, $snapshotService);

        $response = $this->actingAs($this->superadmin)
            ->post(route('superadmin.backups.store-full'));

        $response->assertSessionHas('success');

        $backup = BackupLog::query()->latest('id')->first();

        $this->assertNotNull($backup);
        $this->assertSame(BackupLog::TYPE_FULL, $backup->backup_type);
        Storage::disk('local')->assertExists($backup->file_path);
    }

    public function test_superadmin_can_restore_full_database_backup(): void
    {
        Storage::fake('local');

        $backup = BackupLog::create([
            'created_by' => $this->superadmin->id,
            'label' => 'Backup SQL UAT',
            'backup_type' => BackupLog::TYPE_FULL,
            'status' => BackupLog::STATUS_READY,
            'file_path' => 'backups/full/test-restore.sql',
            'file_size' => 24,
            'tables' => [],
            'generated_at' => now(),
        ]);

        Storage::disk('local')->put($backup->file_path, '-- sql dump restore');

        $snapshotService = Mockery::mock(DatabaseSnapshotService::class);
        $snapshotService->shouldReceive('restoreFullBackup')
            ->once()
            ->with($backup->file_path);

        $this->app->instance(DatabaseSnapshotService::class, $snapshotService);

        $response = $this->actingAs($this->superadmin)
            ->post(route('superadmin.backups.restore', $backup), [
                'confirmation' => 'RESTORE DATABASE',
            ]);

        $response->assertSessionHas('success');

        $backup->refresh();
        $this->assertSame(BackupLog::STATUS_RESTORED, $backup->status);
        $this->assertNotNull($backup->restored_at);
        $this->assertSame($this->superadmin->id, $backup->restored_by);
    }

    public function test_superadmin_can_filter_activity_log_page(): void
    {
        $this->actingAs($this->superadmin);
        activityLog('ops-test', 'Operasional diuji', 'Pengujian filter activity log', 'info');

        $response = $this->get(route('superadmin.activity-log.index', [
                'search' => 'Operasional',
                'type' => 'info',
                'actor' => $this->superadmin->name,
            ]));

        $response->assertOk();
        $response->assertSee('Operasional diuji');
    }
}
