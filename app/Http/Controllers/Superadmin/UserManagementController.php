<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Models\UserAudit;
use App\Support\OtpService;
use App\Support\SystemNotifier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    private const ROLES = ['superadmin', 'baak', 'dosen', 'mahasiswa'];
    private const BULK_ACTIONS = [
        'activate',
        'deactivate',
        'mark_pending',
        'suspend',
        'change_role',
        'send_reset_link',
    ];

    public function index(Request $request): View
    {
        $tab = $request->string('tab')->value() ?: 'all';

        $users = $this->filteredUsers($request, $tab)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => User::count(),
            'active' => User::where('is_active', true)->where('status', User::STATUS_ACTIVE)->count(),
            'inactive' => User::where(function ($query) {
                $query->where('is_active', false)
                    ->orWhere('status', User::STATUS_INACTIVE);
            })->count(),
            'pending' => User::where('status', User::STATUS_PENDING)->count(),
            'suspended' => User::where('status', User::STATUS_SUSPENDED)->count(),
            'unlinked' => $this->unlinkedUsersQuery()->count(),
        ];

        $filters = [
            'search' => $request->string('search')->value(),
            'role' => $request->string('role')->value(),
            'status' => $request->string('status')->value(),
            'login_state' => $request->string('login_state')->value(),
            'link_state' => $request->string('link_state')->value(),
        ];

        $summary = [
            'total' => $counts['all'],
            'active' => $counts['active'],
            'inactive' => $counts['inactive'],
            'pending' => $counts['pending'],
            'suspended' => $counts['suspended'],
            'never_logged_in' => User::whereNull('last_login_at')->count(),
            'unlinked' => $counts['unlinked'],
        ];

        return view('superadmin.users.index', [
            'users' => $users,
            'tab' => $tab,
            'counts' => $counts,
            'summary' => $summary,
            'filters' => $filters,
            'roles' => self::ROLES,
            'statuses' => $this->statuses(),
        ]);
    }

    public function create(): View
    {
        return view('superadmin.users.create', $this->formData(new User()));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        $user = DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'is_active' => $validated['status'] === User::STATUS_ACTIVE,
                'status' => $validated['status'],
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);

            $this->ensureRoleExists($validated['role']);
            $user->syncRoles([$validated['role']]);
            $this->syncProfileRelations($user, $validated);

            $freshUser = $user->fresh(['roles', 'mahasiswa', 'dosen']);
            $this->writeAudit($user, 'create', null, $this->snapshot($freshUser), $request);

            activityLog(
                'user-add',
                'User ' . $user->name . ' ditambahkan',
                'Akun dibuat oleh ' . Auth::user()?->name,
                'success'
            );

            SystemNotifier::notifyUser(
                $user->id,
                'Akun SIAKAD Dibuat',
                'Akun Anda telah dibuat oleh superadmin. Silakan cek profil dan status akun Anda.',
                'success',
                route('profile.edit'),
                ['scope' => 'user_created']
            );

            return $user;
        });

        return redirect()
            ->route('superadmin.users.show', $user)
            ->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user): View
    {
        $user->load(['roles', 'mahasiswa.programStudi', 'dosen.programStudi']);

        $audits = $user->audits()
            ->with('admin')
            ->latest()
            ->paginate(10);

        $availableMahasiswa = collect();
        $availableDosen = collect();

        if ($user->primary_role === 'mahasiswa' && ! $user->mahasiswa) {
            $availableMahasiswa = Mahasiswa::with('programStudi')
                ->whereNull('user_id')
                ->orderBy('nama')
                ->get();
        }

        if ($user->primary_role === 'dosen' && ! $user->dosen) {
            $availableDosen = Dosen::with('programStudi')
                ->whereNull('user_id')
                ->orderBy('nama')
                ->get();
        }

        return view('superadmin.users.show', [
            'user' => $user,
            'audits' => $audits,
            'canToggleStatus' => $this->canMutateStatus($user),
            'canChangeRole' => $this->canChangeRole($user),
            'availableMahasiswa' => $availableMahasiswa,
            'availableDosen' => $availableDosen,
        ]);
    }

    public function edit(User $user): View
    {
        return view('superadmin.users.edit', $this->formData($user));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $before = $this->snapshot($user->load(['roles', 'mahasiswa', 'dosen']));
        $validated = $this->validateUser($request, $user);

        DB::transaction(function () use ($user, $validated, $before, $request) {
            $this->guardCriticalChanges($user, $validated);

            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_active' => $validated['status'] === User::STATUS_ACTIVE,
                'status' => $validated['status'],
                'admin_notes' => $validated['admin_notes'] ?? null,
            ]);

            if (! empty($validated['password'])) {
                $user->update([
                    'password' => $validated['password'],
                ]);
            }

            $this->ensureRoleExists($validated['role']);
            $user->syncRoles([$validated['role']]);
            $this->syncProfileRelations($user, $validated);

            $freshUser = $user->fresh(['roles', 'mahasiswa', 'dosen']);
            $this->writeAudit($user, 'update', $before, $this->snapshot($freshUser), $request);

            activityLog(
                'user-edit',
                'User ' . $user->name . ' diperbarui',
                'Akun diperbarui oleh ' . Auth::user()?->name,
                'info'
            );

            SystemNotifier::notifyUser(
                $user->id,
                'Profil Akun Diperbarui',
                'Informasi akun Anda baru saja diperbarui oleh superadmin.',
                'info',
                route('profile.edit'),
                ['scope' => 'user_updated']
            );
        });

        return redirect()
            ->route('superadmin.users.show', $user)
            ->with('success', 'User berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        abort_unless($this->canMutateStatus($user), 422, 'User ini tidak dapat diubah statusnya.');

        $before = $this->snapshot($user->load(['roles', 'mahasiswa', 'dosen']));

        DB::transaction(function () use ($user, $request, $before) {
            $nextStatus = $user->status === User::STATUS_ACTIVE
                ? User::STATUS_INACTIVE
                : User::STATUS_ACTIVE;

            $user->update([
                'status' => $nextStatus,
                'is_active' => $nextStatus === User::STATUS_ACTIVE,
            ]);

            $action = $nextStatus === User::STATUS_ACTIVE ? 'activate' : 'disable';
            $freshUser = $user->fresh(['roles', 'mahasiswa', 'dosen']);
            $this->writeAudit($user, $action, $before, $this->snapshot($freshUser), $request);

            activityLog(
                $nextStatus === User::STATUS_ACTIVE ? 'user-activate' : 'user-disable',
                'Status user ' . $user->name . ' diperbarui',
                'Status akun diubah oleh ' . Auth::user()?->name,
                $nextStatus === User::STATUS_ACTIVE ? 'success' : 'warning'
            );

            SystemNotifier::notifyUser(
                $user->id,
                'Status Akun Diperbarui',
                'Status akun Anda sekarang adalah ' . ucfirst($nextStatus) . '.',
                $nextStatus === User::STATUS_ACTIVE ? 'success' : 'warning',
                route('profile.edit'),
                ['scope' => 'user_status_toggle']
            );
        });

        return back()->with('success', 'Status user berhasil diperbarui.');
    }

    public function sendResetLink(Request $request, User $user): RedirectResponse
    {
        $status = Password::sendResetLink(['email' => $user->email]);

        if ($status !== Password::RESET_LINK_SENT) {
            return back()->with('error', 'Link reset password gagal dikirim.');
        }

        $this->writeAudit($user, 'send_reset_link', null, ['email' => $user->email], $request);

        activityLog(
            'user-reset',
            'Link reset password dikirim',
            'Link reset untuk ' . $user->email . ' dikirim oleh ' . Auth::user()?->name,
            'info'
        );

        SystemNotifier::notifyUser(
            $user->id,
            'Link Reset Password Dikirim',
            'Superadmin baru saja mengirimkan link reset password ke email akun Anda.',
            'info',
            route('profile.edit'),
            ['scope' => 'password_reset_link']
        );

        return back()->with('success', 'Link reset password berhasil dikirim.');
    }

    public function export(Request $request)
    {
        $tab = $request->string('tab')->value() ?: 'all';
        $users = $this->filteredUsers($request, $tab)->get();
        $filename = 'users-export-' . now()->format('Ymd-His') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), 'users-xlsx-');

        if ($tempFile === false) {
            abort(500, 'Gagal menyiapkan file export.');
        }

        $rows = [
            ['Nama', 'Email', 'Role', 'Status', 'Relasi Profil', 'Login Terakhir', 'Dibuat Pada'],
        ];

        foreach ($users as $user) {
            $rows[] = [
                $user->name,
                $user->email,
                strtoupper($user->primary_role ?? '-'),
                ucfirst($user->status),
                $user->profile_label,
                $user->last_login_at?->format('d-m-Y H:i') ?? 'Belum pernah',
                $user->created_at?->format('d-m-Y H:i'),
            ];
        }

        $this->buildSimpleXlsx($tempFile, $rows);

        return response()->download(
            $tempFile,
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    public function updateStatus(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys($this->statuses()))],
        ]);

        abort_unless($this->canMutateStatus($user), 422, 'User ini tidak dapat diubah statusnya.');

        $before = $this->snapshot($user->load(['roles', 'mahasiswa', 'dosen']));
        [$isActive, $auditAction] = $this->statusMeta($validated['status']);

        $user->update([
            'status' => $validated['status'],
            'is_active' => $isActive,
        ]);

        $this->writeAudit(
            $user,
            $auditAction,
            $before,
            $this->snapshot($user->fresh(['roles', 'mahasiswa', 'dosen'])),
            $request
        );

        activityLog(
            'user-status-update',
            'Status user ' . $user->name . ' diperbarui',
            'Status akun diubah menjadi ' . $validated['status'] . ' oleh ' . Auth::user()?->name,
            $validated['status'] === User::STATUS_ACTIVE ? 'success' : 'warning'
        );

        SystemNotifier::notifyUser(
            $user->id,
            'Status Akun Diperbarui',
            'Status akun Anda diubah menjadi ' . ucfirst($validated['status']) . ' oleh superadmin.',
            $validated['status'] === User::STATUS_ACTIVE ? 'success' : 'warning',
            route('profile.edit'),
            ['scope' => 'user_status_update']
        );

        return back()->with('success', 'Status user berhasil diperbarui.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(self::BULK_ACTIONS)],
            'selected_role' => ['nullable', Rule::in(self::ROLES)],
            'selected_users' => ['required', 'array', 'min:1'],
            'selected_users.*' => ['integer', 'exists:users,id'],
        ]);

        if ($validated['action'] === 'change_role' && empty($validated['selected_role'])) {
            return back()->withErrors([
                'selected_role' => 'Role tujuan wajib dipilih untuk aksi ubah role.',
            ]);
        }

        $users = User::whereIn('id', $validated['selected_users'])->get();
        $processed = 0;
        $skipped = 0;

        foreach ($users as $user) {
            if ($validated['action'] === 'send_reset_link') {
                Password::sendResetLink(['email' => $user->email]);
                $this->writeAudit($user, 'bulk_send_reset_link', null, ['email' => $user->email], $request);
                SystemNotifier::notifyUser(
                    $user->id,
                    'Link Reset Password Dikirim',
                    'Superadmin mengirim link reset password sebagai bagian dari aksi massal.',
                    'info',
                    route('profile.edit'),
                    ['scope' => 'bulk_password_reset']
                );
                $processed++;
                continue;
            }

            if ($validated['action'] === 'change_role') {
                if (! $this->canChangeRole($user)) {
                    $skipped++;
                    continue;
                }

                $nextRole = $validated['selected_role'];
                $before = $this->snapshot($user->load(['roles', 'mahasiswa', 'dosen']));

                try {
                    $this->guardCriticalChanges($user, [
                        'role' => $nextRole,
                    ]);
                } catch (\Symfony\Component\HttpKernel\Exception\HttpException $exception) {
                    $skipped++;
                    continue;
                }

                $this->ensureRoleExists($nextRole);
                $user->syncRoles([$nextRole]);
                $this->writeAudit(
                    $user,
                    'bulk_change_role',
                    $before,
                    $this->snapshot($user->fresh(['roles', 'mahasiswa', 'dosen'])),
                    $request
                );
                SystemNotifier::notifyUser(
                    $user->id,
                    'Role Akun Diperbarui',
                    'Role akun Anda diubah menjadi ' . strtoupper($nextRole) . ' oleh superadmin.',
                    'warning',
                    route('profile.edit'),
                    ['scope' => 'bulk_role_change']
                );
                $processed++;
                continue;
            }

            $statusChanged = $this->applyBulkStatusAction($user, $validated['action'], $request);

            if ($statusChanged) {
                $processed++;
            } else {
                $skipped++;
            }
        }

        $message = 'Aksi massal selesai. ' . $processed . ' user diproses.';

        if ($skipped > 0) {
            $message .= ' ' . $skipped . ' user dilewati karena proteksi sistem.';
        }

        return back()->with('success', $message);
    }

    public function audits(Request $request): View
    {
        $audits = UserAudit::query()
            ->with(['admin', 'targetUser'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($wrapper) use ($search) {
                    $wrapper->where('action', 'like', '%' . $search . '%')
                        ->orWhereHas('admin', function ($adminQuery) use ($search) {
                            $adminQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('targetUser', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($request->filled('action'), fn ($query) => $query->where('action', $request->action))
            ->when($request->filled('target_user_id'), fn ($query) => $query->where('target_user_id', $request->target_user_id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('superadmin.users.audits', [
            'audits' => $audits,
            'actions' => UserAudit::query()->select('action')->distinct()->orderBy('action')->pluck('action'),
            'users' => User::query()->select('id', 'name', 'email')->orderBy('name')->get(),
        ]);
    }

    public function linkProfile(Request $request, User $user): RedirectResponse
    {
        $role = $user->primary_role;

        if (! in_array($role, ['mahasiswa', 'dosen'], true)) {
            return back()->with('error', 'User ini bukan mahasiswa atau dosen.');
        }

        $validated = $request->validate([
            'profile_id' => ['required', 'integer'],
        ]);

        DB::transaction(function () use ($user, $role, $validated, $request) {
            if ($role === 'mahasiswa') {
                abort_if($user->mahasiswa, 422, 'User ini sudah terhubung ke mahasiswa.');

                $profile = Mahasiswa::whereNull('user_id')->findOrFail($validated['profile_id']);
                $before = $profile->toArray();
                $profile->update(['user_id' => $user->id]);

                $this->writeAudit($user, 'link_mahasiswa_profile', $before, $profile->fresh()->toArray(), $request);
                SystemNotifier::notifyUser(
                    $user->id,
                    'Profil Mahasiswa Terhubung',
                    'Akun Anda sekarang sudah terhubung dengan profil mahasiswa di sistem akademik.',
                    'success',
                    route('profile.edit'),
                    ['scope' => 'profile_linked', 'profile_type' => 'mahasiswa']
                );
            }

            if ($role === 'dosen') {
                abort_if($user->dosen, 422, 'User ini sudah terhubung ke dosen.');

                $profile = Dosen::whereNull('user_id')->findOrFail($validated['profile_id']);
                $before = $profile->toArray();
                $profile->update(['user_id' => $user->id]);

                $this->writeAudit($user, 'link_dosen_profile', $before, $profile->fresh()->toArray(), $request);
                SystemNotifier::notifyUser(
                    $user->id,
                    'Profil Dosen Terhubung',
                    'Akun Anda sekarang sudah terhubung dengan profil dosen di sistem akademik.',
                    'success',
                    route('profile.edit'),
                    ['scope' => 'profile_linked', 'profile_type' => 'dosen']
                );
            }
        });

        return back()->with('success', 'Profil berhasil dihubungkan.');
    }

    public function unlinkProfile(Request $request, User $user): RedirectResponse
    {
        DB::transaction(function () use ($user, $request) {
            if ($user->primary_role === 'mahasiswa' && $user->mahasiswa) {
                $profile = $user->mahasiswa;
                $before = $profile->toArray();
                $profile->update(['user_id' => null]);

                $this->writeAudit($user, 'unlink_mahasiswa_profile', $before, $profile->fresh()->toArray(), $request);
                SystemNotifier::notifyUser(
                    $user->id,
                    'Relasi Profil Mahasiswa Dilepas',
                    'Akun Anda tidak lagi terhubung dengan profil mahasiswa di sistem akademik.',
                    'warning',
                    route('profile.edit'),
                    ['scope' => 'profile_unlinked', 'profile_type' => 'mahasiswa']
                );
            }

            if ($user->primary_role === 'dosen' && $user->dosen) {
                $profile = $user->dosen;
                $before = $profile->toArray();
                $profile->update(['user_id' => null]);

                $this->writeAudit($user, 'unlink_dosen_profile', $before, $profile->fresh()->toArray(), $request);
                SystemNotifier::notifyUser(
                    $user->id,
                    'Relasi Profil Dosen Dilepas',
                    'Akun Anda tidak lagi terhubung dengan profil dosen di sistem akademik.',
                    'warning',
                    route('profile.edit'),
                    ['scope' => 'profile_unlinked', 'profile_type' => 'dosen']
                );
            }
        });

        return back()->with('success', 'Relasi profil berhasil dilepas.');
    }

    public function generateManualResetOtp(Request $request, User $user, OtpService $otpService): RedirectResponse
    {
        [, $code] = $otpService->issue(
            $user,
            'password_reset_admin',
            'admin',
            'manual-admin',
            [
                'generated_by' => Auth::id(),
                'generated_at' => now()->toDateTimeString(),
            ],
            15
        );

        $this->writeAudit($user, 'generate_manual_reset_otp', null, ['manual_otp_generated' => true], $request);

        activityLog(
            'user-manual-reset-otp',
            'OTP reset manual dibuat',
            'OTP reset manual untuk ' . $user->email . ' dibuat oleh ' . Auth::user()?->name,
            'warning'
        );

        return back()
            ->with('success', 'OTP reset manual berhasil dibuat. Berikan kode ini hanya setelah verifikasi identitas pengguna.')
            ->with('manual_reset_otp', $code);
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        $userId = $user?->id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($userId)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(self::ROLES)],
            'status' => ['required', Rule::in(array_keys($this->statuses()))],
            'mahasiswa_id' => ['nullable', 'exists:mahasiswas,id'],
            'dosen_id' => ['nullable', 'exists:dosens,id'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        // Abaikan field relasi yang tidak relevan jika masih ikut terkirim dari form.
        if (($validated['role'] ?? null) !== 'mahasiswa') {
            $validated['mahasiswa_id'] = null;
        }

        if (($validated['role'] ?? null) !== 'dosen') {
            $validated['dosen_id'] = null;
        }

        return $validated;
    }

    private function formData(User $user): array
    {
        return [
            'user' => $user->loadMissing(['roles', 'mahasiswa', 'dosen']),
            'roles' => self::ROLES,
            'statuses' => $this->statuses(),
            'mahasiswas' => Mahasiswa::with('programStudi')->orderBy('nama')->get(),
            'dosens' => Dosen::with('programStudi')->orderBy('nama')->get(),
        ];
    }

    private function statuses(): array
    {
        return [
            User::STATUS_ACTIVE => 'Aktif',
            User::STATUS_INACTIVE => 'Nonaktif',
            User::STATUS_PENDING => 'Pending',
            User::STATUS_SUSPENDED => 'Suspended',
        ];
    }

    private function syncProfileRelations(User $user, array $validated): void
    {
        if (! empty($validated['mahasiswa_id']) && $validated['role'] !== 'mahasiswa') {
            throw ValidationException::withMessages([
                'mahasiswa_id' => 'Hanya user role mahasiswa yang boleh dihubungkan ke profil mahasiswa.',
            ]);
        }

        if (! empty($validated['dosen_id']) && $validated['role'] !== 'dosen') {
            throw ValidationException::withMessages([
                'dosen_id' => 'Hanya user role dosen yang boleh dihubungkan ke profil dosen.',
            ]);
        }

        $targetMahasiswa = null;
        $targetDosen = null;

        if (! empty($validated['mahasiswa_id'])) {
            $targetMahasiswa = Mahasiswa::findOrFail($validated['mahasiswa_id']);

            if ($targetMahasiswa->user_id !== null && (int) $targetMahasiswa->user_id !== (int) $user->id) {
                throw ValidationException::withMessages([
                    'mahasiswa_id' => 'Profil mahasiswa ini sudah terhubung ke akun lain.',
                ]);
            }
        }

        if (! empty($validated['dosen_id'])) {
            $targetDosen = Dosen::findOrFail($validated['dosen_id']);

            if ($targetDosen->user_id !== null && (int) $targetDosen->user_id !== (int) $user->id) {
                throw ValidationException::withMessages([
                    'dosen_id' => 'Profil dosen ini sudah terhubung ke akun lain.',
                ]);
            }
        }

        if ($validated['role'] !== 'mahasiswa' || empty($validated['mahasiswa_id'])) {
            Mahasiswa::where('user_id', $user->id)->update(['user_id' => null]);
        }

        if ($validated['role'] !== 'dosen' || empty($validated['dosen_id'])) {
            Dosen::where('user_id', $user->id)->update(['user_id' => null]);
        }

        if ($targetMahasiswa) {
            Mahasiswa::where('user_id', $user->id)
                ->whereKeyNot($targetMahasiswa->id)
                ->update(['user_id' => null]);

            $targetMahasiswa->update(['user_id' => $user->id]);
        }

        if ($targetDosen) {
            Dosen::where('user_id', $user->id)
                ->whereKeyNot($targetDosen->id)
                ->update(['user_id' => null]);

            $targetDosen->update(['user_id' => $user->id]);
        }
    }

    private function guardCriticalChanges(User $user, array $validated): void
    {
        if ($user->id === Auth::id() && $validated['role'] !== 'superadmin') {
            abort(422, 'Anda tidak dapat menurunkan role akun Anda sendiri dari superadmin.');
        }

        if (
            $user->hasRole('superadmin')
            && $validated['role'] !== 'superadmin'
            && User::role('superadmin')->where('id', '!=', $user->id)->where('status', User::STATUS_ACTIVE)->count() === 0
        ) {
            abort(422, 'Sistem harus memiliki minimal satu superadmin aktif.');
        }
    }

    private function canMutateStatus(User $user): bool
    {
        if ($user->id === Auth::id()) {
            return false;
        }

        if (
            $user->hasRole('superadmin')
            && User::role('superadmin')->where('id', '!=', $user->id)->where('status', User::STATUS_ACTIVE)->count() === 0
        ) {
            return false;
        }

        return true;
    }

    private function canChangeRole(User $user): bool
    {
        return $this->canMutateStatus($user);
    }

    private function snapshot(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->primary_role,
            'status' => $user->status,
            'is_active' => $user->is_active,
            'mahasiswa_id' => $user->mahasiswa?->id,
            'dosen_id' => $user->dosen?->id,
            'admin_notes' => $user->admin_notes,
            'last_login_at' => optional($user->last_login_at)?->toDateTimeString(),
        ];
    }

    private function writeAudit(User $targetUser, string $action, ?array $before, ?array $after, Request $request): void
    {
        UserAudit::create([
            'admin_user_id' => Auth::id(),
            'target_user_id' => $targetUser->id,
            'action' => $action,
            'ip_address' => $request->ip(),
            'before_data' => $before,
            'after_data' => $after,
        ]);
    }

    private function filteredUsers(Request $request, string $tab = 'all'): Builder
    {
        return User::query()
            ->with(['roles', 'mahasiswa', 'dosen'])
            ->when($request->string('search')->value(), function ($query, $search) {
                $query->where(function ($wrapper) use ($search) {
                    $wrapper->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhereHas('roles', fn ($roleQuery) => $roleQuery->where('name', 'like', '%' . $search . '%'))
                        ->orWhereHas('mahasiswa', function ($mhsQuery) use ($search) {
                            $mhsQuery->where('nim', 'like', '%' . $search . '%')
                                ->orWhere('nama', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('dosen', function ($dosenQuery) use ($search) {
                            $dosenQuery->where('nidn', 'like', '%' . $search . '%')
                                ->orWhere('nama', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($request->string('role')->value(), fn ($query, $role) => $query->role($role))
            ->when($request->string('status')->value(), fn ($query, $status) => $query->where('status', $status))
            ->when($request->string('login_state')->value() === 'never', fn ($query) => $query->whereNull('last_login_at'))
            ->when($request->string('login_state')->value() === 'logged', fn ($query) => $query->whereNotNull('last_login_at'))
            ->when($request->string('link_state')->value() === 'unlinked', fn ($query) => $this->applyUnlinkedFilter($query))
            ->when($tab === 'active', fn ($query) => $query->where('is_active', true)->where('status', User::STATUS_ACTIVE))
            ->when($tab === 'inactive', fn ($query) => $query->where(function ($sub) {
                $sub->where('is_active', false)
                    ->orWhere('status', User::STATUS_INACTIVE);
            }))
            ->when($tab === 'pending', fn ($query) => $query->where('status', User::STATUS_PENDING))
            ->when($tab === 'suspended', fn ($query) => $query->where('status', User::STATUS_SUSPENDED))
            ->when($tab === 'unlinked', fn ($query) => $this->applyUnlinkedFilter($query));
    }

    private function unlinkedUsersQuery(): Builder
    {
        return $this->applyUnlinkedFilter(User::query());
    }

    private function applyUnlinkedFilter(Builder $query): Builder
    {
        return $query->where(function ($wrapper) {
            $wrapper->where(function ($sub) {
                $sub->whereHas('roles', fn ($roleQuery) => $roleQuery->where('name', 'mahasiswa'))
                    ->whereDoesntHave('mahasiswa');
            })->orWhere(function ($sub) {
                $sub->whereHas('roles', fn ($roleQuery) => $roleQuery->where('name', 'dosen'))
                    ->whereDoesntHave('dosen');
            });
        });
    }

    private function ensureRoleExists(string $role): void
    {
        Role::findOrCreate($role, 'web');
    }

    private function applyBulkStatusAction(User $user, string $action, Request $request): bool
    {
        if (! $this->canMutateStatus($user)) {
            return false;
        }

        $map = [
            'activate' => [User::STATUS_ACTIVE, true, 'bulk_activate'],
            'deactivate' => [User::STATUS_INACTIVE, false, 'bulk_deactivate'],
            'mark_pending' => [User::STATUS_PENDING, false, 'bulk_mark_pending'],
            'suspend' => [User::STATUS_SUSPENDED, false, 'bulk_suspend'],
        ];

        if (! array_key_exists($action, $map)) {
            return false;
        }

        [$status, $isActive, $auditAction] = $map[$action];
        $before = $this->snapshot($user->load(['roles', 'mahasiswa', 'dosen']));

        $user->update([
            'status' => $status,
            'is_active' => $isActive,
        ]);

        $this->writeAudit(
            $user,
            $auditAction,
            $before,
            $this->snapshot($user->fresh(['roles', 'mahasiswa', 'dosen'])),
            $request
        );

        SystemNotifier::notifyUser(
            $user->id,
            'Status Akun Diperbarui',
            'Status akun Anda diubah menjadi ' . ucfirst($status) . ' melalui aksi massal oleh superadmin.',
            $status === User::STATUS_ACTIVE ? 'success' : 'warning',
            route('profile.edit'),
            ['scope' => 'bulk_status_update']
        );

        return true;
    }

    private function statusMeta(string $status): array
    {
        return match ($status) {
            User::STATUS_ACTIVE => [true, 'activate'],
            User::STATUS_INACTIVE => [false, 'disable'],
            User::STATUS_PENDING => [false, 'mark_pending'],
            User::STATUS_SUSPENDED => [false, 'suspend'],
            default => [false, 'update_status'],
        };
    }

    private function buildSimpleXlsx(string $path, array $rows): void
    {
        $sheetRows = '';

        foreach ($rows as $rowIndex => $row) {
            $sheetRows .= '<row r="' . ($rowIndex + 1) . '">';

            foreach (array_values($row) as $columnIndex => $value) {
                $cellReference = $this->excelColumnName($columnIndex + 1) . ($rowIndex + 1);
                $cellType = is_numeric($value) ? 'n' : 'inlineStr';
                $cellValue = is_numeric($value)
                    ? '<v>' . $value . '</v>'
                    : '<is><t>' . $this->escapeXml((string) $value) . '</t></is>';

                $sheetRows .= '<c r="' . $cellReference . '" t="' . $cellType . '">' . $cellValue . '</c>';
            }

            $sheetRows .= '</row>';
        }

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Users" sheetId="1" r:id="rId1"/></sheets></workbook>';

        $worksheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $sheetRows . '</sheetData></worksheet>';

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="1"><font><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="1"><fill><patternFill patternType="none"/></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" '
            . 'ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" '
            . 'ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" '
            . 'ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>'
            . '<Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>'
            . '</Types>';

        $rootRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/extended-properties" Target="docProps/app.xml"/>'
            . '</Relationships>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $coreXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" '
            . 'xmlns:dc="http://purl.org/dc/elements/1.1/" '
            . 'xmlns:dcterms="http://purl.org/dc/terms/" '
            . 'xmlns:dcmitype="http://purl.org/dc/dcmitype/" '
            . 'xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">'
            . '<dc:title>User Export</dc:title>'
            . '<dc:creator>SIAKAD STIKS</dc:creator>'
            . '<cp:lastModifiedBy>SIAKAD STIKS</cp:lastModifiedBy>'
            . '<dcterms:created xsi:type="dcterms:W3CDTF">' . now()->toAtomString() . '</dcterms:created>'
            . '<dcterms:modified xsi:type="dcterms:W3CDTF">' . now()->toAtomString() . '</dcterms:modified>'
            . '</cp:coreProperties>';

        $appXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" '
            . 'xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">'
            . '<Application>SIAKAD STIKS</Application>'
            . '</Properties>';

        $this->writeZipArchive($path, [
            '[Content_Types].xml' => $contentTypesXml,
            '_rels/.rels' => $rootRelsXml,
            'docProps/core.xml' => $coreXml,
            'docProps/app.xml' => $appXml,
            'xl/workbook.xml' => $workbookXml,
            'xl/_rels/workbook.xml.rels' => $workbookRelsXml,
            'xl/styles.xml' => $stylesXml,
            'xl/worksheets/sheet1.xml' => $worksheetXml,
        ]);
    }

    private function excelColumnName(int $index): string
    {
        $name = '';

        while ($index > 0) {
            $index--;
            $name = chr(65 + ($index % 26)) . $name;
            $index = intdiv($index, 26);
        }

        return $name;
    }

    private function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function writeZipArchive(string $path, array $files): void
    {
        $handle = fopen($path, 'wb');

        if ($handle === false) {
            abort(500, 'Gagal menulis file Excel.');
        }

        $centralDirectory = '';
        $offset = 0;
        $fileCount = 0;

        foreach ($files as $name => $content) {
            $content = (string) $content;
            $name = str_replace('\\', '/', $name);
            $crc = crc32($content);
            $compressedData = gzdeflate($content);
            $compressedSize = strlen($compressedData);
            $uncompressedSize = strlen($content);
            $nameLength = strlen($name);

            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034b50,
                20,
                0,
                8,
                0,
                0,
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLength,
                0
            );

            fwrite($handle, $localHeader . $name . $compressedData);

            $centralDirectory .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50,
                20,
                20,
                0,
                8,
                0,
                0,
                $crc,
                $compressedSize,
                $uncompressedSize,
                $nameLength,
                0,
                0,
                0,
                0,
                32,
                $offset
            ) . $name;

            $offset += strlen($localHeader) + $nameLength + $compressedSize;
            $fileCount++;
        }

        $centralDirectorySize = strlen($centralDirectory);

        fwrite($handle, $centralDirectory);
        fwrite($handle, pack(
            'VvvvvVVv',
            0x06054b50,
            0,
            0,
            $fileCount,
            $fileCount,
            $centralDirectorySize,
            $offset,
            0
        ));

        fclose($handle);
    }
}
