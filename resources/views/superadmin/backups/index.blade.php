@extends('layouts.superadmin')

@section('title', 'Backup Sistem')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Backup Sistem</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Kelola backup logis JSON dan backup database penuh sebelum perubahan besar, UAT final, atau go-live kampus.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <form method="POST" action="{{ route('superadmin.backups.store') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700"
                >
                    Backup Logis JSON
                </button>
            </form>

            <form method="POST" action="{{ route('superadmin.backups.store-full') }}">
                @csrf
                <button
                    type="submit"
                    @disabled(! $supportsFullBackup)
                    class="rounded-xl bg-emerald-600 px-4 py-2 font-semibold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-slate-400"
                >
                    Backup Database Penuh
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 text-sm text-blue-800 dark:border-blue-900/60 dark:bg-blue-950/30 dark:text-blue-200">
            <div class="font-semibold">Backup Logis JSON</div>
            <p class="mt-2">
                Cocok untuk export cepat data inti SIAKAD. Isi file mencakup tabel akademik utama, user, pengaturan, dan log aktivitas.
            </p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-200">
            <div class="font-semibold">Backup Database Penuh</div>
            <p class="mt-2">
                Membuat dump SQL penuh untuk koneksi <span class="font-semibold">{{ strtoupper($databaseDriver) }}</span> database
                <span class="font-semibold">{{ $databaseName ?: '-' }}</span>.
                Restore hanya jalankan saat maintenance window karena akan menimpa isi database aktif.
            </p>
            @unless($supportsFullBackup)
                <p class="mt-2 text-xs font-semibold">
                    Backup penuh dinonaktifkan karena koneksi saat ini bukan MySQL/MariaDB.
                </p>
            @endunless
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Riwayat Backup</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Unduh backup terbaru, cek siapa yang membuatnya, dan jalankan restore SQL penuh bila benar-benar diperlukan.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 dark:border-slate-800">
                    <tr class="text-left text-slate-500 dark:text-slate-400">
                        <th class="py-3">Label</th>
                        <th class="py-3">Jenis</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Dibuat Oleh</th>
                        <th class="py-3">Waktu</th>
                        <th class="py-3">Ukuran</th>
                        <th class="py-3">Tabel</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $backup)
                        <tr class="border-b border-slate-100 dark:border-slate-800">
                            <td class="py-3">
                                <div class="font-semibold text-slate-800 dark:text-white">{{ $backup->label }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">{{ $backup->file_path ? basename($backup->file_path) : 'Tidak ada file' }}</div>
                            </td>
                            <td class="py-3">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $backup->backup_type === 'full' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-200' : 'bg-blue-100 text-blue-700 dark:bg-blue-950/40 dark:text-blue-200' }}">
                                    {{ $backup->backup_type === 'full' ? 'Database Penuh' : 'Logis JSON' }}
                                </span>
                            </td>
                            <td class="py-3">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $backup->status === 'ready' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-200' : '' }}
                                    {{ $backup->status === 'restored' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-200' : '' }}
                                    {{ $backup->status === 'failed' ? 'bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-200' : '' }}
                                ">
                                    {{ strtoupper($backup->status ?? 'ready') }}
                                </span>
                                @if($backup->error_message)
                                    <div class="mt-1 max-w-xs text-xs text-rose-600 dark:text-rose-300">
                                        {{ $backup->error_message }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3">{{ $backup->creator?->name ?? 'Sistem' }}</td>
                            <td class="py-3">
                                <div>{{ $backup->generated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</div>
                                @if($backup->restored_at)
                                    <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        Restore: {{ $backup->restored_at->translatedFormat('d M Y, H:i') }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3">
                                {{ number_format(($backup->file_size ?? 0) / 1024, 1) }} KB
                            </td>
                            <td class="py-3">
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700 dark:bg-slate-800 dark:text-slate-200">
                                    {{ $backup->backup_type === 'full' ? 'Penuh' : count($backup->tables ?? []) . ' tabel' }}
                                </span>
                            </td>
                            <td class="py-3 text-right">
                                <div class="flex flex-col items-end gap-2">
                                    @if($backup->file_path)
                                        <a
                                            href="{{ route('superadmin.backups.download', $backup) }}"
                                            class="inline-flex rounded-lg bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-200"
                                        >
                                            Unduh
                                        </a>
                                    @endif

                                    @if($backup->backup_type === 'full' && $backup->file_path)
                                        <form method="POST" action="{{ route('superadmin.backups.restore', $backup) }}" class="flex flex-col items-end gap-2">
                                            @csrf
                                            <input
                                                type="text"
                                                name="confirmation"
                                                placeholder="Ketik RESTORE DATABASE"
                                                class="w-48 rounded-lg border border-slate-300 px-3 py-2 text-xs text-slate-700 focus:border-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-200 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"
                                            >
                                            <button
                                                type="submit"
                                                class="inline-flex rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-200"
                                            >
                                                Restore SQL
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                Belum ada backup yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $backups->links() }}
        </div>
    </div>
</div>
@endsection
