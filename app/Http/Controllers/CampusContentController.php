<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\CampusAnnouncement;
use App\Models\CampusArticle;
use App\Models\CampusGalleryItem;
use Illuminate\Support\Facades\Schema;

class CampusContentController extends Controller
{
    public function articles()
    {
        abort_unless(Schema::hasTable('campus_articles'), 404);

        return view('kampus.articles.index', [
            'campusName' => AppSetting::value('campus_name', 'STIKS Tamalanrea Makassar'),
            'footerContent' => AppSetting::value('homepage_footer', []),
            'articles' => CampusArticle::query()
                ->with('categoryRelation')
                ->whereIn('status', [CampusArticle::STATUS_PUBLISHED, CampusArticle::STATUS_SCHEDULED])
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->latest('published_at')
                ->paginate(9),
        ]);
    }

    public function articleShow(CampusArticle $article)
    {
        abort_unless(
            in_array($article->status, [CampusArticle::STATUS_PUBLISHED, CampusArticle::STATUS_SCHEDULED], true)
            && $article->published_at
            && $article->published_at <= now(),
            404
        );

        return view('kampus.articles.show', [
            'campusName' => AppSetting::value('campus_name', 'STIKS Tamalanrea Makassar'),
            'footerContent' => AppSetting::value('homepage_footer', []),
            'article' => $article,
            'relatedArticles' => CampusArticle::query()
                ->with('categoryRelation')
                ->whereIn('status', [CampusArticle::STATUS_PUBLISHED, CampusArticle::STATUS_SCHEDULED])
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->whereKeyNot($article->id)
                ->latest('published_at')
                ->take(3)
                ->get(),
        ]);
    }

    public function announcements()
    {
        abort_unless(Schema::hasTable('campus_announcements'), 404);

        return view('kampus.announcements.index', [
            'campusName' => AppSetting::value('campus_name', 'STIKS Tamalanrea Makassar'),
            'footerContent' => AppSetting::value('homepage_footer', []),
            'announcements' => CampusAnnouncement::query()
                ->whereIn('status', [CampusAnnouncement::STATUS_PUBLISHED, CampusAnnouncement::STATUS_SCHEDULED])
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>=', now());
                })
                ->orderByDesc('is_pinned')
                ->latest('published_at')
                ->paginate(10),
        ]);
    }

    public function announcementShow(CampusAnnouncement $announcement)
    {
        abort_unless(
            in_array($announcement->status, [CampusAnnouncement::STATUS_PUBLISHED, CampusAnnouncement::STATUS_SCHEDULED], true)
            && $announcement->published_at
            && $announcement->published_at <= now(),
            404
        );

        return view('kampus.announcements.show', [
            'campusName' => AppSetting::value('campus_name', 'STIKS Tamalanrea Makassar'),
            'footerContent' => AppSetting::value('homepage_footer', []),
            'announcement' => $announcement,
        ]);
    }

    public function gallery()
    {
        abort_unless(Schema::hasTable('campus_gallery_items'), 404);

        return view('kampus.gallery.index', [
            'campusName' => AppSetting::value('campus_name', 'STIKS Tamalanrea Makassar'),
            'footerContent' => AppSetting::value('homepage_footer', []),
            'items' => CampusGalleryItem::query()
                ->where('is_active', true)
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->latest('taken_at')
                ->paginate(12),
        ]);
    }
}
