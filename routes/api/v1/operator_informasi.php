<?php

use App\Http\Controllers\Api\V1\OperatorInformasiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.token', 'api.role:operator_informasi,superadmin'])->prefix('operator-informasi')->group(function () {
    Route::get('/dashboard', [OperatorInformasiController::class, 'dashboard'])->name('api.v1.operator-informasi.dashboard');
});
