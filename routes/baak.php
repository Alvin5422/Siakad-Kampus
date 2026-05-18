<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Baak\DashboardController;
use App\Http\Controllers\Baak\KrsController;
use App\Http\Controllers\Baak\NilaiController;
use App\Http\Controllers\Baak\KhsController;
use App\Http\Controllers\Baak\TranskripController;
use App\Http\Controllers\Baak\MahasiswaController;
use App\Http\Controllers\Baak\DosenController;
use App\Http\Controllers\Baak\ProgramStudiController;
use App\Http\Controllers\Baak\MataKuliahController;
use App\Http\Controllers\Baak\KelasKuliahController;
use App\Http\Controllers\Baak\LaporanController;

Route::middleware(['auth', 'role:baak'])
    ->prefix('baak')
    ->name('baak.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/krs', [KrsController::class, 'index'])
            ->name('krs.index');

        Route::get('/krs/{krs}', [KrsController::class, 'show'])
            ->name('krs.show');

        Route::patch('/krs/{krs}/status', [KrsController::class, 'updateStatus'])
            ->name('krs.update-status');

        Route::get('/nilai', [NilaiController::class, 'index'])
            ->name('nilai.index');
        
        Route::get('/khs', [KhsController::class, 'index'])
            ->name('khs.index');

        Route::get('/khs/print', [KhsController::class, 'print'])
            ->name('khs.print');

        Route::get('/transkrip', [TranskripController::class, 'index'])
            ->name('transkrip.index');

        Route::get('/transkrip/print', [TranskripController::class, 'print'])
            ->name('transkrip.print');

        Route::get('/mahasiswa', [MahasiswaController::class, 'index'])
            ->name('mahasiswa.index');

        Route::get('/dosen', [DosenController::class, 'index'])
            ->name('dosen.index');
        
        Route::get('/program-studi', [ProgramStudiController::class, 'index'])
            ->name('program-studi.index');

        Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])
            ->name('mata-kuliah.index');

        Route::get('/kelas-kuliah', [KelasKuliahController::class, 'index'])
            ->name('kelas-kuliah.index');

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/export/{type?}', [LaporanController::class, 'export'])
            ->name('laporan.export');
    });
