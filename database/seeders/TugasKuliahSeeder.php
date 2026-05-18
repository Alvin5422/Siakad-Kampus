<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KelasKuliah;
use App\Models\TugasKuliah;
use App\Models\PengumpulanTugas;
use App\Models\Mahasiswa;
use Carbon\Carbon;

class TugasKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = KelasKuliah::first();
        $mahasiswa = Mahasiswa::where('user_id', 7)->first();

        if (!$kelas || !$mahasiswa) {
            return;
        }

        $tugas1 = TugasKuliah::updateOrCreate(
            [
                'kelas_kuliah_id' => $kelas->id,
                'judul' => 'Tugas HTML Landing Page',
            ],
            [
                'pertemuan' => 3,
                'deskripsi' => 'Buat landing page sederhana menggunakan HTML dan Tailwind CSS.',
                'deadline' => Carbon::now()->addDays(2),
                'is_published' => true,
            ]
        );

        TugasKuliah::updateOrCreate(
            [
                'kelas_kuliah_id' => $kelas->id,
                'judul' => 'Tugas CSS Layout',
            ],
            [
                'pertemuan' => 4,
                'deskripsi' => 'Buat layout dashboard sederhana menggunakan grid dan flexbox.',
                'deadline' => Carbon::now()->addDays(5),
                'is_published' => true,
            ]
        );

        PengumpulanTugas::updateOrCreate(
            [
                'tugas_kuliah_id' => $tugas1->id,
                'mahasiswa_id' => $mahasiswa->id,
            ],
            [
                'catatan' => 'Saya mengumpulkan link repository GitHub.',
                'link_url' => 'https://github.com/demo/landing-page',
                'submitted_at' => Carbon::now(),
                'nilai' => null,
                'feedback' => null,
            ]
        );
    }
}