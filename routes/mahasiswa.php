<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\KelasController;
use App\Http\Controllers\Mahasiswa\KhsController;
use App\Http\Controllers\Mahasiswa\KrsController;
use App\Http\Controllers\Mahasiswa\TranskripController;

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/kelas', [KelasController::class, 'index'])
            ->name('kelas.index');

        Route::get('/krs', [KrsController::class, 'index'])
            ->name('krs.index');

        Route::post('/krs/draft', [KrsController::class, 'saveDraft'])
            ->name('krs.save-draft');

        Route::post('/krs/submit', [KrsController::class, 'submit'])
            ->name('krs.submit');

        Route::get('/kelas/{kelas}/materi', [KelasController::class, 'materi'])
            ->name('kelas.materi');

        Route::get('/kelas/{kelas}/tugas', [KelasController::class, 'tugas'])
            ->name('kelas.tugas');

        Route::get('/kelas/{kelas}/tugas/{tugas}/kumpulkan', [KelasController::class, 'kumpulkanForm'])
            ->name('kelas.tugas.kumpulkan');

        Route::post('/kelas/{kelas}/tugas/{tugas}/kumpulkan', [KelasController::class, 'kumpulkanStore'])
            ->name('kelas.tugas.kumpulkan.store');

        Route::get('/kelas/{kelas}/presensi', [KelasController::class, 'presensi'])
            ->name('kelas.presensi');

        Route::post('/kelas/{kelas}/presensi/{pertemuan}', [KelasController::class, 'isiPresensi'])
            ->name('kelas.presensi.isi');

        Route::get('/khs', [KhsController::class, 'index'])
            ->name('khs.index');

        Route::get('/khs/print', [KhsController::class, 'print'])
            ->name('khs.print');

        Route::get('/transkrip', [TranskripController::class, 'index'])
            ->name('transkrip.index');

        Route::get('/transkrip/print', [TranskripController::class, 'print'])
            ->name('transkrip.print');
    });
