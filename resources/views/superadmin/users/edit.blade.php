@extends('layouts.superadmin')

@section('title', 'Edit User')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Edit User</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Perbarui akun, status, role, dan relasi profil user.</p>
        </div>

        <a
            href="{{ route('superadmin.users.show', $user) }}"
            class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
        >
            Detail User
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('superadmin.users.update', $user) }}" class="space-y-6">
            @csrf
            @method('PUT')

            @include('superadmin.users._form')

            <div class="flex justify-end gap-2">
                <a
                    href="{{ route('superadmin.users.show', $user) }}"
                    class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
