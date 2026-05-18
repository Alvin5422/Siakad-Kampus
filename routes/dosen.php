<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dosen\DashboardController;
use App\Http\Controllers\Dosen\KelasController;
use App\Http\Controllers\Dosen\MateriKuliahController;
use App\Http\Controllers\Dosen\TugasKuliahController;
use App\Http\Controllers\Dosen\NilaiController;

Route::middleware(['auth', 'role:dosen'])
    ->prefix('dosen')
    ->name('dosen.')
    ->group(function () {

        Route::get('/dashboard', DashboardController::class)
            ->name('dashboard');

        Route::get('/kelas', [KelasController::class, 'index'])
            ->name('kelas.index');

        Route::get('/kelas/{kelas}/presensi', [KelasController::class, 'presensi'])
            ->name('kelas.presensi');

        Route::post('/kelas/{kelas}/presensi', [KelasController::class, 'storePresensi'])
            ->name('kelas.presensi.store');

        Route::patch('/kelas/{kelas}/presensi/{pertemuan}/status', [KelasController::class, 'updateStatusPresensi'])
            ->name('kelas.presensi.status');

        Route::get('/kelas/{kelas}/materi', [MateriKuliahController::class, 'index'])
            ->name('kelas.materi');

        Route::post('/kelas/{kelas}/materi', [MateriKuliahController::class, 'store'])
            ->name('kelas.materi.store');

        Route::delete('/kelas/{kelas}/materi/{materi}', [MateriKuliahController::class, 'destroy'])
            ->name('kelas.materi.destroy');
            
        Route::get('/kelas/{kelas}/tugas', [TugasKuliahController::class, 'index'])
            ->name('kelas.tugas');

        Route::post('/kelas/{kelas}/tugas', [TugasKuliahController::class, 'store'])
            ->name('kelas.tugas.store');

        Route::delete('/kelas/{kelas}/tugas/{tugas}', [TugasKuliahController::class, 'destroy'])
            ->name('kelas.tugas.destroy');

        Route::get('/kelas/{kelas}/tugas/{tugas}/pengumpulan', [TugasKuliahController::class, 'pengumpulan'])
            ->name('kelas.tugas.pengumpulan');

        Route::patch('/kelas/{kelas}/tugas/{tugas}/pengumpulan/{pengumpulan}/nilai', [TugasKuliahController::class, 'nilaiPengumpulan'])
            ->name('kelas.tugas.pengumpulan.nilai');

        Route::get('/kelas/{kelas}/nilai', [NilaiController::class, 'index'])
            ->name('kelas.nilai');

        Route::post('/kelas/{kelas}/nilai', [NilaiController::class, 'store'])
            ->name('kelas.nilai.store');
            
        Route::get('/nilai', [NilaiController::class, 'dashboard'])
            ->name('nilai.index');
    });