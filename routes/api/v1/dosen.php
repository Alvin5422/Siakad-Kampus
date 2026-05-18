<?php

use App\Http\Controllers\Api\V1\DosenController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.token', 'api.role:dosen'])->prefix('dosen')->group(function () {
    Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('api.v1.dosen.dashboard');
    Route::get('/kelas', [DosenController::class, 'classes'])->name('api.v1.dosen.classes');
    Route::get('/materi', [DosenController::class, 'materials'])->name('api.v1.dosen.materials');
    Route::post('/materi', [DosenController::class, 'storeMaterial'])->name('api.v1.dosen.materials.store');
    Route::get('/tugas', [DosenController::class, 'tasks'])->name('api.v1.dosen.tasks');
    Route::post('/tugas', [DosenController::class, 'storeTask'])->name('api.v1.dosen.tasks.store');
    Route::get('/tugas/{tugas}/pengumpulan', [DosenController::class, 'taskSubmissions'])->name('api.v1.dosen.tasks.submissions');
    Route::post('/tugas/{tugas}/pengumpulan/{pengumpulan}/nilai', [DosenController::class, 'gradeTaskSubmission'])->name('api.v1.dosen.tasks.submissions.grade');
    Route::get('/presensi', [DosenController::class, 'attendanceSessions'])->name('api.v1.dosen.attendance');
    Route::post('/presensi/open', [DosenController::class, 'openAttendanceSession'])->name('api.v1.dosen.attendance.open');
    Route::get('/nilai', [DosenController::class, 'grades'])->name('api.v1.dosen.grades');
    Route::post('/nilai', [DosenController::class, 'storeGrades'])->name('api.v1.dosen.grades.store');
});
