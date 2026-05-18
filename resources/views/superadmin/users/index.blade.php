@extends('layouts.superadmin')

@section('title', 'Manajemen User')

@section('content')
<div class="space-y-6">

    @php
        $summary = $summary ?? [
            'total' => $counts['all'] ?? 0,
            'active' => $counts['active'] ?? 0,
            'inactive' => $counts['inactive'] ?? 0,
            'pending' => $counts['pending'] ?? 0,
            'suspended' => $counts['suspended'] ?? 0,
            'unlinked' => $counts['unlinked'] ?? 0,
            'never_logged_in' => 0,
        ];

        $filters = $filters ?? [
            'search' => request('search', ''),
            'role' => request('role', ''),
            'status' => request('status', ''),
            'login_state' => request('login_state', ''),
            'link_state' => request('link_state', ''),
        ];

        $roles = $roles ?? ['superadmin', 'baak', 'dosen', 'mahasiswa'];

        $statuses = $statuses ?? [
            'aktif' => 'Aktif',
            'nonaktif' => 'Nonaktif',
            'pending' => 'Pending',
            'suspended' => 'Suspended',
        ];
    @endphp

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Manajemen User</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Kelola akun login superadmin, BAAK, dosen, dan mahasiswa dari satu tempat.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a
                href="{{ route('superadmin.users.export', request()->query()) }}"
                class="rounded-xl bg-emerald-600 px-4 py-2 text-center font-semibold text-white transition hover:bg-emerald-700"
            >
                Export Excel
            </a>
            <a
                href="{{ route('superadmin.users.create') }}"
                class="rounded-xl bg-blue-600 px-4 py-2 text-center font-semibold text-white transition hover:bg-blue-700"
            >
                Tambah User
            </a>
        </div>
    </div>

    @php
    $tabs = [
        'all' => 'Semua User',
        'active' => 'User Aktif',
        'inactive' => 'User Nonaktif',
        'pending' => 'User Pending',
        'suspended' => 'User Suspended',
        'unlinked' => 'Belum Terhubung',
    ];
@endphp

<div class="bg-white rounded-2xl border border-slate-200 p-2 shadow-sm">
    <div class="flex flex-wrap gap-2">
        @foreach ($tabs as $key => $label)
            <a
                href="{{ route('superadmin.users.index', array_merge(request()->except('page'), ['tab' => $key])) }}"
                class="px-4 py-2 rounded-xl text-sm font-semibold transition
                {{ ($tab ?? 'all') === $key
                    ? 'bg-blue-600 text-white shadow'
                    : 'text-slate-600 hover:bg-slate-100' }}"
            >
                {{ $label }}
                <span class="ml-2 text-xs px-2 py-0.5 rounded-full
                    {{ ($tab ?? 'all') === $key
                        ? 'bg-white/20 text-white'
                        : 'bg-slate-100 text-slate-500' }}">
                    {{ $counts[$key] ?? 0 }}
                </span>
            </a>
        @endforeach

        <a
            href="{{ route('superadmin.users.audits') }}"
            class="ml-auto px-4 py-2 rounded-xl text-sm font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 transition"
        >
            Activity Log User
        </a>
    </div>
