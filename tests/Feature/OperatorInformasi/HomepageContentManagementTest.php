<?php

namespace Tests\Feature\OperatorInformasi;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class HomepageContentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        AppSetting::ensureDefaults();

        $this->operator = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $this->operator->assignRole(Role::findOrCreate('operator_informasi', 'web'));
    }

    public function test_operator_informasi_is_redirected_to_its_dashboard(): void
    {
        $response = $this
            ->actingAs($this->operator)
            ->get(route('dashboard'));

        $response->assertRedirect(route('operator-informasi.dashboard'));
    }

    public function test_operator_informasi_can_open_homepage_editor(): void
    {
        $response = $this
            ->actingAs($this->operator)
            ->get(route('operator-informasi.homepage.edit'));

        $response->assertOk();
        $response->assertSeeText('Kelola Beranda Kampus');
    }

    public function test_operator_informasi_can_update_homepage_content_and_public_homepage_uses_it(): void
    {
        $response = $this
            ->actingAs($this->operator)
            ->patch(route('operator-informasi.homepage.update'), [
                'hero' => [
                    'badge' => 'PORTAL RESMI KAMPUS',
                    'title' => 'Kampus Digital yang Siap Melayani',
                    'description' => 'Halaman utama kampus kini dikelola langsung oleh operator informasi.',
                    'primary_label' => 'Lihat Prodi',
                    'primary_url' => '#prodi',
                    'secondary_label' => 'Masuk Portal',
                    'secondary_url' => '/siakad',
                    'portal_label' => 'PORTAL KAMPUS',
                    'image_title' => 'Gedung Kampus',
                    'image_caption' => 'Foto kampus utama.',
                    'existing_image_path' => null,
                ],
                'about' => [
                    'badge' => 'PROFIL KAMPUS',
                    'title' => 'Tentang Kampus Kami',
                    'intro' => 'Kampus ini fokus pada pendidikan profesional.',
                    'description' => 'Konten publik dapat diperbarui tanpa edit Blade manual.',
                    'vision_title' => 'Visi',
                    'vision_body' => 'Menjadi kampus unggul.',
                    'mission_title' => 'Misi',
                    'mission_body' => 'Melayani pembelajaran berkualitas.',
                    'highlight_label' => 'Komitmen',
                    'highlight_title' => 'Mutu Pendidikan',
                    'image_title' => 'Foto Kampus',
                    'image_caption' => 'Area kampus utama.',
                    'existing_image_path' => null,
                ],
                'programs' => [
                    'badge' => 'PROGRAM UNGGULAN',
                    'title' => 'Pilihan Program Studi Terbaik',
                    'description' => 'Semua prodi aktif tampil otomatis dari sistem.',
                    'cta_label' => 'Detail Prodi',
                ],
                'statistics' => [
                    'badge' => 'DATA KAMPUS',
                    'title' => 'Kampus dalam Angka',
                    'description' => 'Statistik utama untuk publik.',
                    'accreditation_title' => 'Akreditasi Baik Sekali',
                    'partnership_title' => 'Kemitraan Nasional',
                    'service_title' => 'Pelayanan Serba Digital',
                ],
                'statistics_items' => [
                    1 => ['number' => '1000+', 'label' => 'Mahasiswa', 'description' => 'Mahasiswa aktif'],
                    2 => ['number' => '80+', 'label' => 'Dosen', 'description' => 'Dosen profesional'],
                    3 => ['number' => '6', 'label' => 'Prodi', 'description' => 'Program studi aktif'],
                    4 => ['number' => '90%', 'label' => 'Alumni', 'description' => 'Alumni produktif'],
                ],
                'news' => [
                    'badge' => 'BERITA KAMPUS',
                    'title' => 'Informasi Terbaru Kampus',
                    'description' => 'Semua pengumuman penting ada di sini.',
                    'button_label' => 'Lihat Semua',
                    'button_url' => '#kontak',
                ],
                'news_items' => [
                    1 => ['category' => 'Pengumuman', 'title' => 'PMB Dibuka', 'date' => '01 Mei 2026', 'summary' => 'Penerimaan mahasiswa baru sudah dibuka.', 'url' => '#', 'existing_image_path' => null],
                    2 => ['category' => 'Agenda', 'title' => 'Seminar Nasional', 'date' => '02 Mei 2026', 'summary' => 'Seminar untuk mahasiswa dan publik.', 'url' => '#', 'existing_image_path' => null],
                    3 => ['category' => 'Prestasi', 'title' => 'Mahasiswa Berprestasi', 'date' => '03 Mei 2026', 'summary' => 'Prestasi mahasiswa tingkat nasional.', 'url' => '#', 'existing_image_path' => null],
                ],
                'cta' => [
                    'badge' => 'PORTAL DIGITAL',
                    'title' => 'Masuk ke Sistem Kampus',
                    'description' => 'Akses layanan akademik dan informasi digital.',
                    'primary_label' => 'Buka SIAKAD',
                    'primary_url' => '/siakad',
                    'secondary_label' => 'Login',
                    'secondary_url' => '/login',
                    'panel_title' => 'Fitur Utama',
                    'highlight_text' => 'Akses cepat dan aman.',
                ],
                'cta_features' => [
                    1 => 'KRS Online',
                    2 => 'KHS',
                    3 => 'Transkrip',
                    4 => 'Presensi',
                    5 => 'Nilai',
                    6 => 'Dashboard',
                ],
                'footer' => [
                    'brand_name' => 'STIKS Tamalanrea',
                    'brand_city' => 'Makassar',
                    'description' => 'Situs resmi untuk informasi publik dan akademik.',
                    'address' => 'Jl. Pendidikan No. 1 Makassar',
                    'email' => 'info@kampus.test',
                    'phone' => '081234567890',
                    'copyright_text' => 'STIKS Tamalanrea Makassar. Hak cipta dilindungi.',
                ],
            ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $homepageResponse = $this->get(route('kampus.home'));

        $homepageResponse->assertOk();
        $homepageResponse->assertSeeText('Kampus Digital yang Siap Melayani');
        $homepageResponse->assertSeeText('Tentang Kampus Kami');
        $homepageResponse->assertSeeText('PMB Dibuka');
        $homepageResponse->assertSeeText('Jl. Pendidikan No. 1 Makassar');
    }
}
