@extends('layouts.superadmin')

@section('title', 'Role & Permission')

@section('content')
<div class="space-y-6">
    <section class="rounded-2xl bg-gradient-to-r from-slate-950 via-emerald-900 to-amber-500 p-6 text-white shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-emerald-100">Superadmin</p>
                <h1 class="mt-2 text-3xl font-bold">Role & Permission</h1>
                <p class="mt-2 text-emerald-100">
                    Atur hak akses tiap role secara terpusat agar modul kampus tetap aman dan konsisten.
                </p>
            </div>

            <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-4 text-center">
                <p class="text-xs uppercase tracking-wider text-emerald-100">Total Role</p>
                <p class="mt-1 text-3xl font-bold">{{ $roles->count() }}</p>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <section class="grid gap-6 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Permission</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $permissions->flatten()->count() }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Grup Permission</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $permissions->count() }}</h2>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm dark:border-amber-900/60 dark:bg-amber-950/30">
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-200">Catatan Operasional</p>
            <p class="mt-2 text-sm text-amber-700 dark:text-amber-300">
                Perubahan permission langsung memengaruhi akses panel. Tinjau ulang role sensitif sebelum disimpan.
            </p>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-3">
        @foreach($roles as $role)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-1">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">{{ ucfirst($role->name) }}</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $role->users_count }} user terhubung</p>
                    </div>

                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ $role->permissions->count() }} permission
                    </span>
                </div>

                <form method="POST" action="{{ route('superadmin.roles.update', $role) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-700 dark:border-blue-900/60 dark:bg-blue-950/30 dark:text-blue-300">
                        Role <strong>{{ ucfirst($role->name) }}</strong> akan menerima semua permission yang dicentang di bawah ini.
                    </div>

                    @foreach($permissions as $group => $permissionGroup)
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-800">
                            <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300">
                                {{ str_replace('-', ' ', $group) }}
                            </h3>

                            <div class="mt-3 space-y-3">
                                @foreach($permissionGroup as $permission)
                                    <label class="flex items-start gap-3 text-sm text-slate-700 dark:text-slate-200">
                                        <input
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $permission->name }}"
                                            class="mt-1 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                            @checked($role->permissions->contains('name', $permission->name))
                                        >
                                        <span>{{ $permission->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <button type="submit" class="w-full rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white transition hover:bg-emerald-700">
                        Simpan Permission
                    </button>
                </form>
            </div>
        @endforeach
    </section>
</div>
@endsection
