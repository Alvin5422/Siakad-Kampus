@extends('layouts.superadmin')

@section('title', 'Dashboard Superadmin')

@php
    $toneClasses = [
        'emerald' => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-200',
        'blue' => 'border-blue-200 bg-blue-50 text-blue-800 dark:border-blue-900/50 dark:bg-blue-950/30 dark:text-blue-200',
        'amber' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900/50 dark:bg-amber-950/30 dark:text-amber-200',
        'rose' => 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-900/50 dark:bg-rose-950/30 dark:text-rose-200',
        'slate' => 'border-slate-200 bg-slate-50 text-slate-800 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-200',
    ];
@endphp

@section('content')
<div class="space-y-6">
    <section class="relative overflow-hidden rounded-3xl bg-[radial-gradient(circle_at_top_left,_rgba(251,191,36,0.22),_transparent_32%),linear-gradient(135deg,#06281c_0%,#0f5132_48%,#b45309_100%)] p-6 text-white shadow-sm">
        <div class="pointer-events-none absolute -right-10 top-0 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-0 h-32 w-32 rounded-full bg-amber-300/20 blur-2xl"></div>

        <div class="relative grid gap-6 lg:grid-cols-[1.8fr_1fr]">
            <div>
                <p class="text-sm text-emerald-100">{{ $greeting }}, {{ auth()->user()->name }}</p>
                <h1 class="mt-2 text-3xl font-bold">Panel Operasional Superadmin</h1>
                <p class="mt-3 max-w-3xl text-sm text-emerald-50/90">
                    Pantau kesehatan akademik, periode aktif, antrean approval, dan kesiapan data kampus dari satu dashboard kerja.
                </p>

                <div class="mt-4 flex flex-wrap gap-3 text-sm">
                    <span class="rounded-full border border-white/15 bg-white/15 px-3 py-1">{{ $today }}</span>
                    <span class="rounded-full border border-amber-200/20 bg-amber-300/20 px-3 py-1">
                        Semester {{ $semesterAktif['nama'] }}
                    </span>
                    <span class="rounded-full border border-white/15 bg-white/10 px-3 py-1">
                        {{ $semesterAktif['periode'] }}
                    </span>
                </div>
            </div>

            <div class="grid gap-3 rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                <div>
                    <p class="text-xs uppercase tracking-[0.24em] text-emerald-100/70">Kesehatan Sistem</p>
                    <p class="mt-2 text-2xl font-bold">{{ $stats['active_user'] }} akun aktif</p>
                    <p class="mt-1 text-sm text-emerald-50/80">
                        {{ $stats['unlinked_users'] }} akun masih perlu penyelarasan profil akademik.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        <div class="text-emerald-100/80">KRS Diajukan</div>
                        <div class="mt-1 text-2xl font-bold">{{ $stats['krs_pending'] }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        <div class="text-emerald-100/80">Kelas Penuh</div>
                        <div class="mt-1 text-2xl font-bold">{{ $stats['kelas_penuh'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(($stats['unlinked_users'] ?? 0) > 0)
        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-rose-800 dark:border-rose-900/50 dark:bg-rose-950/30 dark:text-rose-200">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h3 class="font-bold">Ada {{ $stats['unlinked_users'] }} akun belum terhubung ke profil akademik</h3>
                    <p class="mt-1 text-sm">
                        Segera cocokkan akun mahasiswa atau dosen agar login, KRS, nilai, dan direktori profil berjalan normal.
                    </p>
                </div>

                <a
                    href="{{ route('superadmin.users.index', ['link_state' => 'unlinked']) }}"
                    class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-700"
                >
                    Buka Manajemen User
                </a>
            </div>
        </div>
    @endif

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total User</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $stats['total_user'] }}</p>
            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ $stats['active_user'] }} aktif saat ini</p>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Mahasiswa</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $stats['mahasiswa'] }}</p>
            <p class="mt-2 text-xs text-emerald-600 dark:text-emerald-300">Portal akademik siap dipantau</p>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Dosen</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $stats['dosen'] }}</p>
            <p class="mt-2 text-xs text-blue-600 dark:text-blue-300">Termasuk pengampu kelas aktif</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelas Aktif</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $stats['kelas_aktif'] }}</p>
            <p class="mt-2 text-xs text-amber-600 dark:text-amber-300">{{ $stats['kelas_penuh'] }} kelas sudah penuh</p>
        </div>

        <div class="rounded-2xl border border-orange-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Approval KRS</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $stats['krs_pending'] }}</p>
            <p class="mt-2 text-xs text-orange-600 dark:text-orange-300">Menunggu verifikasi operator</p>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.2fr_1fr]">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Status Operasional Akademik</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pantau periode dan kontrol yang sedang berlaku hari ini.</p>
                </div>
                <a href="{{ route('superadmin.settings.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Buka Pengaturan</a>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                @foreach($operationStatuses as $item)
                    <div class="rounded-2xl border p-4 {{ $toneClasses[$item['tone']] ?? $toneClasses['slate'] }}">
                        <p class="text-sm font-semibold">{{ $item['label'] }}</p>
                        <p class="mt-2 text-xl font-bold">{{ $item['state'] }}</p>
                        <p class="mt-2 text-xs">{{ $item['period'] }}</p>
                        <p class="mt-3 text-xs">{{ $item['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Agenda Dekat</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Tanggal penting yang paling perlu diperhatikan.</p>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($agenda as $item)
                    <div class="rounded-2xl border p-4 {{ $toneClasses[$item['tone']] ?? $toneClasses['slate'] }}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold">{{ $item['label'] }}</p>
                                <p class="mt-1 text-sm">{{ $item['date'] }}</p>
                            </div>
                            <span class="rounded-full bg-white/60 px-3 py-1 text-xs font-semibold text-slate-700">{{ $item['countdown'] }}</span>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        Belum ada agenda berbasis tanggal yang bisa ditampilkan. Lengkapi periode KRS, nilai, dan semester aktif.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.5fr_1fr]">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Statistik Mahasiswa per Program Studi</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Distribusi mahasiswa aktif berdasarkan prodi yang tersimpan di sistem.</p>
                </div>
            </div>

            <div class="h-80">
                <canvas id="mahasiswaProdiChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Antrean Approval KRS</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Mahasiswa yang paling baru mengajukan KRS.</p>
                </div>
                <a href="{{ route('superadmin.krs.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Buka KRS</a>
            </div>

            <div class="space-y-3">
                @forelse($approvalQueue as $item)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $item->mahasiswa }}</p>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $item->nim }} • {{ $item->tahun }}</p>
                            </div>
                            <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700 dark:bg-orange-950/40 dark:text-orange-200">
                                {{ strtoupper($item->status) }}
                            </span>
                        </div>
                        <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">{{ \Illuminate\Support\Carbon::parse($item->created_at)->diffForHumans() }}</p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        Tidak ada KRS yang menunggu approval saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Aktivitas Sistem</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Jejak operasional terbaru dari panel kampus.</p>
                </div>
                <a href="{{ route('superadmin.activity-log.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Semua Log</a>
            </div>

            <div class="space-y-4">
                @forelse($activities as $activity)
                    <div class="border-b border-slate-100 pb-3 dark:border-slate-800">
                        <p class="font-semibold text-slate-900 dark:text-white">{{ $activity->title ?? 'Aktivitas sistem' }}</p>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $activity->description ?? 'Tidak ada deskripsi.' }}</p>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            {{ $activity->actor_name ?? 'System' }} • {{ \Illuminate\Support\Carbon::parse($activity->created_at)->diffForHumans() }}
                        </p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400">Belum ada aktivitas sistem yang tercatat.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Backup Terbaru</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pantau kesiapan recovery sebelum perubahan besar.</p>
                </div>
                <a href="{{ route('superadmin.backups.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Buka Backup</a>
            </div>

            <div class="space-y-3">
                @forelse($recentBackups as $backup)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $backup->label }}</p>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $backup->backup_type === 'full' ? 'Database Penuh' : 'Logis JSON' }} •
                                    {{ $backup->generated_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                </p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $backup->status === 'ready' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-200' : ($backup->status === 'restored' ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-950/40 dark:text-rose-200') }}">
                                {{ strtoupper($backup->status) }}
                            </span>
                        </div>
                        <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                            Oleh {{ $backup->creator?->name ?? 'Sistem' }} • {{ number_format(($backup->file_size ?? 0) / 1024, 1) }} KB
                        </p>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        Belum ada backup yang tercatat. Buat snapshot sebelum UAT besar atau deployment.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Aksi Cepat</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Shortcut operasional yang paling sering dipakai.</p>
            </div>

            <div class="space-y-3">
                <a href="{{ route('superadmin.users.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Manajemen User</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Sinkronkan akun, status, dan role operator kampus.</p>
                </a>
                <a href="{{ route('superadmin.tahun-akademik.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Kelola Tahun Akademik</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Tetapkan semester aktif dan periode resmi akademik.</p>
                </a>
                <a href="{{ route('superadmin.krs.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Pantau KRS</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Tinjau antrean approval dan status pengajuan.</p>
                </a>
                <a href="{{ route('superadmin.settings.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Pengaturan Sistem</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Atur periode KRS, nilai, dan pesan operasional.</p>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const mahasiswaProdiLabels = @json($mahasiswaPerProdi->pluck('nama_prodi'));
    const mahasiswaProdiData = @json($mahasiswaPerProdi->pluck('total'));

    const ctx = document.getElementById('mahasiswaProdiChart');

    if (ctx && mahasiswaProdiLabels.length > 0) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: mahasiswaProdiLabels,
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: mahasiswaProdiData,
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.82)',
                        'rgba(59, 130, 246, 0.82)',
                        'rgba(245, 158, 11, 0.82)',
                        'rgba(244, 63, 94, 0.82)',
                        'rgba(14, 165, 233, 0.82)'
                    ],
                    borderRadius: 14,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: document.documentElement.classList.contains('dark') ? '#e2e8f0' : '#334155'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: document.documentElement.classList.contains('dark') ? '#cbd5e1' : '#475569'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: document.documentElement.classList.contains('dark') ? '#cbd5e1' : '#475569'
                        },
                        grid: {
                            color: document.documentElement.classList.contains('dark')
                                ? 'rgba(148,163,184,0.10)'
                                : 'rgba(148,163,184,0.18)'
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
