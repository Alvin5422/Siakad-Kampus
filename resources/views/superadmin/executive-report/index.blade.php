@extends('layouts.superadmin')

@section('title', 'Laporan Eksekutif')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-[radial-gradient(circle_at_top_left,_rgba(251,191,36,0.25),_transparent_30%),linear-gradient(135deg,#0f172a_0%,#1e3a8a_48%,#0f766e_100%)] p-6 text-white shadow-sm">
        <div class="grid gap-6 lg:grid-cols-[1.8fr_1fr]">
            <div>
                <p class="text-sm text-sky-100">Ringkasan Pimpinan Sistem</p>
                <h1 class="mt-2 text-3xl font-bold">Laporan Eksekutif Superadmin</h1>
                <p class="mt-3 max-w-3xl text-sm text-sky-50/90">
                    Snapshot strategis untuk membaca kesehatan operasional kampus: akun, akademik, nilai, dan kesiapan recovery.
                </p>
                <div class="mt-4 flex flex-wrap gap-3 text-sm">
                    <span class="rounded-full border border-white/15 bg-white/15 px-3 py-1">{{ now()->translatedFormat('l, d F Y') }}</span>
                    <span class="rounded-full border border-sky-200/20 bg-sky-300/20 px-3 py-1">
                        {{ $tahunAktif ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : 'Semester belum aktif' }}
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                <p class="text-xs uppercase tracking-[0.24em] text-sky-100/70">Catatan Kritis</p>
                <div class="mt-3 space-y-3 text-sm">
                    @foreach($executiveNotes as $note)
                        <div class="rounded-2xl border border-white/10 bg-black/10 p-3">{{ $note }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total User</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $summary['users'] }}</p>
            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ $summary['users_active'] }} aktif • {{ $accountHealth['verified_ratio'] }}% email terverifikasi</p>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Mahasiswa</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $summary['mahasiswa'] }}</p>
            <p class="mt-2 text-xs text-emerald-600 dark:text-emerald-300">Distribusi status tersedia di chart bawah</p>
        </div>
        <div class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">KRS Disetujui</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $summary['krs_disetujui'] }}</p>
            <p class="mt-2 text-xs text-blue-600 dark:text-blue-300">{{ $summary['krs_pending'] }} masih menunggu approval</p>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Rata Nilai Global</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ number_format($summary['rata_nilai'], 2) }}</p>
            <p class="mt-2 text-xs text-amber-600 dark:text-amber-300">{{ $summary['program_studi'] }} program studi aktif</p>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Kesehatan Akun</h2>
            <div class="mt-5 grid gap-3">
                <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Akun Pending</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $summary['users_pending'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Akun Suspended</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $summary['users_suspended'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Akun Belum Terhubung</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $accountHealth['unlinked_users'] }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Kesehatan Backup</h2>
            <div class="mt-5 grid gap-3">
                <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Backup Siap Pakai</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $summary['backup_ready'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Backup Gagal</p>
                    <p class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $summary['backup_failed'] }}</p>
                </div>
                <a href="{{ route('superadmin.backups.index') }}" class="rounded-2xl bg-emerald-600 px-4 py-3 text-center text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Buka Backup Sistem
                </a>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Aksi Pimpinan</h2>
            <div class="mt-5 space-y-3">
                <a href="{{ route('superadmin.dashboard') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Dashboard Operasional</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Kembali ke panel kerja harian superadmin.</p>
                </a>
                <a href="{{ route('superadmin.activity-log.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Audit & Activity Log</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Tinjau jejak perubahan yang memengaruhi sistem.</p>
                </a>
                <a href="{{ route('superadmin.settings.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Pengaturan Strategis</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Atur periode KRS, nilai, dan notifikasi utama kampus.</p>
                </a>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Tren KRS per Semester</h2>
            <div class="mt-5 h-80">
                <canvas id="executiveKrsChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Distribusi Status Mahasiswa</h2>
            <div class="mt-5 h-80">
                <canvas id="executiveStatusChart"></canvas>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Distribusi Nilai Huruf</h2>
            <div class="mt-5 h-80">
                <canvas id="executiveGradeChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Rata Nilai per Program Studi</h2>
            <div class="mt-5 h-80">
                <canvas id="executiveProdiChart"></canvas>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Backup Terbaru</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Pastikan jalur recovery selalu siap sebelum perubahan besar.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                        <th class="py-3">Label</th>
                        <th class="py-3">Jenis</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Dibuat Oleh</th>
                        <th class="py-3">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBackups as $backup)
                        <tr class="border-b border-slate-100 dark:border-slate-800">
                            <td class="py-3 font-semibold text-slate-800 dark:text-white">{{ $backup->label }}</td>
                            <td class="py-3 text-slate-600 dark:text-slate-300">{{ $backup->backup_type === 'full' ? 'Database Penuh' : 'Logis JSON' }}</td>
                            <td class="py-3 text-slate-600 dark:text-slate-300">{{ strtoupper($backup->status) }}</td>
                            <td class="py-3 text-slate-600 dark:text-slate-300">{{ $backup->creator?->name ?? 'Sistem' }}</td>
                            <td class="py-3 text-slate-600 dark:text-slate-300">{{ $backup->generated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-500 dark:text-slate-400">Belum ada backup yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartTextColor = document.documentElement.classList.contains('dark') ? '#e2e8f0' : '#334155';
    const chartGridColor = document.documentElement.classList.contains('dark')
        ? 'rgba(148,163,184,0.10)'
        : 'rgba(148,163,184,0.18)';

    const buildBarChart = (id, labels, datasets) => {
        const element = document.getElementById(id);
        if (!element || labels.length === 0) return;

        new Chart(element, {
            type: 'bar',
            data: { labels, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: chartTextColor } } },
                scales: {
                    x: { ticks: { color: chartTextColor }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { color: chartTextColor, precision: 0 }, grid: { color: chartGridColor } }
                }
            }
        });
    };

    const buildDoughnutChart = (id, labels, data, colors) => {
        const element = document.getElementById(id);
        if (!element || labels.length === 0) return;

        new Chart(element, {
            type: 'doughnut',
            data: {
                labels,
                datasets: [{ data, backgroundColor: colors, borderWidth: 0 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { color: chartTextColor } }
                }
            }
        });
    };

    buildBarChart('executiveKrsChart',
        @json($trenKrs->map(fn ($item) => $item->nama . ' - ' . ucfirst($item->semester))->values()),
        [
            { label: 'Total KRS', data: @json($trenKrs->pluck('total_krs')), backgroundColor: 'rgba(59, 130, 246, 0.82)', borderRadius: 12 },
            { label: 'Disetujui', data: @json($trenKrs->pluck('total_disetujui')), backgroundColor: 'rgba(16, 185, 129, 0.82)', borderRadius: 12 }
        ]
    );

    buildDoughnutChart('executiveStatusChart',
        @json($statusMahasiswa->pluck('status')),
        @json($statusMahasiswa->pluck('total')),
        ['#10b981', '#f59e0b', '#3b82f6', '#ef4444', '#8b5cf6', '#64748b']
    );

    buildDoughnutChart('executiveGradeChart',
        @json($mutuNilai->pluck('nilai_huruf')),
        @json($mutuNilai->pluck('total')),
        ['#10b981', '#3b82f6', '#f59e0b', '#f97316', '#ef4444', '#8b5cf6']
    );

    buildBarChart('executiveProdiChart',
        @json($rataNilaiPerProdi->pluck('nama_prodi')),
        [{
            label: 'Rata Nilai',
            data: @json($rataNilaiPerProdi->map(fn ($item) => (float) ($item->rata_nilai ?? 0))->values()),
            backgroundColor: 'rgba(14, 165, 233, 0.82)',
            borderRadius: 12
        }]
    );
</script>
@endsection
