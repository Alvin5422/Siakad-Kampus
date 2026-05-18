@extends('layouts.mahasiswa')

@section('title', 'Dashboard Mahasiswa')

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
    <section class="relative overflow-hidden rounded-3xl bg-[radial-gradient(circle_at_top_left,_rgba(253,230,138,0.25),_transparent_30%),linear-gradient(135deg,#052e16_0%,#0f766e_45%,#b45309_100%)] p-6 text-white shadow-sm">
        <div class="pointer-events-none absolute -right-10 top-0 h-40 w-40 rounded-full bg-white/10 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-0 h-32 w-32 rounded-full bg-amber-300/20 blur-2xl"></div>

        <div class="relative grid gap-6 lg:grid-cols-[1.8fr_1fr]">
            <div>
                <p class="text-sm text-emerald-100">Selamat datang</p>
                <h1 class="mt-2 text-3xl font-bold">{{ $mahasiswa->nama ?? auth()->user()->name }}</h1>
                <p class="mt-3 max-w-3xl text-sm text-emerald-50/90">
                    Pantau KRS, kelas hari ini, tugas mendekat, dan progres akademik semester berjalan dari satu panel mahasiswa.
                </p>

                <div class="mt-4 flex flex-wrap gap-3 text-sm">
                    <span class="rounded-full border border-white/15 bg-white/15 px-3 py-1">NIM {{ $mahasiswa->nim ?? '-' }}</span>
                    <span class="rounded-full border border-white/15 bg-white/15 px-3 py-1">{{ $mahasiswa->programStudi->nama_prodi ?? 'Prodi belum tersedia' }}</span>
                    <span class="rounded-full border border-amber-200/20 bg-amber-300/20 px-3 py-1">
                        {{ $tahunAktif ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : 'Tahun akademik belum aktif' }}
                    </span>
                </div>
            </div>

            <div class="grid gap-3 rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                <div>
                    <p class="text-xs uppercase tracking-[0.24em] text-emerald-100/70">Ringkasan Hari Ini</p>
                    <p class="mt-2 text-2xl font-bold">{{ $kelasHariIni->count() }} kelas terjadwal</p>
                    <p class="mt-1 text-sm text-emerald-50/80">
                        {{ $tugasTerdekat->where('sudah_dikumpulkan', false)->count() }} tugas mendekat belum dikumpulkan.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        <div class="text-emerald-100/80">Presensi</div>
                        <div class="mt-1 text-2xl font-bold">{{ $presensiPersen }}%</div>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        <div class="text-emerald-100/80">SKS Aktif</div>
                        <div class="mt-1 text-2xl font-bold">{{ $totalSks }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Status KRS</p>
            <p class="mt-3 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $krsSemester ? ucfirst($krsSemester->status) : 'Belum Ada' }}</p>
            <p class="mt-2 text-xs text-emerald-600 dark:text-emerald-300">Pantau proses pengajuan semester aktif</p>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total SKS</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $totalSks }}</p>
            <p class="mt-2 text-xs text-blue-600 dark:text-blue-300">Dari KRS yang sudah disetujui</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelas Hari Ini</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $kelasHariIni->count() }}</p>
            <p class="mt-2 text-xs text-amber-600 dark:text-amber-300">Jadwal yang perlu Anda ikuti hari ini</p>
        </div>

        <div class="rounded-2xl border border-cyan-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Presensi Hadir</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $presensiPersen }}%</p>
            <p class="mt-2 text-xs text-cyan-600 dark:text-cyan-300">Persentase hadir dari presensi yang tercatat</p>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.15fr_1fr]">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Status Akademik Semester Ini</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Informasi utama yang memengaruhi akses KRS dan aktivitas belajar Anda.</p>
                </div>
                <a href="{{ route('mahasiswa.krs.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Buka KRS</a>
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
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Tugas Terdekat</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Cek deadline agar tidak ada tugas yang lewat tanpa disadari.</p>
            </div>

            <div class="space-y-3">
                @forelse($tugasTerdekat as $tugas)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $tugas->judul }}</p>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $tugas->kelasKuliah?->mataKuliah?->nama_mk ?? '-' }} • {{ $tugas->kelasKuliah?->nama_kelas ?? '-' }}
                                </p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $tugas->sudah_dikumpulkan ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-200' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-200' }}">
                                {{ $tugas->sudah_dikumpulkan ? 'Sudah' : 'Belum' }}
                            </span>
                        </div>
                        <div class="mt-3 flex items-center justify-between">
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $tugas->deadline?->translatedFormat('d M Y, H:i') }}</p>
                            <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">{{ $tugas->deadline?->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-5 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        Tidak ada tugas aktif yang mendekat saat ini.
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
                    <p class="text-sm text-slate-500 dark:text-slate-400">Jadwal kelas dari KRS yang sudah disetujui semester berjalan.</p>
                </div>
                <a href="{{ route('mahasiswa.kelas.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Ruang Kelas</a>
            </div>

            <div class="space-y-3">
                @forelse($kelasHariIni as $detail)
                    @php($kelas = $detail->kelasKuliah)
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $kelas->mataKuliah?->nama_mk ?? '-' }}</p>
                                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $kelas->nama_kelas ?? '-' }} • {{ $kelas->dosen->nama ?? 'Dosen belum tersedia' }}</p>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $kelas->hari ?? '-' }}, {{ $kelas->jam_mulai ?? '-' }} - {{ $kelas->jam_selesai ?? '-' }}</p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    @if(($kelas->mode_pertemuan ?? 'offline') === 'online')
                                        bg-blue-100 text-blue-700 dark:bg-blue-950/40 dark:text-blue-200
                                    @elseif(($kelas->mode_pertemuan ?? 'offline') === 'hybrid')
                                        bg-amber-100 text-amber-700 dark:bg-amber-950/40 dark:text-amber-200
                                    @else
                                        bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200
                                    @endif
                                ">
                                    {{ ucfirst($kelas->mode_pertemuan ?? 'offline') }}
                                </span>
                                <a href="{{ route('mahasiswa.kelas.presensi', $kelas) }}" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                    Buka Kelas
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 p-6 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                        Tidak ada kelas terjadwal hari ini atau KRS belum disetujui.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Ringkasan Mahasiswa</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Status cepat untuk memantau progres akademik Anda.</p>
                </div>

                <div class="space-y-3">
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <p class="text-xs text-slate-500 dark:text-slate-400">Jenis Mahasiswa</p>
                        <p class="mt-1 font-semibold text-slate-900 dark:text-white">{{ strtoupper($mahasiswa->jenis_mahasiswa ?? 'reguler') }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <p class="text-xs text-slate-500 dark:text-slate-400">Status Biodata</p>
                        <p class="mt-1 font-semibold text-slate-900 dark:text-white">{{ ucfirst($mahasiswa->status ?? 'aktif') }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <p class="text-xs text-slate-500 dark:text-slate-400">Dosen Wali</p>
                        <p class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $mahasiswa->dosenWali->nama ?? 'Belum ditetapkan' }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Akses Cepat</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Menu yang paling sering dipakai mahasiswa setiap hari.</p>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('mahasiswa.krs.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                        <p class="font-semibold text-slate-900 dark:text-white">KRS Online</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Susun, simpan draft, dan ajukan KRS.</p>
                    </a>
                    <a href="{{ route('mahasiswa.khs.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                        <p class="font-semibold text-slate-900 dark:text-white">KHS</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Lihat hasil studi per semester.</p>
                    </a>
                    <a href="{{ route('mahasiswa.transkrip.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                        <p class="font-semibold text-slate-900 dark:text-white">Transkrip</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Pantau akumulasi nilai seluruh semester.</p>
                    </a>
                    <a href="{{ route('mahasiswa.kelas.index') }}" class="block rounded-2xl border border-slate-200 p-4 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800">
                        <p class="font-semibold text-slate-900 dark:text-white">Ruang Kelas</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Buka materi, tugas, dan presensi per kelas.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
