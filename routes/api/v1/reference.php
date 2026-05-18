<?php

use App\Http\Controllers\Api\V1\ReferenceController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.token')->prefix('reference')->group(function () {
    Route::get('/program-studi', [ReferenceController::class, 'programStudi'])->name('api.v1.reference.program-studi');
    Route::get('/tahun-akademik/active', [ReferenceController::class, 'activeTerm'])->name('api.v1.reference.active-term');
    Route::get('/notifications', [ReferenceController::class, 'notifications'])->name('api.v1.reference.notifications');
});
