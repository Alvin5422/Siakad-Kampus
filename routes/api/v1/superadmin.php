<?php

use App\Http\Controllers\Api\V1\SuperadminController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.token', 'api.role:superadmin'])->prefix('superadmin')->group(function () {
    Route::get('/dashboard', [SuperadminController::class, 'dashboard'])->name('api.v1.superadmin.dashboard');
    Route::get('/users/summary', [SuperadminController::class, 'userSummary'])->name('api.v1.superadmin.user-summary');
    Route::get('/users', [SuperadminController::class, 'users'])->name('api.v1.superadmin.users.index');
    Route::patch('/users/{user}/status', [SuperadminController::class, 'updateUserStatus'])->name('api.v1.superadmin.users.status');
    Route::post('/users/{user}/reset-link', [SuperadminController::class, 'sendResetLink'])->name('api.v1.superadmin.users.reset-link');
    Route::get('/backups', [SuperadminController::class, 'backups'])->name('api.v1.superadmin.backups.index');
    Route::post('/backups/logical', [SuperadminController::class, 'createLogicalBackup'])->name('api.v1.superadmin.backups.logical');
});
