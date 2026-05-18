<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',

            'users.manage',
            'roles.manage',
            'settings.manage',
            'logs.view',

            'program-studi.manage',
            'tahun-akademik.manage',
            'mahasiswa.manage',
            'dosen.manage',
            'mata-kuliah.manage',
            'jadwal.manage',

            'krs.create',
            'krs.approve',

            'nilai.input',
            'khs.view',
            'transkrip.view',

            'mbkm.register',
            'mbkm.verify',

            'feeder.sync',
            'reports.export',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $superadmin = Role::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);
        $baak = Role::firstOrCreate(['name' => 'baak', 'guard_name' => 'web']);
        $dosen = Role::firstOrCreate(['name' => 'dosen', 'guard_name' => 'web']);
        $mahasiswa = Role::firstOrCreate(['name' => 'mahasiswa', 'guard_name' => 'web']);

        $superadmin->syncPermissions($permissions);

        $baak->syncPermissions([
            'dashboard.view',
            'logs.view',
            'program-studi.manage',
            'tahun-akademik.manage',
            'mahasiswa.manage',
            'dosen.manage',
            'mata-kuliah.manage',
            'jadwal.manage',
            'khs.view',
            'transkrip.view',
            'mbkm.verify',
            'feeder.sync',
            'reports.export',
        ]);

        $dosen->syncPermissions([
            'dashboard.view',
            'jadwal.manage',
            'krs.approve',
            'nilai.input',
            'khs.view',
            'transkrip.view',
            'reports.export',
        ]);

        $mahasiswa->syncPermissions([
            'dashboard.view',
            'krs.create',
            'khs.view',
            'transkrip.view',
            'mbkm.register',
            'reports.export',
        ]);
    }
}