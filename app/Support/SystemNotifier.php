<?php

namespace App\Support;

use App\Models\KelasKuliah;
use App\Models\Mahasiswa;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Support\Collection;

class SystemNotifier
{
    public static function notifyUser(int $userId, string $title, string $message, string $level = 'info', ?string $actionUrl = null, array $meta = []): void
    {
        SystemNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'level' => $level,
            'action_url' => $actionUrl,
            'meta' => $meta,
        ]);
    }

    public static function notifyUsers(iterable $userIds, string $title, string $message, string $level = 'info', ?string $actionUrl = null, array $meta = []): void
    {
        collect($userIds)
            ->filter()
            ->unique()
            ->each(fn ($userId) => self::notifyUser((int) $userId, $title, $message, $level, $actionUrl, $meta));
    }

    public static function notifyKrsApprovers(string $title, string $message, ?string $actionUrl = null, array $meta = []): void
    {
        $role = AcademicWorkflow::krsApprovalRole();

        $users = match ($role) {
            'superadmin' => User::role('superadmin')->get(),
            'baak_superadmin' => User::query()
                ->whereHas('roles', fn ($query) => $query->whereIn('name', ['baak', 'superadmin']))
                ->get(),
            default => User::role('baak')->get(),
        };

        self::notifyUsers($users->pluck('id'), $title, $message, 'info', $actionUrl, $meta);
    }

    public static function notifyRoles(string|array $roles, string $title, string $message, string $level = 'info', ?string $actionUrl = null, array $meta = []): void
    {
        $roles = collect((array) $roles)
            ->filter()
            ->values();

        if ($roles->isEmpty()) {
            return;
        }

        $userIds = User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', $roles->all()))
            ->pluck('id');

        self::notifyUsers($userIds, $title, $message, $level, $actionUrl, $meta);
    }

    public static function notifyClassParticipants(KelasKuliah $kelas, string $title, string $message, string $level = 'info', ?string $actionUrl = null, array $meta = []): void
    {
        $kelas->loadMissing('details.krs.mahasiswa.user');

        $userIds = $kelas->details
            ->filter(fn ($detail) => $detail->krs && $detail->krs->status === 'disetujui')
            ->map(fn ($detail) => $detail->krs?->mahasiswa?->user_id)
            ->filter()
            ->unique()
            ->values();

        self::notifyUsers($userIds, $title, $message, $level, $actionUrl, $meta);
    }

    public static function notifyClassLecturer(KelasKuliah $kelas, string $title, string $message, string $level = 'info', ?string $actionUrl = null, array $meta = []): void
    {
        $kelas->loadMissing('dosen.user');

        $userId = $kelas->dosen?->user_id;

        if ($userId) {
            self::notifyUser($userId, $title, $message, $level, $actionUrl, $meta);
        }
    }

    public static function notifyMahasiswa(Mahasiswa $mahasiswa, string $title, string $message, string $level = 'info', ?string $actionUrl = null, array $meta = []): void
    {
        if ($mahasiswa->user_id) {
            self::notifyUser($mahasiswa->user_id, $title, $message, $level, $actionUrl, $meta);
        }
    }
}
