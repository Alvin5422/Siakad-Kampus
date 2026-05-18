<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\PresensiPertemuan;
use App\Models\PresensiMahasiswa;
use Carbon\Carbon;

class PresensiPertemuanSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = KelasKuliah::first();
        $mahasiswa = Mahasiswa::where('user_id', 7)->first();

        if (!$kelas || !$mahasiswa) {
            return;
        }

        $p1 = PresensiPertemuan::updateOrCreate(
            [
                'kelas_kuliah_id' => $kelas->id,
                'pertemuan' => 1,
            ],
            [
                'tanggal' => Carbon::now()->subWeeks(2)->toDateString(),
                'topik' => 'Kontrak Kuliah dan RPS',
                'catatan' => 'Pertemuan awal semester.',
                'status' => 'ditutup',
            ]
        );

        PresensiMahasiswa::updateOrCreate(
            [
                'presensi_pertemuan_id' => $p1->id,
                'mahasiswa_id' => $mahasiswa->id,
            ],
            [
                'status' => 'hadir',
                'keterangan' => 'Hadir tepat waktu.',
                'waktu_presensi' => Carbon::now()->subWeeks(2),
            ]
        );

        PresensiPertemuan::updateOrCreate(
            [
                'kelas_kuliah_id' => $kelas->id,
                'pertemuan' => 2,
            ],
            [
                'tanggal' => Carbon::now()->subWeek()->toDateString(),
                'topik' => 'Pengenalan HTML',
                'catatan' => 'Materi struktur dasar HTML.',
                'status' => 'ditutup',
            ]
        );

        PresensiPertemuan::updateOrCreate(
            [
                'kelas_kuliah_id' => $kelas->id,
                'pertemuan' => 3,
            ],
            [
                'tanggal' => Carbon::now()->toDateString(),
                'topik' => 'Pengenalan CSS dan Layout',
                'catatan' => 'Presensi dibuka untuk pertemuan hari ini.',
                'status' => 'dibuka',
            ]
        );
    }
}