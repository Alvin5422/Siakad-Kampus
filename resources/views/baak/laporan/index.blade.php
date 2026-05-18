@extends('layouts.baak')

@section('title', 'Laporan BAAK')

@section('content')
<div class="space-y-6">
    <section class="rounded-2xl bg-gradient-to-r from-slate-950 via-emerald-900 to-cyan-600 p-6 text-white shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-emerald-100">BAAK Panel</p>
                <h1 class="mt-2 text-3xl font-bold">Laporan Akademik</h1>
                <p class="mt-2 text-emerald-100">
                    Ringkasan operasional akademik per tahun ajaran untuk monitoring dan ekspor cepat.
                </p>
            </div>

            <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-4 text-center">
                <p class="text-xs uppercase tracking-wider text-emerald-100">Periode</p>
                <p class="mt-1 text-xl font-bold">
                    {{ $tahunDipilih ? $tahunDipilih->nama . ' - ' . ucfirst($tahunDipilih->semester) : 'Semua Data' }}
                </p>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" action="{{ route('baak.laporan.index') }}" class="flex flex-col gap-4 md:flex-row md:items-end">
            <div class="w-full md:max-w-sm">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Tahun Akademik</label>
                <select name="tahun_akademik_id" class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    <option value="">Gunakan semester aktif / semua data</option>
                    @foreach($tahunAkademiks as $tahun)
                        <option value="{{ $tahun->id }}" @selected($tahunDipilih?->id === $tahun->id)>
                            {{ $tahun->nama }} - {{ ucfirst($tahun->semester) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="w-full md:max-w-sm">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Program Studi</label>
                <select name="program_studi_id" class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    <option value="">Semua program studi</option>
                    @foreach($programStudis as $prodi)
                        <option value="{{ $prodi->id }}" @selected($programStudiDipilih?->id === $prodi->id)>
                            {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white transition hover:bg-emerald-700">
                Tampilkan
            </button>

            <a href="{{ route('baak.laporan.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                Reset
            </a>
        </form>

        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('baak.laporan.export', ['type' => 'krs', 'tahun_akademik_id' => $tahunDipilih?->id, 'program_studi_id' => $programStudiDipilih?->id]) }}" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                Export Rekap KRS
            </a>
            <a href="{{ route('baak.laporan.export', ['type' => 'nilai', 'tahun_akademik_id' => $tahunDipilih?->id, 'program_studi_id' => $programStudiDipilih?->id]) }}" class="rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Export Rekap Nilai
            </a>
            <a href="{{ route('baak.laporan.export', ['type' => 'presensi', 'tahun_akademik_id' => $tahunDipilih?->id, 'program_studi_id' => $programStudiDipilih?->id]) }}" class="rounded-xl bg-amber-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-amber-600">
                Export Rekap Presensi
            </a>
        </div>
    </section>

    <section class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total KRS</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $stats['total_krs'] }}</h2>
        </div>
        <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">KRS Diajukan</p>
            <h2 class="mt-2 text-3xl font-extrabold text-amber-600">{{ $stats['krs_diajukan'] }}</h2>
        </div>
        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">KRS Disetujui</p>
            <h2 class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $stats['krs_disetujui'] }}</h2>
        </div>
        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Rata Nilai</p>
            <h2 class="mt-2 text-3xl font-extrabold text-blue-600">{{ number_format($stats['rata_nilai'], 2) }}</h2>
        </div>
        <div class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Mahasiswa Terlibat</p>
            <h2 class="mt-2 text-3xl font-extrabold text-purple-600">{{ $stats['mahasiswa_terlibat'] }}</h2>
        </div>
        <div class="rounded-2xl border border-cyan-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Kelas</p>
            <h2 class="mt-2 text-3xl font-extrabold text-cyan-600">{{ $stats['total_kelas'] }}</h2>
        </div>
        <div class="rounded-2xl border border-rose-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelas Penuh</p>
            <h2 class="mt-2 text-3xl font-extrabold text-rose-600">{{ $stats['kelas_penuh'] }}</h2>
        </div>
        <div class="rounded-2xl border border-lime-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Persentase Hadir</p>
            <h2 class="mt-2 text-3xl font-extrabold text-lime-600">{{ number_format($stats['persentase_hadir'], 2) }}%</h2>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Tren KRS per Semester</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Perbandingan pengajuan dan persetujuan KRS lintas periode.</p>
                </div>
                <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Analytics</span>
            </div>
            <div class="mt-5 h-80">
                <canvas id="trenKrsChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Distribusi Nilai Huruf</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Sebaran mutu nilai mahasiswa pada filter aktif.</p>
                </div>
                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">Mutu Nilai</span>
            </div>
            <div class="mt-5 h-80">
                <canvas id="distribusiNilaiChart"></canvas>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Rata Nilai per Prodi</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Bandingkan performa akademik antar program studi.</p>
                </div>
            </div>
            <div class="mt-5 h-72">
                <canvas id="nilaiProdiChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Status Mahasiswa</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Pantau distribusi aktif, cuti, lulus, dan nonaktif.</p>
                </div>
            </div>
            <div class="mt-5 h-72">
                <canvas id="statusMahasiswaChart"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Status Presensi Mahasiswa</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Ringkasan hadir, izin, sakit, dan alfa.</p>
                </div>
            </div>
            <div class="mt-5 h-72">
                <canvas id="presensiMahasiswaChart"></canvas>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Ringkasan Per Program Studi</h2>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[720px] text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                            <th class="py-3">Program Studi</th>
                            <th class="py-3 text-center">Mahasiswa</th>
                            <th class="py-3 text-center">Kelas</th>
                            <th class="py-3 text-center">KRS Disetujui</th>
                            <th class="py-3 text-center">Rata Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ringkasanProdi as $row)
                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                <td class="py-3 font-semibold text-slate-800 dark:text-white">{{ $row->nama_prodi }}</td>
                                <td class="py-3 text-center text-slate-600 dark:text-slate-300">{{ $row->total_mahasiswa }}</td>
                                <td class="py-3 text-center text-slate-600 dark:text-slate-300">{{ $row->total_kelas }}</td>
                                <td class="py-3 text-center text-slate-600 dark:text-slate-300">{{ $row->krs_disetujui }}</td>
                                <td class="py-3 text-center font-semibold text-blue-600">{{ number_format((float) ($row->rata_nilai ?? 0), 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-500 dark:text-slate-400">Belum ada data program studi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Top Mahasiswa Berdasarkan Nilai</h2>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[520px] text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                            <th class="py-3">Mahasiswa</th>
                            <th class="py-3 text-center">Rata Nilai</th>
                            <th class="py-3 text-center">Total SKS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topMahasiswa as $row)
                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                <td class="py-3">
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $row->nama }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $row->nim }}</p>
                                </td>
                                <td class="py-3 text-center font-semibold text-emerald-600">{{ number_format($row->rata_nilai, 2) }}</td>
                                <td class="py-3 text-center text-slate-600 dark:text-slate-300">{{ $row->total_sks }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-500 dark:text-slate-400">Belum ada data nilai untuk ditampilkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Rekap Aktivitas Dosen</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Menggambarkan aktivitas pertemuan kelas sebagai indikator presensi operasional dosen.</p>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[640px] text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                            <th class="py-3">Dosen</th>
                            <th class="py-3 text-center">Total Pertemuan</th>
                            <th class="py-3 text-center">Sesi Dibuka</th>
                            <th class="py-3 text-center">Sesi Ditutup</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapAktivitasDosen as $row)
                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                <td class="py-3 font-semibold text-slate-800 dark:text-white">{{ $row->nama }}</td>
                                <td class="py-3 text-center text-slate-600 dark:text-slate-300">{{ $row->total_pertemuan }}</td>
                                <td class="py-3 text-center text-amber-600">{{ $row->sesi_dibuka }}</td>
                                <td class="py-3 text-center text-emerald-600">{{ $row->sesi_ditutup }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-500 dark:text-slate-400">Belum ada aktivitas pertemuan dosen untuk dianalisis.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Rekap Nilai Per Kelas</h2>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[640px] text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                            <th class="py-3">Kelas</th>
                            <th class="py-3 text-center">Rata Nilai</th>
                            <th class="py-3 text-center">Nilai A</th>
                            <th class="py-3 text-center">Remedial</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapNilaiPerKelas as $row)
                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                <td class="py-3">
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $row->kode_mk }} - {{ $row->nama_mk }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Kelas {{ $row->nama_kelas }}</p>
                                </td>
                                <td class="py-3 text-center font-semibold text-emerald-600">{{ number_format($row->rata_nilai, 2) }}</td>
                                <td class="py-3 text-center text-slate-600 dark:text-slate-300">{{ $row->total_a }}</td>
                                <td class="py-3 text-center text-rose-600">{{ $row->total_remedial }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-500 dark:text-slate-400">Belum ada data nilai per kelas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Rekap Presensi Per Kelas</h2>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[700px] text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                            <th class="py-3">Kelas</th>
                            <th class="py-3 text-center">Total</th>
                            <th class="py-3 text-center">Hadir</th>
                            <th class="py-3 text-center">Izin</th>
                            <th class="py-3 text-center">Sakit</th>
                            <th class="py-3 text-center">Alfa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapPresensiPerKelas as $row)
                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                <td class="py-3">
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $row->kode_mk }} - {{ $row->nama_mk }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Kelas {{ $row->nama_kelas }}</p>
                                </td>
                                <td class="py-3 text-center text-slate-600 dark:text-slate-300">{{ $row->total_presensi }}</td>
                                <td class="py-3 text-center font-semibold text-emerald-600">{{ $row->total_hadir }}</td>
                                <td class="py-3 text-center text-amber-600">{{ $row->total_izin }}</td>
                                <td class="py-3 text-center text-blue-600">{{ $row->total_sakit }}</td>
                                <td class="py-3 text-center text-rose-600">{{ $row->total_alfa }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-500 dark:text-slate-400">Belum ada data presensi per kelas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
                plugins: {
                    legend: { labels: { color: chartTextColor } }
                },
                scales: {
                    x: {
                        ticks: { color: chartTextColor },
                        grid: { display: false }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { color: chartTextColor, precision: 0 },
                        grid: { color: chartGridColor }
                    }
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
                datasets: [{
                    data,
                    backgroundColor: colors,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: chartTextColor }
                    }
                }
            }
        });
    };

    buildBarChart('trenKrsChart',
        @json($trenKrsPerSemester->map(fn ($item) => $item->nama . ' - ' . ucfirst($item->semester))->values()),
        [
            {
                label: 'Total KRS',
                data: @json($trenKrsPerSemester->pluck('total_krs')),
                backgroundColor: 'rgba(59, 130, 246, 0.82)',
                borderRadius: 12,
            },
            {
                label: 'Disetujui',
                data: @json($trenKrsPerSemester->pluck('total_disetujui')),
                backgroundColor: 'rgba(16, 185, 129, 0.82)',
                borderRadius: 12,
            },
            {
                label: 'Diajukan',
                data: @json($trenKrsPerSemester->pluck('total_diajukan')),
                backgroundColor: 'rgba(245, 158, 11, 0.82)',
                borderRadius: 12,
            }
        ]
    );

    buildDoughnutChart('distribusiNilaiChart',
        @json($distribusiNilaiHuruf->pluck('nilai_huruf')),
        @json($distribusiNilaiHuruf->pluck('total')),
        ['#10b981', '#3b82f6', '#f59e0b', '#f97316', '#ef4444', '#8b5cf6']
    );

    buildBarChart('nilaiProdiChart',
        @json($distribusiNilaiPerProdi->pluck('nama_prodi')),
        [{
            label: 'Rata Nilai',
            data: @json($distribusiNilaiPerProdi->map(fn ($item) => (float) ($item->rata_nilai ?? 0))->values()),
            backgroundColor: 'rgba(14, 165, 233, 0.82)',
            borderRadius: 12,
        }]
    );

    buildDoughnutChart('statusMahasiswaChart',
        @json($statusMahasiswa->pluck('status')),
        @json($statusMahasiswa->pluck('total')),
        ['#10b981', '#f59e0b', '#3b82f6', '#ef4444', '#8b5cf6', '#64748b']
    );

    buildDoughnutChart('presensiMahasiswaChart',
        @json($rekapPresensiMahasiswa->pluck('status')),
        @json($rekapPresensiMahasiswa->pluck('total')),
        ['#10b981', '#f59e0b', '#3b82f6', '#ef4444', '#64748b']
    );
</script>
@endsection
