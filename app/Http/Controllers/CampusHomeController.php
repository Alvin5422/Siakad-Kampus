<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\CampusAnnouncement;
use App\Models\CampusArticle;
use App\Models\CampusBanner;
use App\Models\CampusGalleryItem;
use App\Models\ProgramStudi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class CampusHomeController extends Controller
{
    public function __invoke()
    {
        $programStudis = collect();
        $banners = collect();
        $featuredBanner = null;
        $articles = collect();
        $announcements = collect();
        $galleryItems = collect();

        if (Schema::hasTable('program_studis')) {
            $programStudis = ProgramStudi::query()
                ->where('is_active', true)
                ->orderBy('nama_prodi')
                ->take(6)
                ->get();
        }

        if (Schema::hasTable('campus_banners')) {
            $banners = CampusBanner::query()
                ->whereIn('status', [CampusBanner::STATUS_PUBLISHED, CampusBanner::STATUS_SCHEDULED])
                ->where(function ($query) {
                    $query->whereNull('publish_at')
                        ->orWhere('publish_at', '<=', now());
                })
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->take(5)
                ->get();

            $featuredBanner = $banners->firstWhere('is_featured', true) ?? $banners->first();
        }

        if (Schema::hasTable('campus_articles')) {
            $articles = CampusArticle::query()
                ->whereIn('status', [CampusArticle::STATUS_PUBLISHED, CampusArticle::STATUS_SCHEDULED])
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->latest('published_at')
                ->take(3)
                ->get();
        }

        if (Schema::hasTable('campus_announcements')) {
            $announcements = CampusAnnouncement::query()
                ->whereIn('status', [CampusAnnouncement::STATUS_PUBLISHED, CampusAnnouncement::STATUS_SCHEDULED])
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>=', now());
                })
                ->orderByDesc('is_pinned')
                ->latest('published_at')
                ->take(3)
                ->get();
        }

        if (Schema::hasTable('campus_gallery_items')) {
            $galleryItems = CampusGalleryItem::query()
                ->where('is_active', true)
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->take(6)
                ->get();
        }

        $newsContent = AppSetting::value('homepage_news', []);
        $newsItems = $articles->isNotEmpty()
            ? $this->mapArticleCards($articles)
            : data_get($newsContent, 'items', []);

        return view('kampus.home', [
            'campusName' => AppSetting::value('campus_name', 'STIKS Tamalanrea Makassar'),
            'heroContent' => AppSetting::value('homepage_hero', []),
            'aboutContent' => AppSetting::value('homepage_about', []),
            'programContent' => AppSetting::value('homepage_programs', []),
            'statisticsContent' => AppSetting::value('homepage_statistics', []),
            'newsContent' => array_merge($newsContent, [
                'items' => $newsItems,
            ]),
            'ctaContent' => AppSetting::value('homepage_cta', []),
            'footerContent' => AppSetting::value('homepage_footer', []),
            'programStudis' => $programStudis,
            'featuredBanner' => $featuredBanner,
            'homepageBanners' => $banners,
            'homepageAnnouncements' => $announcements,
            'homepageGalleryItems' => $galleryItems,
        ]);
    }

    protected function mapArticleCards(Collection $articles): array
    {
        return $articles->map(function (CampusArticle $article) {
            return [
                'category' => $article->display_category,
                'title' => $article->title,
                'date' => optional($article->published_at)->translatedFormat('d F Y'),
                'summary' => $article->excerpt,
                'url' => route('kampus.articles.show', $article),
                'image_path' => $article->cover_image_path,
            ];
        })->all();
    }
}
