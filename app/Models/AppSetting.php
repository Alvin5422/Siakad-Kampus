<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AppSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'label',
        'group',
        'description',
    ];

    public static function value(string $key, mixed $default = null): mixed
    {
        if (! Schema::hasTable('app_settings')) {
            return $default;
        }

        $setting = static::query()->where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        return match ($setting->type) {
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE) ?? false,
            'integer' => (int) $setting->value,
            'json' => json_decode($setting->value, true) ?: [],
            default => $setting->value,
        };
    }

    public static function definitions(): array
    {
        $today = now();
        $defaultKrsStart = $today->copy()->startOfMonth()->format('Y-m-d');
        $defaultKrsEnd = $today->copy()->endOfMonth()->format('Y-m-d');

        return [
            'app_name' => [
                'value' => 'SIAKAD STIKS',
                'type' => 'string',
                'label' => 'Nama Aplikasi',
                'group' => 'general',
                'description' => 'Nama sistem yang tampil di panel kampus.',
            ],
            'campus_name' => [
                'value' => 'STIKS Tamalanrea Makassar',
                'type' => 'string',
                'label' => 'Nama Kampus',
                'group' => 'general',
                'description' => 'Nama institusi yang menggunakan sistem ini.',
            ],
            'campus_address' => [
                'value' => '',
                'type' => 'text',
                'label' => 'Alamat Kampus',
                'group' => 'contact',
                'description' => 'Alamat resmi kampus.',
            ],
            'campus_phone' => [
                'value' => '',
                'type' => 'string',
                'label' => 'Telepon Kampus',
                'group' => 'contact',
                'description' => 'Nomor telepon utama kampus.',
            ],
            'campus_email' => [
                'value' => '',
                'type' => 'string',
                'label' => 'Email Kampus',
                'group' => 'contact',
                'description' => 'Email utama untuk kontak resmi.',
            ],
            'campus_leader_name' => [
                'value' => '',
                'type' => 'string',
                'label' => 'Nama Pimpinan Kampus',
                'group' => 'contact',
                'description' => 'Nama pimpinan kampus yang ditampilkan pada kartu kontak mahasiswa.',
            ],
            'campus_leader_title' => [
                'value' => '',
                'type' => 'string',
                'label' => 'Jabatan Pimpinan Kampus',
                'group' => 'contact',
                'description' => 'Contoh: Ketua STIKS / Direktur / Rektor.',
            ],
            'campus_leader_email' => [
                'value' => '',
                'type' => 'string',
                'label' => 'Email Pimpinan Kampus',
                'group' => 'contact',
                'description' => 'Email yang dapat dihubungi untuk komunikasi resmi.',
            ],
            'campus_leader_phone' => [
                'value' => '',
                'type' => 'string',
                'label' => 'Telepon Pimpinan Kampus',
                'group' => 'contact',
                'description' => 'Nomor kontak resmi pimpinan kampus.',
            ],
            'default_max_sks' => [
                'value' => '24',
                'type' => 'integer',
                'label' => 'Batas Default SKS',
                'group' => 'academic',
                'description' => 'Batas SKS default untuk satu semester.',
            ],
            'graduation_min_sks' => [
                'value' => '144',
                'type' => 'integer',
                'label' => 'Minimal SKS Kelulusan',
                'group' => 'academic',
                'description' => 'Batas minimum SKS lulus untuk masuk proses yudisium/wisuda.',
            ],
            'graduation_min_ipk' => [
                'value' => '2.00',
                'type' => 'string',
                'label' => 'Minimal IPK Kelulusan',
                'group' => 'academic',
                'description' => 'Batas minimum IPK untuk calon yudisium/wisuda.',
            ],
            'allow_student_krs' => [
                'value' => '1',
                'type' => 'boolean',
                'label' => 'Aktifkan KRS Online Mahasiswa',
                'group' => 'academic',
                'description' => 'Mahasiswa bisa menyusun dan mengajukan KRS mandiri.',
            ],
            'krs_start_date' => [
                'value' => $defaultKrsStart,
                'type' => 'date',
                'label' => 'Tanggal Buka KRS',
                'group' => 'academic',
                'description' => 'Tanggal mulai mahasiswa dapat menyusun KRS online.',
            ],
            'krs_end_date' => [
                'value' => $defaultKrsEnd,
                'type' => 'date',
                'label' => 'Tanggal Tutup KRS',
                'group' => 'academic',
                'description' => 'Tanggal terakhir mahasiswa dapat menyimpan atau mengajukan KRS online.',
            ],
            'krs_approval_role' => [
                'value' => 'baak',
                'type' => 'string',
                'label' => 'Role Approval KRS',
                'group' => 'academic',
                'description' => 'Gunakan nilai: baak, superadmin, atau baak_superadmin untuk menentukan siapa yang boleh menyetujui / menolak KRS.',
            ],
            'allow_grade_input' => [
                'value' => '1',
                'type' => 'boolean',
                'label' => 'Aktifkan Input Nilai',
                'group' => 'academic',
                'description' => 'Dosen dan admin hanya bisa input nilai jika pengaturan ini aktif.',
            ],
            'grade_input_start_date' => [
                'value' => $defaultKrsStart,
                'type' => 'date',
                'label' => 'Tanggal Buka Input Nilai',
                'group' => 'academic',
                'description' => 'Tanggal mulai dosen dan admin dapat menginput nilai.',
            ],
            'grade_input_end_date' => [
                'value' => $defaultKrsEnd,
                'type' => 'date',
                'label' => 'Tanggal Tutup Input Nilai',
                'group' => 'academic',
                'description' => 'Tanggal terakhir input atau perubahan nilai diperbolehkan.',
            ],
            'maintenance_message' => [
                'value' => '',
                'type' => 'text',
                'label' => 'Pesan Admin & Operator',
                'group' => 'notifications',
                'description' => 'Pengumuman yang tampil di panel superadmin, BAAK, dan dosen.',
            ],
            'student_portal_notice' => [
                'value' => '',
                'type' => 'text',
                'label' => 'Pesan Portal Mahasiswa',
                'group' => 'notifications',
                'description' => 'Pengumuman yang tampil di portal mahasiswa.',
            ],
            'homepage_hero' => [
                'value' => json_encode([
                    'badge' => 'WEBSITE RESMI STIKS TAMALANREA MAKASSAR',
                    'title' => 'Membangun Generasi Profesional, Berintegritas, dan Siap Bersaing',
                    'description' => 'Profil utama kampus, keunggulan akademik, visi pendidikan, dan informasi penerimaan mahasiswa baru dapat dikelola dari panel operator informasi.',
                    'primary_label' => 'Lihat Program Studi',
                    'primary_url' => '#prodi',
                    'secondary_label' => 'Masuk SIAKAD STIKS-TAM',
                    'secondary_url' => '/siakad',
                    'portal_label' => 'SIAKAD STIKS-TAM',
                    'image_title' => 'Gedung dan Aktivitas Kampus',
                    'image_caption' => 'Tampilkan foto gedung, kegiatan akademik, atau banner PMB resmi kampus.',
                    'image_path' => null,
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
                'label' => 'Konten Hero Beranda',
                'group' => 'homepage',
                'description' => 'Konten utama yang tampil pada bagian hero website kampus.',
            ],
            'homepage_about' => [
                'value' => json_encode([
                    'badge' => 'TENTANG KAMPUS',
                    'title' => 'STIKS Tamalanrea Makassar',
                    'intro' => 'Profil singkat kampus dapat ditampilkan di sini untuk menjelaskan sejarah, karakter, dan arah pengembangan institusi.',
                    'description' => 'Gunakan bagian ini untuk menjelaskan identitas kampus secara ringkas, kuat, dan mudah dipahami calon mahasiswa serta orang tua.',
                    'vision_title' => 'Visi Kampus',
                    'vision_body' => 'Menjadi kampus yang unggul, adaptif, dan relevan dengan kebutuhan dunia kerja serta pengembangan ilmu.',
                    'mission_title' => 'Misi Kampus',
                    'mission_body' => 'Menyelenggarakan pendidikan, penelitian, dan pengabdian yang berdampak bagi mahasiswa dan masyarakat.',
                    'highlight_label' => 'Berdedikasi untuk',
                    'highlight_title' => 'Pendidikan Berkualitas',
                    'image_title' => 'Profil Visual Kampus',
                    'image_caption' => 'Gunakan gambar gedung, kegiatan akademik, atau suasana kampus.',
                    'image_path' => null,
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
                'label' => 'Konten Tentang Kampus',
                'group' => 'homepage',
                'description' => 'Bagian profil kampus di halaman utama.',
            ],
            'homepage_programs' => [
                'value' => json_encode([
                    'badge' => 'PROGRAM STUDI',
                    'title' => 'Pilihan Program Studi',
                    'description' => 'Daftar program studi aktif akan diambil langsung dari sistem akademik agar informasi publik selalu sinkron.',
                    'cta_label' => 'Lihat Informasi Prodi',
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
                'label' => 'Konten Program Studi Beranda',
                'group' => 'homepage',
                'description' => 'Header dan CTA untuk section program studi.',
            ],
            'homepage_statistics' => [
                'value' => json_encode([
                    'badge' => 'STATISTIK KAMPUS',
                    'title' => 'STIKS Tamalanrea dalam Angka',
                    'description' => 'Tampilkan indikator utama kampus untuk memperkuat kepercayaan publik dan calon mahasiswa.',
                    'items' => [
                        ['number' => '2.500+', 'label' => 'Mahasiswa Aktif', 'description' => 'Mahasiswa dari berbagai angkatan.'],
                        ['number' => '120+', 'label' => 'Dosen & Pengajar', 'description' => 'Tenaga pendidik profesional.'],
                        ['number' => '10+', 'label' => 'Program Studi', 'description' => 'Pilihan bidang ilmu.'],
                        ['number' => '95%', 'label' => 'Alumni Produktif', 'description' => 'Bekerja, berwirausaha, atau lanjut studi.'],
                    ],
                    'accreditation_title' => 'Akreditasi Unggul',
                    'partnership_title' => 'Kerjasama Industri & Institusi',
                    'service_title' => 'Layanan Akademik Digital',
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
                'label' => 'Konten Statistik Beranda',
                'group' => 'homepage',
                'description' => 'Section statistik dan highlight kampus.',
            ],
            'homepage_news' => [
                'value' => json_encode([
                    'badge' => 'INFORMASI TERBARU',
                    'title' => 'Berita & Pengumuman Kampus',
                    'description' => 'Operator informasi dapat memperbarui berita, agenda, dan pengumuman penting langsung dari panel konten.',
                    'button_label' => 'Semua Berita',
                    'button_url' => '#kontak',
                    'items' => [
                        ['category' => 'Pengumuman', 'title' => 'Jadwal Registrasi Semester Ganjil', 'date' => '01 Agustus 2026', 'summary' => 'Pengumuman registrasi semester, pembayaran, dan aktivasi akademik.', 'url' => '#', 'image_path' => null],
                        ['category' => 'Kegiatan', 'title' => 'Seminar Nasional Teknologi Informasi', 'date' => '05 Agustus 2026', 'summary' => 'Informasi seminar, narasumber, peserta, dan pendaftaran kegiatan.', 'url' => '#', 'image_path' => null],
                        ['category' => 'Prestasi', 'title' => 'Mahasiswa Raih Juara Kompetisi', 'date' => '10 Agustus 2026', 'summary' => 'Berita prestasi mahasiswa yang memperkuat citra kampus.', 'url' => '#', 'image_path' => null],
                    ],
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
                'label' => 'Konten Berita Beranda',
                'group' => 'homepage',
                'description' => 'Berita dan pengumuman yang tampil pada halaman utama.',
            ],
            'homepage_cta' => [
                'value' => json_encode([
                    'badge' => 'PORTAL AKADEMIK DIGITAL',
                    'title' => 'Masuk ke SIAKAD STIKS-TAM',
                    'description' => 'Akses layanan akademik secara online untuk mahasiswa, dosen, BAAK, dan administrator.',
                    'primary_label' => 'Buka Gateway SIAKAD',
                    'primary_url' => '/siakad',
                    'secondary_label' => 'Login Sekarang',
                    'secondary_url' => '/login',
                    'panel_title' => 'Fitur Portal',
                    'features' => ['KRS Online', 'KHS & Transkrip', 'Input Nilai', 'Presensi Digital', 'Ruang Kelas', 'Dashboard Role'],
                    'highlight_text' => 'Siap digunakan 24/7 untuk layanan akademik.',
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
                'label' => 'Konten CTA Beranda',
                'group' => 'homepage',
                'description' => 'Ajakan ke portal SIAKAD pada halaman utama.',
            ],
            'homepage_footer' => [
                'value' => json_encode([
                    'brand_name' => 'STIKS Tamalanrea',
                    'brand_city' => 'Makassar',
                    'description' => 'Website resmi kampus untuk informasi publik, profil institusi, dan akses layanan akademik digital.',
                    'address' => 'Alamat resmi kampus dapat ditampilkan di sini.',
                    'email' => 'info@stikstam.ac.id',
                    'phone' => '08xx-xxxx-xxxx',
                    'copyright_text' => 'STIKS Tamalanrea Makassar. All rights reserved.',
                ], JSON_UNESCAPED_UNICODE),
                'type' => 'json',
                'label' => 'Konten Footer Beranda',
                'group' => 'homepage',
                'description' => 'Informasi footer website kampus.',
            ],
        ];
    }

    public static function ensureDefaults(): void
    {
        foreach (static::definitions() as $key => $meta) {
            static::query()->firstOrCreate(
                ['key' => $key],
                [
                    'value' => $meta['value'],
                    'type' => $meta['type'],
                    'label' => $meta['label'],
                    'group' => $meta['group'],
                    'description' => $meta['description'],
                ]
            );
        }
    }
}
