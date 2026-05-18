@extends('layouts.superadmin')

@section('title', 'Tambah User')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Tambah User</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Buat akun user baru secara manual dari panel superadmin.</p>
        </div>

        <a
            href="{{ route('superadmin.users.index') }}"
            class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
        >
            Kembali
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('superadmin.users.store') }}" class="space-y-6">
            @csrf

            @include('superadmin.users._form')

            <div class="flex justify-end gap-2">
                <a
                    href="{{ route('superadmin.users.index') }}"
                    class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700"
                >
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
