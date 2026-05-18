@extends('layouts.superadmin')

@section('title', 'Activity Log User')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Activity Log User</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Audit trail untuk pembuatan akun, perubahan status, reset password, dan relasi profil user.
            </p>
        </div>

        <a href="{{ route('superadmin.users.index') }}" class="rounded-xl bg-slate-100 px-4 py-2 text-center font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
            Kembali ke User
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" action="{{ route('superadmin.users.audits') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-4">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari aksi, admin, atau user..."
                class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
            >

            <select name="action" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Aksi</option>
                @foreach($actions as $action)
                    <option value="{{ $action }}" @selected(request('action') === $action)>{{ \Illuminate\Support\Str::headline($action) }}</option>
                @endforeach
            </select>

            <select name="target_user_id" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua User Terdampak</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" @selected((string) request('target_user_id') === (string) $user->id)>
                        {{ $user->name }} - {{ $user->email }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                    Filter
                </button>
                <a href="{{ route('superadmin.users.audits') }}" class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="space-y-4">
        @forelse($audits as $audit)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                {{ \Illuminate\Support\Str::headline($audit->action) }}
                            </span>
                            <span class="text-xs text-slate-400">{{ $audit->ip_address ?? '-' }}</span>
                        </div>

                        <p class="text-sm text-slate-600 dark:text-slate-300">
                            Admin: <span class="font-semibold text-slate-800 dark:text-white">{{ $audit->admin->name ?? 'Sistem' }}</span>
                            &middot;
                            User: <span class="font-semibold text-slate-800 dark:text-white">{{ $audit->targetUser->name ?? 'User dihapus' }}</span>
                        </p>

                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ $audit->created_at->format('d M Y H:i') }}
                        </p>
                    </div>

                    @if($audit->targetUser)
                        <a href="{{ route('superadmin.users.show', $audit->targetUser) }}" class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                            Detail User
                        </a>
                    @endif
                </div>

                @if($audit->before_data || $audit->after_data)
                    <div class="mt-4 grid grid-cols-1 gap-4 xl:grid-cols-2">
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/50">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Sebelum</p>
                            <pre class="overflow-x-auto text-xs text-slate-600 dark:text-slate-300">{{ json_encode($audit->before_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/50">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Sesudah</p>
                            <pre class="overflow-x-auto text-xs text-slate-600 dark:text-slate-300">{{ json_encode($audit->after_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400">
                Belum ada activity log user yang cocok dengan filter.
            </div>
        @endforelse
    </div>

    <div>
        {{ $audits->links() }}
    </div>
</div>
@endsection
