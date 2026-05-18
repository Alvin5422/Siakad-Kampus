@extends('layouts.superadmin')

@section('title', 'Activity Log')

@php
    $typeStyles = [
        'success' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-200',
        'warning' => 'bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-200',
        'error' => 'bg-red-100 text-red-700 dark:bg-red-950/40 dark:text-red-200',
        'info' => 'bg-blue-100 text-blue-700 dark:bg-blue-950/40 dark:text-blue-200',
    ];
@endphp

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
            Activity Log
        </h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Pantau perubahan penting yang dilakukan di panel superadmin dan modul akademik.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Aktivitas</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $stats['total'] }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Aktivitas Sukses</p>
            <h2 class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $stats['success'] }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Warning / Error</p>
            <h2 class="mt-2 text-3xl font-extrabold text-amber-600">{{ $stats['warning'] + $stats['error'] }}</h2>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                    Riwayat Aktivitas
                </h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Log ini membantu operator kampus melacak perubahan data penting dan tindakan administrasi.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('superadmin.backups.index') }}"
                    class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Buka Backup Sistem
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('superadmin.activity-log.index') }}" class="mb-6 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950/40 lg:flex-row">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari judul, deskripsi, kode, atau route..."
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 lg:w-72 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
            >

            <input
                type="text"
                name="actor"
                value="{{ $actor }}"
                placeholder="Cari nama pelaku..."
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 lg:w-56 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
            >

            <select
                name="type"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 lg:w-44 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
            >
                <option value="">Semua Tipe</option>
                <option value="success" @selected($type === 'success')>Success</option>
                <option value="info" @selected($type === 'info')>Info</option>
                <option value="warning" @selected($type === 'warning')>Warning</option>
                <option value="error" @selected($type === 'error')>Error</option>
            </select>

            <button
                type="submit"
                class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700 dark:bg-slate-200 dark:text-slate-900 dark:hover:bg-white"
            >
                Filter
            </button>

            @if($search !== '' || $actor !== '' || $type !== '')
                <a
                    href="{{ route('superadmin.activity-log.index') }}"
                    class="rounded-xl bg-white px-4 py-2 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-100 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                >
                    Reset
                </a>
            @endif
        </form>

        <div class="space-y-4">
            @forelse($logs as $log)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 transition hover:border-slate-300 hover:bg-white dark:border-slate-800 dark:bg-slate-950/40 dark:hover:border-slate-700 dark:hover:bg-slate-900">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-bold text-slate-800 dark:text-white">
                                    {{ $log->title ?? 'Aktivitas Sistem' }}
                                </h3>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $typeStyles[$log->type] ?? $typeStyles['info'] }}">
                                    {{ ucfirst($log->type ?? 'info') }}
                                </span>
                            </div>

                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                {{ $log->description ?: 'Tidak ada deskripsi tambahan untuk aktivitas ini.' }}
                            </p>

                            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                <span class="rounded-full bg-slate-200 px-3 py-1 font-medium dark:bg-slate-800 dark:text-slate-300">
                                    Kode: {{ $log->icon ?: 'system-event' }}
                                </span>
                                @if($log->actor_name)
                                    <span class="rounded-full bg-slate-200 px-3 py-1 font-medium dark:bg-slate-800 dark:text-slate-300">
                                        Pelaku: {{ $log->actor_name }}
                                    </span>
                                @endif
                                @if($log->context)
                                    <span class="rounded-full bg-slate-200 px-3 py-1 font-medium dark:bg-slate-800 dark:text-slate-300">
                                        Route: {{ $log->context }}
                                    </span>
                                @endif
                                @if($log->ip_address)
                                    <span class="rounded-full bg-slate-200 px-3 py-1 font-medium dark:bg-slate-800 dark:text-slate-300">
                                        IP: {{ $log->ip_address }}
                                    </span>
                                @endif
                                <span>
                                    {{ \Illuminate\Support\Carbon::parse($log->created_at)->translatedFormat('d M Y, H:i') }}
                                </span>
                            </div>
                        </div>

                        <div class="text-xs font-medium text-slate-400 lg:text-right">
                            {{ \Illuminate\Support\Carbon::parse($log->created_at)->diffForHumans() }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 p-10 text-center dark:border-slate-700">
                    <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75h6M9 10.5h6m-6 3.75h3m-6.75 6h13.5A2.25 2.25 0 0 0 21 18V6a2.25 2.25 0 0 0-2.25-2.25H5.25A2.25 2.25 0 0 0 3 6v12A2.25 2.25 0 0 0 5.25 20.25Z" />
                        </svg>
                    </div>

                    <p class="font-semibold text-slate-700 dark:text-slate-200">
                        Belum ada aktivitas tercatat
                    </p>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Aktivitas dari perubahan data akademik dan pengaturan sistem akan muncul di sini.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
