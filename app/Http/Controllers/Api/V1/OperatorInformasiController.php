<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CampusAnnouncement;
use App\Models\CampusArticle;
use App\Models\CampusBanner;
use App\Models\CampusGalleryItem;
use App\Support\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

class OperatorInformasiController extends Controller
{
    use ApiResponse;

    public function dashboard(): JsonResponse
    {
        return $this->success([
            'summary' => [
                'banner' => CampusBanner::query()->count(),
                'artikel' => CampusArticle::query()->count(),
                'pengumuman' => CampusAnnouncement::query()->count(),
                'galeri' => CampusGalleryItem::query()->count(),
            ],
        ]);
    }
}
