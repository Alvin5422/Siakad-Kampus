<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampusHomeController;
use App\Http\Controllers\CampusContentController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\HelpCenterController;
use App\Http\Controllers\ProfileDirectoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SystemNotificationController;

Route::get('/', CampusHomeController::class)->name('kampus.home');
Route::get('/berita', [CampusContentController::class, 'articles'])->name('kampus.articles.index');
Route::get('/berita/{article:slug}', [CampusContentController::class, 'articleShow'])->name('kampus.articles.show');
Route::get('/pengumuman', [CampusContentController::class, 'announcements'])->name('kampus.announcements.index');
Route::get('/pengumuman/{announcement:slug}', [CampusContentController::class, 'announcementShow'])->name('kampus.announcements.show');
Route::get('/galeri', [CampusContentController::class, 'gallery'])->name('kampus.gallery.index');

Route::get('/siakad', function () {
    return view('siakad.home');
})->name('siakad.home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardRedirectController::class)
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::post('/profile/contact-otp/send', [ProfileController::class, 'sendContactOtp'])
        ->name('profile.contact-otp.send');

    Route::post('/profile/contact-otp/verify', [ProfileController::class, 'verifyContactOtp'])
        ->name('profile.contact-otp.verify');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::get('/directory/dosen/{dosen}', [ProfileDirectoryController::class, 'dosen'])
        ->name('directory.dosen.show');

    Route::get('/directory/mahasiswa/{mahasiswa}', [ProfileDirectoryController::class, 'mahasiswa'])
        ->name('directory.mahasiswa.show');

    Route::get('/directory/staff/{staffProfile}', [ProfileDirectoryController::class, 'staff'])
        ->name('directory.staff.show');

    Route::get('/directory/campus-leader', [ProfileDirectoryController::class, 'campusLeader'])
        ->name('directory.campus-leader.show');

    Route::get('/notifications', [SystemNotificationController::class, 'index'])
        ->name('notifications.index');

    Route::get('/help-center', HelpCenterController::class)
        ->name('help-center.index');

    Route::patch('/notifications/read-all', [SystemNotificationController::class, 'markAllRead'])
        ->name('notifications.read-all');

    Route::patch('/notifications/{notification}/read', [SystemNotificationController::class, 'markRead'])
        ->name('notifications.read');
});

require __DIR__.'/auth.php';
require __DIR__.'/superadmin.php';
require __DIR__.'/baak.php';
require __DIR__.'/dosen.php';
require __DIR__.'/mahasiswa.php';
require __DIR__.'/operator_informasi.php';
