<?php

use App\Http\Controllers\Api\V1\ReferenceController;
use Illuminate\Support\Facades\Route;

Route::get('/public/overview', [ReferenceController::class, 'publicOverview'])->name('api.v1.public.overview');
