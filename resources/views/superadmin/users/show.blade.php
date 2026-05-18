@extends('layouts.superadmin')

@section('title', 'Detail User')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('manual_reset_otp'))
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-900">
            <p class="font-semibold">OTP reset manual siap diberikan langsung ke pengguna</p>
            <p class="mt-2 text-2xl font-extrabold tracking-[0.35em]">{{ session('manual_reset_otp') }}</p>
            <p class="mt-2 text-xs text-amber-800">Kode ini hanya untuk verifikasi tatap muka dengan superadmin dan berlaku terbatas.</p>
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Detail User</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Profil akun, status, relasi akademik, dan riwayat perubahan user.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('superadmin.users.edit', $user) }}" class="rounded-xl bg-amber-100 px-4 py-2 text-center font-semibold text-amber-700 transition hover:bg-amber-200">
                Edit User
            </a>
            <a href="{{ route('superadmin.users.index') }}" class="rounded-xl bg-slate-100 px-4 py-2 text-center font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">{{ $user->name }}</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                    </div>

                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                        @if($user->status === 'aktif') bg-emerald-100 text-emerald-700
                        @elseif($user->status === 'nonaktif') bg-red-100 text-red-700
                        @elseif($user->status === 'pending') bg-amber-100 text-amber-700
                        @else bg-slate-100 text-slate-700 @endif">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/50">
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Role</p>
                        <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ strtoupper($user->primary_role ?? '-') }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/50">
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Terhubung ke Profil</p>
                        <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $user->profile_label }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/50">
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Login Terakhir</p>
                        <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $user->last_login_at?->format('d M Y H:i') ?? 'Belum pernah login' }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/50">
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Dibuat Pada</p>
                        <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $user->created_at?->format('d M Y H:i') }}</p>
                    </div>
                </div>

                <div class="mt-6 rounded-2xl border border-slate-200 p-4 dark:border-slate-700">
                    <h3 class="font-semibold text-slate-800 dark:text-white">Catatan Internal</h3>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                        {{ $user->admin_notes ?: 'Belum ada catatan internal.' }}
                    </p>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Relasi Data Akademik</h2>

                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/50">
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Mahasiswa</p>

                        @if($user->mahasiswa)
                            <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $user->mahasiswa->nama }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->mahasiswa->nim }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->mahasiswa->programStudi->nama_prodi ?? '-' }}</p>

                            <form method="POST" action="{{ route('superadmin.users.unlink-profile', $user) }}" class="mt-3">
                                @csrf
                                @method('PATCH')
                                <button type="submit" onclick="return confirm('Yakin ingin melepas relasi ini?')" class="w-full rounded-xl bg-red-100 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-200">
                                    Lepas Relasi Mahasiswa
                                </button>
                            </form>
                        @elseif($user->primary_role === 'mahasiswa')
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Belum terhubung ke data mahasiswa.</p>

                            @if($availableMahasiswa->isNotEmpty())
                                <form method="POST" action="{{ route('superadmin.users.link-profile', $user) }}" class="mt-3 space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="profile_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                        <option value="">Pilih Mahasiswa</option>
                                        @foreach($availableMahasiswa as $mhs)
                                            <option value="{{ $mhs->id }}">
                                                {{ $mhs->nama }} ({{ $mhs->nim }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                                        Hubungkan Mahasiswa
                                    </button>
                                </form>
                            @endif
                        @else
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tidak terhubung ke data mahasiswa.</p>
                        @endif
                    </div>

                    <div class="rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/50">
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Dosen</p>

                        @if($user->dosen)
                            <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $user->dosen->nama }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->dosen->nidn ?? '-' }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->dosen->programStudi->nama_prodi ?? '-' }}</p>

                            <form method="POST" action="{{ route('superadmin.users.unlink-profile', $user) }}" class="mt-3">
                                @csrf
                                @method('PATCH')
                                <button type="submit" onclick="return confirm('Yakin ingin melepas relasi ini?')" class="w-full rounded-xl bg-red-100 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-200">
                                    Lepas Relasi Dosen
                                </button>
                            </form>
                        @elseif($user->primary_role === 'dosen')
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Belum terhubung ke data dosen.</p>

                            @if($availableDosen->isNotEmpty())
                                <form method="POST" action="{{ route('superadmin.users.link-profile', $user) }}" class="mt-3 space-y-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="profile_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                        <option value="">Pilih Dosen</option>
                                        @foreach($availableDosen as $dsn)
                                            <option value="{{ $dsn->id }}">
                                                {{ $dsn->nama }} ({{ $dsn->nidn ?? '-' }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                                        Hubungkan Dosen
                                    </button>
                                </form>
                            @endif
                        @else
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Tidak terhubung ke data dosen.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">Audit Log User</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Riwayat perubahan akun dan tindakan admin.</p>
                    </div>
                    <a href="{{ route('superadmin.users.audits', ['target_user_id' => $user->id]) }}" class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                        Lihat Semua Log
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($audits as $audit)
                        <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-700">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ \Illuminate\Support\Str::headline($audit->action) }}</p>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">
                                        Oleh {{ $audit->admin->name ?? 'Sistem' }} &middot; {{ $audit->created_at->format('d M Y H:i') }}
                                    </p>
                                </div>
                                <span class="text-xs text-slate-400">{{ $audit->ip_address ?? '-' }}</span>
                            </div>

                            @if($audit->before_data || $audit->after_data)
                                <div class="mt-3 grid grid-cols-1 gap-3 lg:grid-cols-2">
                                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
                                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Sebelum</p>
                                        <pre class="overflow-x-auto text-xs text-slate-600 dark:text-slate-300">{{ json_encode($audit->before_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
                                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Sesudah</p>
                                        <pre class="overflow-x-auto text-xs text-slate-600 dark:text-slate-300">{{ json_encode($audit->after_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            Belum ada audit log untuk user ini.
                        </div>
                    @endforelse
                </div>

                <div class="mt-4">
                    {{ $audits->links() }}
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Tindakan Cepat</h2>

                <div class="mt-4 space-y-3">
                    <form method="POST" action="{{ route('superadmin.users.send-reset-link', $user) }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white transition hover:bg-blue-700">
                            Kirim Link Reset Password
                        </button>
                    </form>

                    <form method="POST" action="{{ route('superadmin.users.manual-reset-otp', $user) }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-amber-100 px-4 py-3 font-semibold text-amber-800 transition hover:bg-amber-200">
                            Buat OTP Reset Manual
                        </button>
                    </form>

                    @if($canToggleStatus)
                        <form method="POST" action="{{ route('superadmin.users.toggle-status', $user) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full rounded-xl bg-red-100 px-4 py-3 font-semibold text-red-700 transition hover:bg-red-200">
                                {{ $user->status === 'aktif' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                            </button>
                        </form>

                        @if($user->status !== 'pending')
                            <form method="POST" action="{{ route('superadmin.users.update-status', $user) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="pending">
                                <button type="submit" class="w-full rounded-xl bg-amber-100 px-4 py-3 font-semibold text-amber-700 transition hover:bg-amber-200">
                                    Ubah ke Pending
                                </button>
                            </form>
                        @endif

                        @if($user->status !== 'suspended')
                            <form method="POST" action="{{ route('superadmin.users.update-status', $user) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="suspended">
                                <button type="submit" class="w-full rounded-xl bg-slate-200 px-4 py-3 font-semibold text-slate-800 transition hover:bg-slate-300 dark:bg-slate-700 dark:text-slate-100 dark:hover:bg-slate-600">
                                    Suspend Akun
                                </button>
                            </form>
                        @endif
                    @endif

                    @if($canChangeRole)
                        <a href="{{ route('superadmin.users.edit', $user) }}" class="block w-full rounded-xl bg-amber-100 px-4 py-3 text-center font-semibold text-amber-700 transition hover:bg-amber-200">
                            Ubah Role dan Profil
                        </a>
                    @endif
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Ringkasan Aktivitas</h2>
                <div class="mt-4 space-y-4 text-sm text-slate-600 dark:text-slate-300">
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Aktivitas Terakhir</p>
                        <p class="mt-1">{{ optional($audits->first())->action ? \Illuminate\Support\Str::headline($audits->first()->action) : 'Belum ada aktivitas tercatat' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Jumlah Audit</p>
                        <p class="mt-1">{{ $user->audits()->count() }} log</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Verifikasi Email</p>
                        <p class="mt-1">{{ $user->email_verified_at ? 'Sudah diverifikasi' : 'Belum diverifikasi' }}</p>
                    </div>
                    <div>
                        <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">IP Login Terakhir</p>
                        <p class="mt-1">{{ $user->last_login_ip ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
