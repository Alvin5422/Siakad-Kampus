<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\BackupLog;
use App\Support\DatabaseSnapshotService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BackupController extends Controller
{
    private const DEFAULT_TABLES = [
        'users',
        'program_studis',
        'mahasiswas',
        'dosens',
        'tahun_akademiks',
        'mata_kuliahs',
        'kelas_kuliahs',
        'krs',
        'krs_details',
        'nilais',
        'activity_logs',
        'app_settings',
    ];

    public function index(DatabaseSnapshotService $snapshots)
    {
        $backups = BackupLog::with('creator')
            ->latest('generated_at')
            ->paginate(10);

        return view('superadmin.backups.index', [
            'backups' => $backups,
            'supportsFullBackup' => $snapshots->supportsFullBackup(),
            'databaseDriver' => config('database.default'),
            'databaseName' => config('database.connections.' . config('database.default') . '.database'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $label = 'Backup SIAKAD ' . now()->format('Y-m-d H-i-s');
        $tables = collect(self::DEFAULT_TABLES)
            ->filter(fn ($table) => DB::getSchemaBuilder()->hasTable($table))
            ->values()
            ->all();

        $payload = [
            'label' => $label,
            'generated_at' => now()->toIso8601String(),
            'generated_by' => [
                'id' => Auth::id(),
                'name' => Auth::user()?->name,
                'email' => Auth::user()?->email,
            ],
            'tables' => [],
        ];

        foreach ($tables as $table) {
            $payload['tables'][$table] = DB::table($table)->get()->map(fn ($row) => (array) $row)->all();
        }

        $fileName = 'backups/siakad-backup-' . now()->format('Ymd-His') . '.json';
        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        Storage::disk('local')->put($fileName, $json);

        $backup = BackupLog::create([
            'created_by' => Auth::id(),
            'label' => $label,
            'backup_type' => BackupLog::TYPE_LOGICAL,
            'status' => BackupLog::STATUS_READY,
            'file_path' => $fileName,
            'file_size' => strlen((string) $json),
            'tables' => $tables,
            'generated_at' => now(),
        ]);

        activityLog(
            'backup-create',
            'Backup sistem dibuat',
            'Backup logis berhasil dibuat oleh ' . Auth::user()?->name . ' dengan ' . count($tables) . ' tabel.',
            'success'
        );

        return back()->with('success', 'Backup berhasil dibuat dan siap diunduh.');
    }

    public function storeFull(DatabaseSnapshotService $snapshots): RedirectResponse
    {
        if (! $snapshots->supportsFullBackup()) {
            return back()->with('error', 'Backup database penuh saat ini hanya tersedia untuk koneksi MySQL atau MariaDB.');
        }

        $label = 'Backup Database Penuh ' . now()->format('Y-m-d H-i-s');
        $fileName = 'backups/full/siakad-database-' . now()->format('Ymd-His') . '.sql';

        try {
            $fileSize = $snapshots->createFullBackup($fileName);

            BackupLog::create([
                'created_by' => Auth::id(),
                'label' => $label,
                'backup_type' => BackupLog::TYPE_FULL,
                'status' => BackupLog::STATUS_READY,
                'file_path' => $fileName,
                'file_size' => $fileSize,
                'tables' => [],
                'generated_at' => now(),
            ]);

            activityLog(
                'backup-create-full',
                'Backup database penuh dibuat',
                'Backup SQL penuh berhasil dibuat oleh ' . Auth::user()?->name . '.',
                'success'
            );

            return back()->with('success', 'Backup database penuh berhasil dibuat dan siap diunduh.');
        } catch (Throwable $exception) {
            BackupLog::create([
                'created_by' => Auth::id(),
                'label' => $label,
                'backup_type' => BackupLog::TYPE_FULL,
                'status' => BackupLog::STATUS_FAILED,
                'error_message' => $exception->getMessage(),
                'file_path' => null,
                'file_size' => 0,
                'tables' => [],
                'generated_at' => now(),
            ]);

            activityLog(
                'backup-create-full-failed',
                'Backup database penuh gagal',
                'Pembuatan backup SQL penuh gagal: ' . $exception->getMessage(),
                'error'
            );

            return back()->with('error', 'Backup database penuh gagal dibuat: ' . $exception->getMessage());
        }
    }

    public function download(BackupLog $backup)
    {
        abort_unless(Storage::disk('local')->exists($backup->file_path), 404);

        activityLog(
            'backup-download',
            'Backup sistem diunduh',
            'File backup ' . $backup->label . ' diunduh oleh ' . Auth::user()?->name . '.',
            'info'
        );

        return Storage::disk('local')->download($backup->file_path, basename($backup->file_path));
    }

    public function restore(Request $request, BackupLog $backup, DatabaseSnapshotService $snapshots): RedirectResponse
    {
        $validated = $request->validate([
            'confirmation' => ['required', 'in:RESTORE DATABASE'],
        ], [
            'confirmation.in' => 'Ketik RESTORE DATABASE untuk melanjutkan restore database penuh.',
        ]);

        if ($backup->backup_type !== BackupLog::TYPE_FULL) {
            return back()->with('error', 'Hanya backup database penuh yang bisa direstore dari modul ini.');
        }

        if (! Storage::disk('local')->exists((string) $backup->file_path)) {
            return back()->with('error', 'File backup tidak ditemukan. Restore dibatalkan.');
        }

        try {
            $snapshots->restoreFullBackup($backup->file_path);

            $backup->forceFill([
                'status' => BackupLog::STATUS_RESTORED,
                'restored_by' => Auth::id(),
                'restored_at' => now(),
            ])->save();

            activityLog(
                'backup-restore-full',
                'Restore database penuh dijalankan',
                'Restore backup SQL penuh ' . $backup->label . ' dijalankan oleh ' . Auth::user()?->name . '.',
                'warning'
            );

            return back()->with('success', 'Restore database penuh berhasil dijalankan. Pastikan Anda cek data dan login ulang bila perlu.');
        } catch (Throwable $exception) {
            $backup->forceFill([
                'status' => BackupLog::STATUS_FAILED,
                'error_message' => $exception->getMessage(),
            ])->save();

            activityLog(
                'backup-restore-full-failed',
                'Restore database penuh gagal',
                'Restore backup SQL penuh gagal: ' . $exception->getMessage(),
                'error'
            );

            return back()->with('error', 'Restore database penuh gagal: ' . $exception->getMessage());
        }
    }
}
