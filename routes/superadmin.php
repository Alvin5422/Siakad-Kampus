<?php

use App\Http\Controllers\Superadmin\DashboardController;
use App\Http\Controllers\Superadmin\ActivityLogController;
use App\Http\Controllers\Superadmin\ApiDocController;
use App\Http\Controllers\Superadmin\BackupController;
use App\Http\Controllers\Superadmin\DosenController;
use App\Http\Controllers\Superadmin\ExecutiveReportController;
use App\Http\Controllers\Superadmin\KelasKuliahController;
use App\Http\Controllers\Superadmin\KhsController;
use App\Http\Controllers\Superadmin\KrsController;
use App\Http\Controllers\Superadmin\MahasiswaController;
use App\Http\Controllers\Superadmin\MataKuliahController;
use App\Http\Controllers\Superadmin\NilaiController;
use App\Http\Controllers\Superadmin\ProgramStudiController;
use App\Http\Controllers\Superadmin\RolePermissionController;
use App\Http\Controllers\Superadmin\SettingController;
use App\Http\Controllers\Superadmin\TahunAkademikController;
use App\Http\Controllers\Superadmin\TranskripController;
use App\Http\Controllers\Superadmin\UserManagementController;
use App\Http\Controllers\Superadmin\YudisiumController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)
            ->name('dashboard');
        Route::get('/executive-report', [ExecutiveReportController::class, 'index'])
            ->name('executive-report.index');

        Route::get('/users/export', [UserManagementController::class, 'export'])
            ->name('users.export');

        Route::get('/users/audits', [UserManagementController::class, 'audits'])
            ->name('users.audits');

        Route::post('/users/bulk-action', [UserManagementController::class, 'bulkAction'])
            ->name('users.bulk-action');

        Route::post('/users/{user}/send-reset-link', [UserManagementController::class, 'sendResetLink'])
            ->name('users.send-reset-link');

        Route::post('/users/{user}/manual-reset-otp', [UserManagementController::class, 'generateManualResetOtp'])
            ->name('users.manual-reset-otp');

        Route::patch('/users/{user}/link-profile', [UserManagementController::class, 'linkProfile'])
            ->name('users.link-profile');

        Route::patch('/users/{user}/unlink-profile', [UserManagementController::class, 'unlinkProfile'])
            ->name('users.unlink-profile');

        Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        Route::patch('/users/{user}/status', [UserManagementController::class, 'updateStatus'])
            ->name('users.update-status');

        Route::resource('users', UserManagementController::class)
            ->except(['destroy']);

        Route::resource('program-studi', ProgramStudiController::class)
            ->except(['create', 'show', 'edit']);
        Route::patch('/program-studi/{id}/restore', [ProgramStudiController::class, 'restore'])
            ->name('program-studi.restore');

        Route::post('/mahasiswa/import', [MahasiswaController::class, 'import'])
            ->name('mahasiswa.import');

        Route::get('/mahasiswa/template/{format}', function (string $format) {
            $allowed = ['csv', 'xlsx'];
            abort_unless(in_array($format, $allowed, true), 404);

            $path = base_path('docs/templates/import_mahasiswa_template.' . $format);
            abort_unless(File::exists($path), 404);

            return response()->download($path);
        })->name('mahasiswa.template');

        Route::post('/mahasiswa/{mahasiswa}/generate-account', [MahasiswaController::class, 'generateAccount'])
            ->name('mahasiswa.generate-account');
        Route::patch('/mahasiswa/{mahasiswa}/restore', [MahasiswaController::class, 'restore'])
            ->name('mahasiswa.restore');

        Route::resource('mahasiswa', MahasiswaController::class)
            ->except(['create', 'show', 'edit']);

        Route::post('/dosen/import', [DosenController::class, 'import'])
            ->name('dosen.import');

        Route::get('/dosen/template/{format}', function (string $format) {
            $allowed = ['csv', 'xlsx'];
            abort_unless(in_array($format, $allowed, true), 404);

            $path = base_path('docs/templates/import_dosen_template.' . $format);
            abort_unless(File::exists($path), 404);

            return response()->download($path);
        })->name('dosen.template');

        Route::post('/dosen/{dosen}/generate-account', [DosenController::class, 'generateAccount'])
            ->name('dosen.generate-account');
        Route::patch('/dosen/{dosen}/restore', [DosenController::class, 'restore'])
            ->name('dosen.restore');

        Route::resource('dosen', DosenController::class)
            ->except(['create', 'show', 'edit']);

        Route::resource('tahun-akademik', TahunAkademikController::class)
            ->except(['create', 'show', 'edit']);
        Route::patch('/tahun-akademik/{id}/restore', [TahunAkademikController::class, 'restore'])
            ->name('tahun-akademik.restore');

        Route::patch('/tahun-akademik/{tahun_akademik}/activate', [TahunAkademikController::class, 'activate'])
            ->name('tahun-akademik.activate');

        Route::resource('mata-kuliah', MataKuliahController::class)
            ->except(['create', 'show', 'edit']);
        Route::patch('/mata-kuliah/{id}/restore', [MataKuliahController::class, 'restore'])
            ->name('mata-kuliah.restore');

        Route::resource('kelas-kuliah', KelasKuliahController::class)
            ->except(['create', 'show', 'edit']);
        Route::patch('/kelas-kuliah/{id}/restore', [KelasKuliahController::class, 'restore'])
            ->name('kelas-kuliah.restore');

        Route::get('/krs', [KrsController::class, 'index'])
            ->name('krs.index');

        Route::post('/krs', [KrsController::class, 'store'])
            ->name('krs.store');

        Route::patch('/krs/{krs}/status', [KrsController::class, 'updateStatus'])
            ->name('krs.update-status');

        Route::delete('/krs/{krs}', [KrsController::class, 'destroy'])
            ->name('krs.destroy');

        Route::get('/nilai', [NilaiController::class, 'index'])
            ->name('nilai.index');

        Route::post('/nilai/{krs_detail}', [NilaiController::class, 'storeOrUpdate'])
            ->name('nilai.store-or-update');

        Route::get('/khs', [KhsController::class, 'index'])
            ->name('khs.index');

        Route::get('/khs/print', [KhsController::class, 'print'])
            ->name('khs.print');

        Route::get('/transkrip', [TranskripController::class, 'index'])
            ->name('transkrip.index');

        Route::get('/transkrip/print', [TranskripController::class, 'print'])
            ->name('transkrip.print');

        Route::get('/yudisium', [YudisiumController::class, 'index'])
            ->name('yudisium.index');
        Route::patch('/yudisium/{mahasiswa}', [YudisiumController::class, 'update'])
            ->name('yudisium.update');
        Route::post('/yudisium/periods', [YudisiumController::class, 'storePeriod'])
            ->name('yudisium.periods.store');
        Route::patch('/yudisium/periods/{period}', [YudisiumController::class, 'updatePeriod'])
            ->name('yudisium.periods.update');
        Route::patch('/yudisium/records/{record}/period', [YudisiumController::class, 'assignPeriod'])
            ->name('yudisium.records.assign-period');
        Route::get('/yudisium/print', [YudisiumController::class, 'print'])
            ->name('yudisium.print');

        Route::get('/activity-log', [ActivityLogController::class, 'index'])
            ->name('activity-log.index');

        Route::get('/backups', [BackupController::class, 'index'])
            ->name('backups.index');
        Route::post('/backups', [BackupController::class, 'store'])
            ->name('backups.store');
        Route::post('/backups/full', [BackupController::class, 'storeFull'])
            ->name('backups.store-full');
        Route::get('/backups/{backup}/download', [BackupController::class, 'download'])
            ->name('backups.download');
        Route::post('/backups/{backup}/restore', [BackupController::class, 'restore'])
            ->name('backups.restore');

        Route::get('/roles', [RolePermissionController::class, 'index'])
            ->name('roles.index');

        Route::patch('/roles/{role}', [RolePermissionController::class, 'update'])
            ->name('roles.update');

        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::patch('/settings', [SettingController::class, 'update'])
            ->name('settings.update');

        Route::get('/api-docs', [ApiDocController::class, 'index'])
            ->name('api-docs.index');
        Route::get('/api-docs/spec/{format}', [ApiDocController::class, 'spec'])
            ->name('api-docs.spec');
        Route::get('/api-docs/assets/{asset}', [ApiDocController::class, 'asset'])
            ->name('api-docs.asset');
    });
