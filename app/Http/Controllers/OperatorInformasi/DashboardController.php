<?php

namespace App\Http\Controllers\OperatorInformasi;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\CampusAnnouncement;
use App\Models\CampusArticle;
use App\Models\CampusBanner;
use App\Models\CampusGalleryItem;
use App\Models\ProgramStudi;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $newsContent = AppSetting::value('homepage_news', []);
        $statisticsContent = AppSetting::value('homepage_statistics', []);

        return view('operator_informasi.dashboard', [
            'campusName' => AppSetting::value('campus_name', 'STIKS Tamalanrea Makassar'),
            'heroContent' => AppSetting::value('homepage_hero', []),
            'newsCount' => count(data_get($newsContent, 'items', [])),
            'statCount' => count(data_get($statisticsContent, 'items', [])),
            'programCount' => Schema::hasTable('program_studis') ? ProgramStudi::query()->where('is_active', true)->count() : 0,
            'bannerCount' => Schema::hasTable('campus_banners') ? CampusBanner::query()->where('is_active', true)->count() : 0,
            'articleCount' => Schema::hasTable('campus_articles') ? CampusArticle::query()->where('is_published', true)->count() : 0,
            'announcementCount' => Schema::hasTable('campus_announcements') ? CampusAnnouncement::query()->where('is_published', true)->count() : 0,
            'galleryCount' => Schema::hasTable('campus_gallery_items') ? CampusGalleryItem::query()->where('is_active', true)->count() : 0,
        ]);
    }
}
