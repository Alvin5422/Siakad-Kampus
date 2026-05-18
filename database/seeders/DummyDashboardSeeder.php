<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DummyDashboardSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@stiks.test',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $admin->assignRole('superadmin');

        // PROGRAM STUDI
        $prodi1 = DB::table('program_studis')->insertGetId([
            'kode_prodi' => 'SI',
            'nama_prodi' => 'Sistem Informasi',
            'jenjang' => 'S1',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $prodi2 = DB::table('program_studis')->insertGetId([
            'kode_prodi' => 'KA',
            'nama_prodi' => 'Komputerisasi Akuntansi',
            'jenjang' => 'D3',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // TAHUN AKADEMIK
        $tahunAkademik = DB::table('tahun_akademiks')->insertGetId([
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // MAHASISWA
        for ($i = 1; $i <= 10; $i++) {

            $user = User::create([
                'name' => 'Mahasiswa '.$i,
                'email' => 'mahasiswa'.$i.'@stiks.test',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]);

            $user->assignRole('mahasiswa');

            $mahasiswaId = DB::table('mahasiswas')->insertGetId([
                'user_id' => $user->id,
                'program_studi_id' => $i <= 5 ? $prodi1 : $prodi2,
                'nim' => '202600'.$i,
                'nama' => 'Mahasiswa '.$i,
                'angkatan' => '2026',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($i <= 4) {
                DB::table('krs')->insert([
                    'mahasiswa_id' => $mahasiswaId,
                    'tahun_akademik_id' => $tahunAkademik,
                    'status' => 'diajukan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // DOSEN
        for ($i = 1; $i <= 5; $i++) {

            $user = User::create([
                'name' => 'Dosen '.$i,
                'email' => 'dosen'.$i.'@stiks.test',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]);

            $user->assignRole('dosen');

            DB::table('dosens')->insert([
                'user_id' => $user->id,
                'program_studi_id' => $i <= 3 ? $prodi1 : $prodi2,
                'nidn' => '09123456'.$i,
                'nama' => 'Dosen '.$i,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}