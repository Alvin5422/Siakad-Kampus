<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\BackupLogResource;
use App\Http\Resources\Api\V1\SuperadminUserResource;
use App\Models\BackupLog;
use App\Models\User;
use App\Support\Api\ApiResponse;
use App\Support\DatabaseSnapshotService;
use App\Support\SystemNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class SuperadminController extends Controller
{
    use ApiResponse;

    public function dashboard(): JsonResponse
    {
        return $this->success([
            'summary' => [
                'total_user' => User::query()->count(),
                'user_aktif' => User::query()->where('is_active', true)->count(),
                'user_suspended' => User::query()->where('status', User::STATUS_SUSPENDED)->count(),
                'backup_terakhir' => BackupLog::query()->latest('id')->value('label'),
            ],
        ]);
    }

    public function userSummary(): JsonResponse
    {
        return $this->success([
            'roles' => [
                'superadmin' => User::role('superadmin')->count(),
                'baak' => User::role('baak')->count(),
                'dosen' => User::role('dosen')->count(),
                'mahasiswa' => User::role('mahasiswa')->count(),
                'operator_informasi' => User::role('operator_informasi')->count(),
            ],
        ]);
    }

    public function users(Request $request): JsonResponse
    {
        $search = $request->string('search')->value();
        $role = $request->string('role')->value();
        $status = $request->string('status')->value();

        $paginator = User::query()
            ->with(['roles', 'mahasiswa', 'dosen'])
            ->when($search, function ($query, $searchTerm) {
                $query->where(function ($wrapper) use ($searchTerm) {
                    $wrapper->where('name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('email', 'like', '%' . $searchTerm . '%');
                });
            })
            ->when($role, fn ($query, $selectedRole) => $query->role($selectedRole))
            ->when($status, fn ($query, $selectedStatus) => $query->where('status', $selectedStatus))
            ->latest()
            ->paginate($this->perPage($request))
            ->withQueryString();

        return $this->paginated($paginator, fn ($user) => (new SuperadminUserResource($user))->resolve(), $request);
    }

    public function updateUserStatus(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                User::STATUS_ACTIVE,
                User::STATUS_INACTIVE,
                User::STATUS_PENDING,
                User::STATUS_SUSPENDED,
            ])],
        ]);

        $isActive = $validated['status'] === User::STATUS_ACTIVE;

        $user->update([
            'status' => $validated['status'],
            'is_active' => $isActive,
        ]);

        SystemNotifier::notifyUser(
            $user->id,
            'Status Akun Diperbarui',
            'Status akun Anda diubah menjadi ' . ucfirst($validated['status']) . ' oleh superadmin.',
            $validated['status'] === User::STATUS_ACTIVE ? 'success' : 'warning',
            null,
            ['scope' => 'api_user_status_update']
        );

        return $this->success([
            'item' => [
                'id' => $user->id,
                'status' => $user->status,
                'is_active' => $user->is_active,
            ],
        ], 'Status user berhasil diperbarui.');
    }

    public function sendResetLink(User $user): JsonResponse
    {
        $status = Password::sendResetLink(['email' => $user->email]);

        if ($status !== Password::RESET_LINK_SENT) {
            return response()->json([
                'success' => false,
                'message' => 'Link reset password gagal dikirim.',
            ], 422);
        }

        SystemNotifier::notifyUser(
            $user->id,
            'Link Reset Password Dikirim',
            'Superadmin baru saja mengirimkan link reset password ke email akun Anda.',
            'info',
            null,
            ['scope' => 'api_password_reset_link']
        );

        return $this->success([
            'item' => [
                'id' => $user->id,
                'email' => $user->email,
            ],
        ], 'Link reset password berhasil dikirim.');
    }

    public function backups(Request $request, DatabaseSnapshotService $snapshots): JsonResponse
    {
        $status = $request->string('status')->value();
        $type = $request->string('backup_type')->value();

        $paginator = BackupLog::query()
            ->with('creator')
            ->when($status, fn ($query, $value) => $query->where('status', $value))
            ->when($type, fn ($query, $value) => $query->where('backup_type', $value))
            ->latest('generated_at')
            ->paginate($this->perPage($request))
            ->withQueryString();

        $response = $this->paginated($paginator, fn ($backup) => (new BackupLogResource($backup))->resolve(), $request);

        $data = $response->getData(true);
        $data['data']['summary'] = [
            'supports_full_backup' => $snapshots->supportsFullBackup(),
        ];

        return response()->json($data, $response->status());
    }

    public function createLogicalBackup(Request $request): JsonResponse
    {
        $label = 'Backup SIAKAD ' . now()->format('Y-m-d H-i-s');
        $tables = collect([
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
        ])->filter(fn ($table) => DB::getSchemaBuilder()->hasTable($table))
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

        return $this->success([
            'item' => [
                'id' => $backup->id,
                'label' => $backup->label,
                'status' => $backup->status,
                'file_path' => $backup->file_path,
                'generated_at' => $backup->generated_at?->toIso8601String(),
            ],
        ], 'Backup logis berhasil dibuat.', 201);
    }
}
