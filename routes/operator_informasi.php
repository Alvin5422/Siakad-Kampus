<?php

use App\Http\Controllers\OperatorInformasi\AnnouncementController;
use App\Http\Controllers\OperatorInformasi\ArticleController;
use App\Http\Controllers\OperatorInformasi\ArticleCategoryController;
use App\Http\Controllers\OperatorInformasi\BannerController;
use App\Http\Controllers\OperatorInformasi\DashboardController;
use App\Http\Controllers\OperatorInformasi\GalleryController;
use App\Http\Controllers\OperatorInformasi\HomepageContentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:operator_informasi|superadmin'])
    ->prefix('operator-informasi')
    ->name('operator-informasi.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/homepage', [HomepageContentController::class, 'edit'])->name('homepage.edit');
        Route::patch('/homepage', [HomepageContentController::class, 'update'])->name('homepage.update');
        Route::resource('article-categories', ArticleCategoryController::class)->except('show')->parameters([
            'article-categories' => 'articleCategory',
        ]);
        Route::resource('banners', BannerController::class)->except('show');
        Route::resource('articles', ArticleController::class)->except('show');
        Route::resource('announcements', AnnouncementController::class)->except('show');
        Route::resource('galleries', GalleryController::class)->except('show')->parameters([
            'galleries' => 'gallery',
        ]);
    });
