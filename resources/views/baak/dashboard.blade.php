@extends('layouts.baak')

@section('title', 'Dashboard BAAK')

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
    <section class="relative overflow-hidden rounded-3xl bg-[radial-gradient(circle_at_top_left,_rgba(125,211,252,0.25),_transparent_30%),linear-gradient(135deg,#0f172a_0%,#155e75_48%,#16a34a_100%)] p-6 text-white shadow-sm">
        <div class="pointer-events-none absolute -right-12 top-0 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-0 h-32 w-32 rounded-full bg-emerald-300/20 blur-2xl"></div>

        <div class="relative grid gap-6 lg:grid-cols-[1.8fr_1fr]">
            <div>
                <p class="text-sm text-sky-100">Selamat bekerja, {{ auth()->user()->name }}</p>
                <h1 class="mt-2 text-3xl font-bold">Dashboard Operasional BAAK</h1>
                <p class="mt-3 max-w-3xl text-sm text-sky-50/90">
                    Pantau validasi KRS, status periode akademik, distribusi mahasiswa, dan akses cepat ke laporan akademik harian.
                </p>

                <div class="mt-4 flex flex-wrap gap-3 text-sm">
                    <span class="rounded-full border border-white/15 bg-white/15 px-3 py-1">{{ $today }}</span>
                    <span class="rounded-full border border-emerald-200/20 bg-emerald-300/20 px-3 py-1">
                        {{ $tahunAktif ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : 'Semester belum aktif' }}
                    </span>
                </div>
            </div>

            <div class="grid gap-3 rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                <div>
                    <p class="text-xs uppercase tracking-[0.24em] text-sky-100/70">Prioritas Hari Ini</p>
                    <p class="mt-2 text-2xl font-bold">{{ $stats['krs_pending'] }} KRS menunggu validasi</p>
                    <p class="mt-1 text-sm text-sky-50/80">
                        {{ $stats['krs_disetujui'] }} KRS sudah disetujui pada semester aktif.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        <div class="text-sky-100/80">Kelas Aktif</div>
                        <div class="mt-1 text-2xl font-bold">{{ $stats['kelas_aktif'] }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        <div class="text-sky-100/80">Program Studi</div>
                        <div class="mt-1 text-2xl font-bold">{{ $stats['program_studi'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Mahasiswa Aktif</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $stats['mahasiswa_aktif'] }}</p>
            <p class="mt-2 text-xs text-emerald-600 dark:text-emerald-300">Mahasiswa yang siap dilayani semester ini</p>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Dosen</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $stats['total_dosen'] }}</p>
            <p class="mt-2 text-xs text-blue-600 dark:text-blue-300">Termasuk dosen pengampu kelas aktif</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">KRS Pending</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $stats['krs_pending'] }}</p>
            <p class="mt-2 text-xs text-amber-600 dark:text-amber-300">Perlu tindak lanjut validasi BAAK</p>
        </div>

        <div class="rounded-2xl border border-sky-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">KRS Disetujui</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $stats['krs_disetujui'] }}</p>
            <p class="mt-2 text-xs text-sky-600 dark:text-sky-300">Sudah lolos verifikasi semester aktif</p>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.25fr_1fr]">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Status Periode Akademik</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Kontrol utama yang memengaruhi kerja operator BAAK hari ini.</p>
                </div>
                <a href="{{ route('baak.krs.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Buka KRS</a>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                @foreach($operationStatuses as $item)
                    <div class="rounded-2xl border p-4 {{ $toneClasses[$item['tone']] ?? $toneClasses['slate'] }}">
                        <p class="text-sm font-semibold">{{ $item['label'] }}</p>
                        <p class="mt-2 text-xl font-bold">{{ $item['state'] }}</p>
                        <p class="mt-2 text-xs">{{ $item['period'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Agenda Penting</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Tenggat yang paling dekat untuk operasional akademik.</p>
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
                        Belum ada agenda berbasis tanggal yang bisa ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.45fr_1fr]">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Distribusi Mahasiswa per Program Studi</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Membantu BAAK melihat beban akademik per prodi.</p>
                </div>
            </div>

            <div class="h-80">
                <canvas id="baakMahasiswaProdiChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Antrean KRS Terbaru</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pengajuan yang paling baru masuk ke meja BAAK.</p>
                </div>
            </div>

            <div class="space-y-3">
                @forelse($krsPendingTerbaru as $item)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $item->nama }}</p>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $item->nim }} • {{ $item->tahun_akademik }} - {{ ucfirst($item->semester) }}</p>
                            </div>
                            <span class="rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-700 dark:bg-orange-950/40 dark:text-orange-200">
                                {{ strtoupper($item->status) }}
                            </span>
                        </div>
                        <div class="mt-3 flex items-center justify-between">
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}</p>
                            <a href="{{ route('baak.krs.show', $item->id) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Validasi</a>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        Tidak ada KRS pending saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Ringkasan Prodi</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Snapshot singkat prodi dengan mahasiswa dan beban KRS aktif.</p>
            </div>

            <div class="space-y-3">
                @forelse($ringkasanProdi as $item)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <p class="font-semibold text-slate-900 dark:text-white">{{ $item->nama_prodi }}</p>
                        <div class="mt-3 grid grid-cols-2 gap-3 text-xs text-slate-600 dark:text-slate-300">
                            <div>
                                <div class="text-slate-500 dark:text-slate-400">Mahasiswa</div>
                                <div class="mt-1 text-lg font-bold text-slate-900 dark:text-white">{{ $item->mahasiswa_terlibat ?? 0 }}</div>
                            </div>
                            <div>
                                <div class="text-slate-500 dark:text-slate-400">KRS Pending</div>
                                <div class="mt-1 text-lg font-bold text-slate-900 dark:text-white">{{ $item->pending_krs ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        Belum ada data ringkasan prodi untuk ditampilkan.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Status Kerja BAAK</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Indikator cepat yang paling relevan untuk operator.</p>
            </div>

            <div class="space-y-3">
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 dark:border-emerald-900/50 dark:bg-emerald-950/30 dark:text-emerald-200">
                    <p class="font-semibold">Portal Akademik</p>
                    <p class="mt-1 text-sm">Siap digunakan untuk validasi dan monitoring data akademik.</p>
                </div>
                <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4 text-blue-800 dark:border-blue-900/50 dark:bg-blue-950/30 dark:text-blue-200">
                    <p class="font-semibold">Data Semester Aktif</p>
                    <p class="mt-1 text-sm">{{ $tahunAktif ? 'Sudah ditetapkan dan bisa dipakai operasional.' : 'Belum ada semester aktif yang disetel.' }}</p>
                </div>
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-800 dark:border-amber-900/50 dark:bg-amber-950/30 dark:text-amber-200">
                    <p class="font-semibold">Validasi KRS</p>
                    <p class="mt-1 text-sm">{{ $stats['krs_pending'] > 0 ? 'Masih ada antrean KRS yang perlu ditindaklanjuti.' : 'Tidak ada antrean KRS tertunda saat ini.' }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Aksi Cepat BAAK</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Shortcut yang paling sering dipakai dalam kerja harian.</p>
            </div>

            <div class="space-y-3">
                <a href="{{ route('baak.krs.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Validasi KRS</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Tinjau pengajuan KRS dan proses approval.</p>
                </a>
                <a href="{{ route('baak.mahasiswa.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Data Mahasiswa</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Cari dan pantau status mahasiswa akademik.</p>
                </a>
                <a href="{{ route('baak.nilai.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Monitoring Nilai</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Cek progres input nilai oleh dosen dan admin.</p>
                </a>
                <a href="{{ route('baak.laporan.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                    <p class="font-semibold text-slate-900 dark:text-white">Laporan Akademik</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Buka rekap KRS, nilai, dan presensi.</p>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const baakMahasiswaProdiLabels = @json($mahasiswaPerProdi->pluck('nama_prodi'));
    const baakMahasiswaProdiData = @json($mahasiswaPerProdi->pluck('total'));
    const baakCtx = document.getElementById('baakMahasiswaProdiChart');

    if (baakCtx && baakMahasiswaProdiLabels.length > 0) {
        new Chart(baakCtx, {
            type: 'bar',
            data: {
                labels: baakMahasiswaProdiLabels,
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: baakMahasiswaProdiData,
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.82)',
                        'rgba(59, 130, 246, 0.82)',
                        'rgba(245, 158, 11, 0.82)',
                        'rgba(14, 165, 233, 0.82)',
                        'rgba(244, 63, 94, 0.82)'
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
