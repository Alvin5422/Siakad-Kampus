@extends('layouts.dosen')

@section('title', 'Dashboard Dosen')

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
    <section class="relative overflow-hidden rounded-3xl bg-[radial-gradient(circle_at_top_left,_rgba(190,242,100,0.24),_transparent_30%),linear-gradient(135deg,#052e16_0%,#166534_48%,#0f766e_100%)] p-6 text-white shadow-sm">
        <div class="pointer-events-none absolute -right-10 top-0 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-0 h-32 w-32 rounded-full bg-lime-300/20 blur-2xl"></div>

        <div class="relative grid gap-6 lg:grid-cols-[1.8fr_1fr]">
            <div>
                <p class="text-sm text-emerald-100">Selamat datang kembali</p>
                <h1 class="mt-2 text-3xl font-bold">{{ $dosen->nama ?? auth()->user()->name }}</h1>
                <p class="mt-3 max-w-3xl text-sm text-emerald-50/90">
                    Kelola kelas, presensi, tugas, dan penilaian semester berjalan dari panel kerja dosen.
                </p>
                <div class="mt-4 flex flex-wrap gap-3 text-sm">
                    <span class="rounded-full border border-white/15 bg-white/15 px-3 py-1">{{ now()->translatedFormat('l, d F Y') }}</span>
                    <span class="rounded-full border border-emerald-200/20 bg-emerald-300/20 px-3 py-1">Hari mengajar: {{ $hariIni }}</span>
                </div>
            </div>

            <div class="grid gap-3 rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                <div>
                    <p class="text-xs uppercase tracking-[0.24em] text-emerald-100/70">Fokus Hari Ini</p>
                    <p class="mt-2 text-2xl font-bold">{{ $pengumpulanMenungguNilai }} pengumpulan menunggu penilaian</p>
                    <p class="mt-1 text-sm text-emerald-50/80">
                        {{ $presensiDibuka }} sesi presensi sedang dibuka untuk mahasiswa.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        <div class="text-emerald-100/80">Kelas Hari Ini</div>
                        <div class="mt-1 text-2xl font-bold">{{ $kelasHariIni->count() }}</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        <div class="text-emerald-100/80">Deadline Dekat</div>
                        <div class="mt-1 text-2xl font-bold">{{ $deadlineTerdekat->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelas Mengajar</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $totalKelas }}</p>
            <p class="mt-2 text-xs text-emerald-600 dark:text-emerald-300">Kelas aktif yang Anda ampu</p>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Mahasiswa</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $totalMahasiswa }}</p>
            <p class="mt-2 text-xs text-blue-600 dark:text-blue-300">Akumulasi peserta dari seluruh kelas</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Tugas Aktif</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $totalTugas }}</p>
            <p class="mt-2 text-xs text-amber-600 dark:text-amber-300">Tugas yang sudah diterbitkan ke mahasiswa</p>
        </div>

        <div class="rounded-2xl border border-cyan-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Presensi Dibuka</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $presensiDibuka }}</p>
            <p class="mt-2 text-xs text-cyan-600 dark:text-cyan-300">Sesi presensi aktif yang perlu dipantau</p>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.15fr_1fr]">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Status Operasional Dosen</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Kontrol yang memengaruhi penilaian dan aktivitas kelas Anda.</p>
                </div>
                <a href="{{ route('dosen.nilai.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Buka Nilai</a>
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
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Deadline Tugas Terdekat</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Jaga ritme kelas dan penilaian mahasiswa.</p>
            </div>

            <div class="space-y-3">
                @forelse($deadlineTerdekat as $tugas)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <p class="font-semibold text-slate-900 dark:text-white">{{ $tugas->judul }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            {{ $tugas->kelasKuliah?->mataKuliah?->nama_mk ?? '-' }} • {{ $tugas->kelasKuliah?->nama_kelas ?? '-' }}
                        </p>
                        <div class="mt-3 flex items-center justify-between">
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $tugas->deadline?->translatedFormat('d M Y, H:i') }}</p>
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-950/40 dark:text-amber-200">
                                {{ $tugas->deadline?->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        Belum ada deadline tugas aktif yang mendekat.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.45fr_1fr]">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Kelas Hari Ini</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Jadwal mengajar hari ini berdasarkan kelas yang Anda ampu.</p>
                </div>
                <a href="{{ route('dosen.kelas.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat Semua</a>
            </div>

            <div class="space-y-3">
                @forelse($kelasHariIni as $kelas)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $kelas->mataKuliah?->nama_mk ?? '-' }}</p>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $kelas->nama_kelas }} • {{ $kelas->programStudi?->nama_prodi ?? '-' }}
                                </p>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                                    {{ $kelas->jam_mulai }} - {{ $kelas->jam_selesai }} • {{ $kelas->ruangan ?? 'Ruang belum diatur' }}
                                </p>
                            </div>
                            <a href="{{ route('dosen.kelas.presensi', $kelas) }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                Buka Presensi
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        Tidak ada jadwal mengajar untuk hari ini.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Kelas Terbaru</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Daftar kelas aktif yang baru atau paling baru diakses.</p>
                </div>

                <div class="space-y-3">
                    @forelse($kelasTerbaru as $kelas)
                        <a href="{{ route('dosen.kelas.nilai', $kelas) }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                            <p class="font-semibold text-slate-900 dark:text-white">{{ $kelas->mataKuliah?->nama_mk ?? '-' }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                {{ $kelas->nama_kelas }} • {{ $kelas->hari }} • {{ $kelas->details->count() }} mahasiswa
                            </p>
                        </a>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            Belum ada kelas aktif yang terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Aksi Cepat</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Shortcut untuk ritme kerja dosen sehari-hari.</p>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('dosen.kelas.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                        <p class="font-semibold text-slate-900 dark:text-white">Ruang Kelas</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Masuk ke kelas, materi, tugas, dan presensi.</p>
                    </a>
                    <a href="{{ route('dosen.nilai.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                        <p class="font-semibold text-slate-900 dark:text-white">Monitoring Nilai</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Pantau progres input nilai seluruh kelas.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
