<?php

use App\Http\Controllers\Api\V1\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.token', 'api.role:mahasiswa'])->prefix('mahasiswa')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('api.v1.mahasiswa.dashboard');
    Route::get('/krs', [MahasiswaController::class, 'krs'])->name('api.v1.mahasiswa.krs');
    Route::get('/khs', [MahasiswaController::class, 'khs'])->name('api.v1.mahasiswa.khs');
    Route::get('/transkrip', [MahasiswaController::class, 'transkrip'])->name('api.v1.mahasiswa.transkrip');
    Route::get('/kelas', [MahasiswaController::class, 'classes'])->name('api.v1.mahasiswa.classes');
    Route::get('/tugas', [MahasiswaController::class, 'tasks'])->name('api.v1.mahasiswa.tasks');
    Route::get('/presensi', [MahasiswaController::class, 'attendance'])->name('api.v1.mahasiswa.attendance');
    Route::post('/presensi', [MahasiswaController::class, 'submitAttendance'])->name('api.v1.mahasiswa.attendance.submit');
    Route::post('/tugas/submit', [MahasiswaController::class, 'submitTask'])->name('api.v1.mahasiswa.tasks.submit');
});
