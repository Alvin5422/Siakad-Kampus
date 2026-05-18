<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use App\Models\CampusAnnouncement;
use App\Models\CampusArticle;
use App\Models\CampusArticleCategory;
use App\Models\CampusBanner;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\StaffProfile;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ProductionSetupSeeder extends Seeder
{
    public function run(): void
    {
        AppSetting::ensureDefaults();

        $programStudiSi = ProgramStudi::updateOrCreate(
            ['kode_prodi' => 'SI'],
            [
                'nama_prodi' => 'Sistem Informasi',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Teknologi Informasi',
                'is_active' => true,
            ]
        );

        ProgramStudi::updateOrCreate(
            ['kode_prodi' => 'KA'],
            [
                'nama_prodi' => 'Komputerisasi Akuntansi',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Teknologi Informasi',
                'is_active' => true,
            ]
        );

        [$namaTahunAkademik, $semester, $tanggalMulai, $tanggalSelesai] = $this->activeAcademicPeriod();

        TahunAkademik::query()->update(['is_active' => false]);

        TahunAkademik::updateOrCreate(
            [
                'nama' => $namaTahunAkademik,
                'semester' => $semester,
            ],
            [
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
                'is_active' => true,
            ]
        );

        $this->upsertSetting('campus_name', 'STIKS Tamalanrea Makassar');
        $this->upsertSetting('default_max_sks', '24');
        $this->upsertSetting('allow_student_krs', '1');
        $this->upsertSetting('krs_start_date', $tanggalMulai);
        $this->upsertSetting('krs_end_date', Carbon::parse($tanggalMulai)->addDays(30)->format('Y-m-d'));
        $this->upsertSetting('maintenance_message', '');
        $this->upsertSetting('student_portal_notice', 'Periksa jadwal KRS dan status pengajuan Anda secara berkala melalui portal mahasiswa.');
        $this->upsertSetting('campus_leader_name', 'Dr. Nurhayati M., M.Kom.');
        $this->upsertSetting('campus_leader_title', 'Ketua STIKS Tamalanrea Makassar');
        $this->upsertSetting('campus_leader_email', 'pimpinan@stiks.local');
        $this->upsertSetting('campus_leader_phone', '081234567801');

        $superadmin = $this->createUserAccount(
            'Tester Superadmin',
            'tester.superadmin@stiks.local',
            'superadmin',
            'Superadmin123!'
        );
        $this->seedStaffProfile($superadmin, [
            'staff_code' => 'ADM-ROOT-001',
            'display_name' => 'Tester Superadmin',
            'jabatan' => 'System Administrator',
            'unit_kerja' => 'Pusat Sistem Informasi',
            'status_kepegawaian' => 'Tetap',
            'contact_email' => 'tester.superadmin@stiks.local',
            'contact_phone' => '081234567890',
            'is_primary_contact' => true,
            'is_public_contact' => true,
            'profile_data' => [
                'tipe_admin' => 'Root Superadmin',
                'kompetensi' => 'Administrasi sistem, keamanan akun, audit data',
            ],
        ]);

        $baakUser = $this->createUserAccount(
            'Tester BAAK',
            'tester.baak@stiks.local',
            'baak',
            'Baak12345!'
        );
        $this->seedStaffProfile($baakUser, [
            'staff_code' => 'BAAK-001',
            'display_name' => 'Tester BAAK',
            'jabatan' => 'Staff BAAK',
            'unit_kerja' => 'BAAK',
            'status_kepegawaian' => 'Tetap',
            'contact_email' => 'tester.baak@stiks.local',
            'contact_phone' => '081234567891',
            'is_primary_contact' => true,
            'is_public_contact' => true,
            'profile_data' => [
                'unit_penempatan' => 'Registrasi dan Akademik',
                'kompetensi' => 'KRS, nilai, arsip akademik',
            ],
        ]);

        $dosenUser = $this->createUserAccount(
            'Tester Dosen',
            'tester.dosen@stiks.local',
            'dosen',
            'Dosen12345!'
        );

        $dosen = Dosen::updateOrCreate(
            ['nidn' => '1988000001'],
            [
                'user_id' => $dosenUser->id,
                'program_studi_id' => $programStudiSi->id,
                'kode_dosen' => 'DSN-001',
                'nama' => 'Tester Dosen',
                'nama_tanpa_gelar' => 'Tester Dosen',
                'gelar_belakang' => 'M.Kom.',
                'status_kepegawaian' => 'Tetap',
                'jabatan_akademik' => 'Lektor',
                'status_aktif' => 'Aktif',
            ]
        );

        $programStudiSi->update(['kaprodi_dosen_id' => $dosen->id]);

        $mahasiswaUser = $this->createUserAccount(
            'Tester Mahasiswa',
            'tester.mahasiswa@stiks.local',
            'mahasiswa',
            'Mahasiswa123!'
        );

        $operatorInformasi = $this->createUserAccount(
            'Tester Operator Informasi',
            'tester.informasi@stiks.local',
            'operator_informasi',
            'Informasi123!'
        );
        $this->seedStaffProfile($operatorInformasi, [
            'staff_code' => 'INFO-001',
            'display_name' => 'Tester Operator Informasi',
            'jabatan' => 'Operator Informasi Kampus',
            'unit_kerja' => 'Humas & Informasi',
            'status_kepegawaian' => 'Tetap',
            'contact_email' => 'tester.informasi@stiks.local',
            'contact_phone' => '081234567892',
            'is_primary_contact' => false,
            'is_public_contact' => true,
            'profile_data' => [
                'tugas' => 'Kelola website kampus, banner, berita, dan pengumuman publik',
            ],
        ]);

        $beritaCategory = CampusArticleCategory::updateOrCreate(
            ['slug' => 'berita-kampus'],
            [
                'name' => 'Berita Kampus',
                'description' => 'Berita umum, kegiatan, dan perkembangan institusi kampus.',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        CampusBanner::updateOrCreate(
            ['title' => 'Penerimaan Mahasiswa Baru STIKS-TAM'],
            [
                'subtitle' => 'Gelombang pendaftaran telah dibuka',
                'description' => 'Informasi jalur pendaftaran, jadwal seleksi, dan keunggulan kampus untuk calon mahasiswa baru.',
                'cta_label' => 'Info PMB',
                'cta_url' => '/pmb',
                'status' => CampusBanner::STATUS_PUBLISHED,
                'publish_at' => now()->subDay(),
                'sort_order' => 1,
                'is_active' => true,
                'is_featured' => true,
            ]
        );

        CampusArticle::updateOrCreate(
            ['slug' => 'stiks-tam-perkuat-transformasi-digital-kampus'],
            [
                'author_id' => $operatorInformasi->id,
                'title' => 'STIKS-TAM Perkuat Transformasi Digital Kampus',
                'category_id' => $beritaCategory->id,
                'category' => 'Berita Kampus',
                'excerpt' => 'Kampus terus memperkuat layanan digital untuk akademik, informasi publik, dan pengalaman belajar mahasiswa.',
                'body' => 'Artikel contoh ini dapat diganti oleh operator informasi dengan berita, prestasi, atau kegiatan kampus yang sebenarnya.',
                'status' => CampusArticle::STATUS_PUBLISHED,
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(2),
                'meta_title' => 'STIKS-TAM Perkuat Transformasi Digital Kampus',
                'meta_description' => 'Contoh artikel resmi kampus yang menunjukkan pengelolaan berita publik dari panel operator informasi.',
            ]
        );

        CampusAnnouncement::updateOrCreate(
            ['slug' => 'jadwal-registrasi-semester-aktif'],
            [
                'author_id' => $operatorInformasi->id,
                'title' => 'Jadwal Registrasi Semester Aktif',
                'audience' => 'Mahasiswa',
                'summary' => 'Pengumuman contoh mengenai jadwal registrasi ulang dan aktivasi semester berjalan.',
                'body' => 'Pengumuman ini dapat diganti sesuai kebutuhan kampus untuk informasi akademik, administratif, atau layanan umum.',
                'status' => CampusAnnouncement::STATUS_PUBLISHED,
                'is_published' => true,
                'is_pinned' => true,
                'published_at' => now()->subDay(),
                'expires_at' => now()->addDays(14),
                'meta_title' => 'Jadwal Registrasi Semester Aktif',
                'meta_description' => 'Contoh pengumuman resmi kampus yang tampil di halaman publik website.',
            ]
        );

        Mahasiswa::updateOrCreate(
            ['nim' => '20260099'],
            [
                'user_id' => $mahasiswaUser->id,
                'program_studi_id' => $programStudiSi->id,
                'nama' => 'Tester Mahasiswa',
                'angkatan' => substr($namaTahunAkademik, 0, 4),
                'status' => 'aktif',
                'jenis_mahasiswa' => 'reguler',
                'dosen_wali_id' => $dosen->id,
                'email_kampus' => 'tester.mahasiswa@kampus.local',
            ]
        );

        $this->command?->info('Seeder produksi selesai.');
        $this->command?->line('Login awal:');
        $this->command?->line('tester.superadmin@stiks.local / Superadmin123!');
        $this->command?->line('tester.baak@stiks.local / Baak12345!');
        $this->command?->line('tester.dosen@stiks.local / Dosen12345!');
        $this->command?->line('tester.mahasiswa@stiks.local / Mahasiswa123!');
        $this->command?->line('tester.informasi@stiks.local / Informasi123!');
        $this->command?->line('Superadmin aktif: ' . $superadmin->email);
    }

    private function createUserAccount(string $name, string $email, string $role, string $password): User
    {
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'is_active' => true,
                'status' => User::STATUS_ACTIVE,
            ]
        );

        $user->syncRoles([Role::findOrCreate($role, 'web')->name]);

        return $user;
    }

    private function upsertSetting(string $key, string $value): void
    {
        $definition = AppSetting::definitions()[$key] ?? null;

        if (! $definition) {
            return;
        }

        AppSetting::query()->updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $definition['type'],
                'label' => $definition['label'],
                'group' => $definition['group'],
                'description' => $definition['description'],
            ]
        );
    }

    private function seedStaffProfile(User $user, array $attributes): void
    {
        StaffProfile::updateOrCreate(
            ['user_id' => $user->id],
            $attributes
        );
    }

    private function activeAcademicPeriod(): array
    {
        $today = now();
        $yearStart = $today->month >= 7 ? $today->year : $today->year - 1;
        $semester = $today->month >= 7 ? 'ganjil' : 'genap';
        $nama = $yearStart . '/' . ($yearStart + 1);

        if ($semester === 'ganjil') {
            $tanggalMulai = Carbon::create($yearStart, 7, 1)->format('Y-m-d');
            $tanggalSelesai = Carbon::create($yearStart, 12, 31)->format('Y-m-d');
        } else {
            $tanggalMulai = Carbon::create($yearStart + 1, 1, 1)->format('Y-m-d');
            $tanggalSelesai = Carbon::create($yearStart + 1, 6, 30)->format('Y-m-d');
        }

        return [$nama, $semester, $tanggalMulai, $tanggalSelesai];
    }
}
