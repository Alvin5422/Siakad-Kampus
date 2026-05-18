<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    require base_path('routes/api/v1/public.php');
    require base_path('routes/api/v1/auth.php');
    require base_path('routes/api/v1/reference.php');
    require base_path('routes/api/v1/mahasiswa.php');
    require base_path('routes/api/v1/dosen.php');
    require base_path('routes/api/v1/baak.php');
    require base_path('routes/api/v1/superadmin.php');
    require base_path('routes/api/v1/operator_informasi.php');
});
