<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('activity_logs')->insert([
            [
                'icon' => '👤',
                'title' => 'Super Admin berhasil login',
                'description' => 'Akun superadmin masuk ke dashboard',
                'type' => 'success',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'icon' => '🎓',
                'title' => 'Data mahasiswa tersedia',
                'description' => 'Seeder mahasiswa berhasil dimuat',
                'type' => 'info',
                'created_at' => now()->subMinutes(10),
                'updated_at' => now()->subMinutes(10),
            ],
            [
                'icon' => '📝',
                'title' => 'KRS pending ditemukan',
                'description' => 'Ada KRS yang menunggu approval',
                'type' => 'warning',
                'created_at' => now()->subMinutes(30),
                'updated_at' => now()->subMinutes(30),
            ],
        ]);
    }
}