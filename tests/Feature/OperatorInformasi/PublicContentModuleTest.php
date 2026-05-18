<?php

namespace Tests\Feature\OperatorInformasi;

use App\Models\AppSetting;
use App\Models\CampusArticle;
use App\Models\CampusArticleCategory;
use App\Models\CampusAnnouncement;
use App\Models\CampusBanner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class PublicContentModuleTest extends TestCase
{
    use RefreshDatabase;

    protected User $operator;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        AppSetting::ensureDefaults();

        $this->operator = User::factory()->create([
            'status' => User::STATUS_ACTIVE,
            'is_active' => true,
        ]);
        $this->operator->assignRole(Role::findOrCreate('operator_informasi', 'web'));
    }

    public function test_operator_informasi_can_manage_public_content_modules(): void
    {
        $category = CampusArticleCategory::query()->create([
            'name' => 'Prestasi',
            'slug' => 'prestasi',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->operator)
            ->post(route('operator-informasi.banners.store'), [
                'title' => 'Penerimaan Mahasiswa Baru 2026',
                'subtitle' => 'Gelombang pertama telah dibuka',
                'description' => 'Informasi resmi PMB untuk calon mahasiswa baru.',
                'cta_label' => 'Daftar Sekarang',
                'cta_url' => '/pmb',
                'status' => CampusBanner::STATUS_PUBLISHED,
                'publish_at' => now()->format('Y-m-d H:i:s'),
                'sort_order' => 1,
                'is_featured' => 1,
                'image' => UploadedFile::fake()->image('banner.jpg', 1600, 900),
            ])
            ->assertRedirect(route('operator-informasi.banners.index'));

        $this->actingAs($this->operator)
            ->post(route('operator-informasi.articles.store'), [
                'title' => 'Mahasiswa STIKS Raih Prestasi Nasional',
                'category_id' => $category->id,
                'excerpt' => 'Mahasiswa STIKS menjuarai kompetisi nasional tingkat mahasiswa.',
                'body' => 'Isi artikel lengkap mengenai prestasi mahasiswa di tingkat nasional.',
                'status' => CampusArticle::STATUS_PUBLISHED,
                'published_at' => now()->format('Y-m-d H:i:s'),
                'is_featured' => 1,
                'cover_image' => UploadedFile::fake()->image('article.jpg', 1200, 675),
            ])
            ->assertRedirect(route('operator-informasi.articles.index'));

        $this->actingAs($this->operator)
            ->post(route('operator-informasi.announcements.store'), [
                'title' => 'Libur Akademik Nasional',
                'audience' => 'Mahasiswa & Dosen',
                'summary' => 'Pengumuman libur akademik nasional untuk seluruh civitas kampus.',
                'body' => 'Kampus meliburkan aktivitas akademik sesuai kalender nasional.',
                'status' => CampusAnnouncement::STATUS_PUBLISHED,
                'published_at' => now()->format('Y-m-d H:i:s'),
                'expires_at' => now()->addWeek()->format('Y-m-d H:i:s'),
                'is_pinned' => 1,
            ])
            ->assertRedirect(route('operator-informasi.announcements.index'));

        $this->actingAs($this->operator)
            ->post(route('operator-informasi.galleries.store'), [
                'title' => 'Seminar Nasional Kampus',
                'description' => 'Dokumentasi seminar nasional yang digelar di auditorium kampus.',
                'category' => 'Kegiatan Akademik',
                'taken_at' => now()->toDateString(),
                'sort_order' => 1,
                'is_active' => 1,
                'is_featured' => 1,
                'image' => UploadedFile::fake()->image('gallery.jpg', 1200, 900),
            ])
            ->assertRedirect(route('operator-informasi.galleries.index'));

        $this->get(route('kampus.home'))
            ->assertOk()
            ->assertSeeText('Penerimaan Mahasiswa Baru 2026')
            ->assertSeeText('Mahasiswa STIKS Raih Prestasi Nasional')
            ->assertSeeText('Libur Akademik Nasional')
            ->assertSeeText('Seminar Nasional Kampus');

        $this->get(route('kampus.articles.index'))
            ->assertOk()
            ->assertSeeText('Mahasiswa STIKS Raih Prestasi Nasional');

        $this->get(route('kampus.announcements.index'))
            ->assertOk()
            ->assertSeeText('Libur Akademik Nasional');

        $this->get(route('kampus.gallery.index'))
            ->assertOk()
            ->assertSeeText('Seminar Nasional Kampus');
    }

    public function test_scheduled_public_content_stays_hidden_until_publish_time(): void
    {
        $category = CampusArticleCategory::query()->create([
            'name' => 'Agenda',
            'slug' => 'agenda',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->actingAs($this->operator)
            ->post(route('operator-informasi.articles.store'), [
                'title' => 'Agenda Kampus Pekan Depan',
                'category_id' => $category->id,
                'excerpt' => 'Agenda ini baru boleh tampil pekan depan.',
                'body' => 'Konten agenda kampus yang dijadwalkan terbit di masa depan.',
                'status' => CampusArticle::STATUS_SCHEDULED,
                'published_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
                'cover_image' => UploadedFile::fake()->image('future-article.jpg', 1200, 675),
            ])
            ->assertRedirect(route('operator-informasi.articles.index'));

        $this->get(route('kampus.home'))
            ->assertOk()
            ->assertDontSeeText('Agenda Kampus Pekan Depan');

        $this->get(route('kampus.articles.index'))
            ->assertOk()
            ->assertDontSeeText('Agenda Kampus Pekan Depan');
    }
}