</div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total User</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $summary['total'] }}</h2>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">User Aktif</p>
            <h2 class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $summary['active'] }}</h2>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">User Nonaktif</p>
            <h2 class="mt-2 text-3xl font-extrabold text-red-600">{{ $summary['inactive'] }}</h2>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">User Pending</p>
            <h2 class="mt-2 text-3xl font-extrabold text-amber-600">{{ $summary['pending'] }}</h2>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">User Suspended</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-700 dark:text-slate-200">{{ $summary['suspended'] }}</h2>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Belum Pernah Login</p>
            <h2 class="mt-2 text-3xl font-extrabold text-orange-600">{{ $summary['never_logged_in'] }}</h2>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Belum Terhubung</p>
            <h2 class="mt-2 text-3xl font-extrabold text-sky-600">{{ $summary['unlinked'] }}</h2>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" action="{{ route('superadmin.users.index') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-7">
            <input type="hidden" name="tab" value="{{ $tab ?? 'all' }}">
            <input
                type="text"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="Cari nama, email, NIM, NIDN..."
                class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 lg:col-span-2 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
            >

            <select name="role" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}" @selected($filters['role'] === $role)>{{ strtoupper($role) }}</option>
                @endforeach
            </select>

            <select name="status" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Status</option>
                @foreach($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <select name="login_state" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Login</option>
                <option value="never" @selected($filters['login_state'] === 'never')>Belum Pernah Login</option>
                <option value="logged" @selected($filters['login_state'] === 'logged')>Sudah Pernah Login</option>
            </select>

            <select name="link_state" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Relasi</option>
                <option value="unlinked" @selected($filters['link_state'] === 'unlinked')>Belum Terhubung</option>
            </select>

            <div class="flex gap-2">
                <button
                    type="submit"
                    class="flex-1 rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700"
                >
                    Filter
                </button>
                <a
                    href="{{ route('superadmin.users.index', ['tab' => $tab ?? 'all']) }}"
                    class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>

    <form method="POST" action="{{ route('superadmin.users.bulk-action') }}" class="space-y-4">
        @csrf

        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-3">
                <select
                    name="action"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    required
                >
                    <option value="">Aksi Massal</option>
                    <option value="activate">Aktifkan Akun</option>
                    <option value="deactivate">Nonaktifkan Akun</option>
                    <option value="mark_pending">Ubah ke Pending</option>
                    <option value="suspend">Suspend Akun</option>
                    <option value="change_role">Ubah Role</option>
                    <option value="send_reset_link">Kirim Reset Password</option>
                </select>

                <select
                    name="selected_role"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
                    <option value="">Role Tujuan</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}">{{ strtoupper($role) }}</option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="rounded-xl bg-slate-900 px-4 py-2 font-semibold text-white transition hover:bg-slate-700 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white"
                >
                    Proses
                </button>
            </div>

            <p class="text-sm text-slate-500 dark:text-slate-400">
                Pilih user pada tabel di bawah untuk menjalankan aksi massal. Untuk ubah role, pilih juga role tujuan.
            </p>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-left text-slate-500 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-3">
                            <input type="checkbox" onclick="document.querySelectorAll('.user-selector').forEach(el => el.checked = this.checked)">
                        </th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Terhubung ke Profil</th>
                        <th class="px-4 py-3">Login Terakhir</th>
                        <th class="px-4 py-3">Dibuat Pada</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="border-b border-slate-100 align-top transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/60">
                            <td class="px-4 py-4">
                                <input type="checkbox" class="user-selector" name="selected_users[]" value="{{ $user->id }}">
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-800 dark:text-white">{{ $user->name }}</div>
                                @if($user->admin_notes)
                                    <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        {{ \Illuminate\Support\Str::limit($user->admin_notes, 60) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-slate-600 dark:text-slate-300">{{ $user->email }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                    {{ strtoupper($user->primary_role ?? '-') }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    @if($user->status === 'aktif') bg-emerald-100 text-emerald-700
                                    @elseif($user->status === 'nonaktif') bg-red-100 text-red-700
                                    @elseif($user->status === 'pending') bg-amber-100 text-amber-700
                                    @else bg-slate-100 text-slate-700 @endif">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-slate-600 dark:text-slate-300 space-y-1">
                            {{-- Label lama --}}
                            <div>{{ $user->profile_label }}</div>

                            {{-- BADGE STATUS RELASI --}}
                            @if($user->primary_role === 'mahasiswa' && !$user->mahasiswa)
                                <span class="inline-block px-2 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">
                                    Belum Terhubung
                                </span>
                            @elseif($user->primary_role === 'dosen' && !$user->dosen)
                                <span class="inline-block px-2 py-1 text-xs font-semibold bg-red-100 text-red-700 rounded-full">
                                    Belum Terhubung
                                </span>
                            @elseif(
                                ($user->primary_role === 'mahasiswa' && $user->mahasiswa) ||
                                ($user->primary_role === 'dosen' && $user->dosen)
                            )
                                <span class="inline-block px-2 py-1 text-xs font-semibold bg-emerald-100 text-emerald-700 rounded-full">
                                    Terhubung
                                </span>
                            @endif

                        </td>
                            <td class="px-4 py-4 text-slate-600 dark:text-slate-300">
                                {{ $user->last_login_at?->format('d M Y H:i') ?? 'Belum pernah' }}
                            </td>
                            <td class="px-4 py-4 text-slate-600 dark:text-slate-300">
                                {{ $user->created_at?->format('d M Y H:i') }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('superadmin.users.show', $user) }}" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                        Detail
                                    </a>
                                    <a href="{{ route('superadmin.users.edit', $user) }}" class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-200">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('superadmin.users.send-reset-link', $user) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-200">
                                            Reset Password
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('superadmin.users.toggle-status', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-200"
                                        >
                                            {{ $user->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    @if($user->status !== 'pending')
                                        <form method="POST" action="{{ route('superadmin.users.update-status', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="pending">
                                            <button type="submit" class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-200">
                                                Pending
                                            </button>
                                        </form>
                                    @endif
                                    @if($user->status !== 'suspended')
                                        <form method="POST" action="{{ route('superadmin.users.update-status', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="suspended">
                                            <button type="submit" class="rounded-lg bg-slate-200 px-3 py-2 text-xs font-semibold text-slate-800 transition hover:bg-slate-300 dark:bg-slate-700 dark:text-slate-100 dark:hover:bg-slate-600">
                                                Suspend
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-10 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-1a4 4 0 00-4-4h-1M9 20H4v-1a4 4 0 014-4h1m4-5a4 4 0 110-8 4 4 0 010 8z"/>
                                        </svg>
                                    </div>
                                    <p class="font-semibold text-slate-700 dark:text-slate-200">Belum ada user yang sesuai filter</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>

    <div>
        {{ $users->links() }}
    </div>
</div>
@endsection
