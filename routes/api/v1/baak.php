<?php

use App\Http\Controllers\Api\V1\BaakController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.token', 'api.role:baak,superadmin'])->prefix('baak')->group(function () {
    Route::get('/dashboard', [BaakController::class, 'dashboard'])->name('api.v1.baak.dashboard');
    Route::get('/laporan/summary', [BaakController::class, 'reportSummary'])->name('api.v1.baak.report-summary');
    Route::get('/krs/approvals', [BaakController::class, 'krsApprovals'])->name('api.v1.baak.krs-approvals');
    Route::patch('/krs/{krs}/approve', [BaakController::class, 'approveKrs'])->name('api.v1.baak.krs-approve');
    Route::post('/krs/approvals/batch', [BaakController::class, 'batchApproveKrs'])->name('api.v1.baak.krs-approve-batch');
    Route::get('/laporan/detail', [BaakController::class, 'detailedReports'])->name('api.v1.baak.report-detail');
});
