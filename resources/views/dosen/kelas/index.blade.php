@extends('layouts.dosen')

@section('title', 'Ruang Kelas Dosen')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="rounded-3xl bg-gradient-to-r from-emerald-950 via-green-800 to-amber-400 p-6 text-white shadow-xl border border-emerald-700/30">
        <p class="text-sm text-emerald-100">Portal Dosen</p>

        <h1 class="text-2xl md:text-3xl font-extrabold mt-1">
            Daftar Kelas Mengajar
        </h1>

        <p class="text-sm text-blue-100 mt-2">
            @if($tahunAktif)
                Tahun Akademik {{ $tahunAktif->nama }} • {{ ucfirst($tahunAktif->semester) }}
            @else
                Tahun akademik aktif belum diatur
            @endif
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Kelas</p>
            <h3 class="text-3xl font-black text-blue-600 mt-2">
                {{ $kelas->count() }}
            </h3>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Mahasiswa</p>
            <h3 class="text-3xl font-black text-emerald-600 mt-2">
                {{ $kelas->sum(fn($item) => $item->details->count()) }}
            </h3>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">Dosen</p>
            <h3 class="text-lg font-bold text-slate-800 dark:text-white mt-2">
                {{ $dosen->nama ?? '-' }}
            </h3>
        </div>

    </div>

    {{-- List Kelas --}}
    <div class="space-y-4">

        @forelse($kelas as $item)
            @php
                $mode = $item->mode_pertemuan ?? 'offline';
            @endphp

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">

                    <div class="space-y-3 flex-1">

                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                {{ $item->mataKuliah->kode_mk ?? '-' }}
                            </span>

                            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                {{ $item->nama_kelas }}
                            </span>

                            <span class="px-3 py-1 rounded-full text-xs font-bold
                                @if($mode === 'online')
                                    bg-cyan-100 text-cyan-700
                                @elseif($mode === 'hybrid')
                                    bg-amber-100 text-amber-700
                                @else
                                    bg-slate-100 text-slate-700
                                @endif">
                                {{ ucfirst($mode) }}
                            </span>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold text-slate-800 dark:text-white">
                                {{ $item->mataKuliah->nama_mk ?? '-' }}
                            </h2>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                {{ $item->programStudi->nama_prodi ?? '-' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm">

                            <div class="rounded-xl bg-slate-50 dark:bg-slate-800 px-4 py-3">
                                <p class="text-slate-500 dark:text-slate-400">Jadwal</p>
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $item->hari }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-slate-50 dark:bg-slate-800 px-4 py-3">
                                <p class="text-slate-500 dark:text-slate-400">Jam</p>
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $item->jam_mulai }} - {{ $item->jam_selesai }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-slate-50 dark:bg-slate-800 px-4 py-3">
                                <p class="text-slate-500 dark:text-slate-400">Mahasiswa</p>
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $item->details->count() }} Orang
                                </p>
                            </div>

                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-wrap gap-2 lg:w-56">

                        <a href="{{ route('dosen.kelas.materi', $item->id) }}"
                        class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                            Materi
                        </a>

                        <a href="{{ route('dosen.kelas.presensi', $item->id) }}"
                        class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                            Presensi
                        </a>

                        <a href="{{ route('dosen.kelas.tugas', $item->id) }}"
                        class="px-4 py-2 rounded-xl bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600 transition">
                            Tugas
                        </a>

                        <a href="{{ route('dosen.kelas.nilai', $item->id) }}"
                        class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">
                            Nilai
                        </a>

                    </div>

                </div>
            </div>

        @empty
            <div class="rounded-2xl border border-dashed border-blue-200 dark:border-slate-700 p-10 text-center bg-blue-50/40 dark:bg-slate-800/40">
                <div class="text-5xl mb-4">📘</div>

                <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                    Belum Ada Kelas Mengajar
                </h3>

                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                    Sistem mendeteksi nihil kelas aktif. Tenang, masih ada waktu menikmati kopi kampus.
                </p>
            </div>
        @endforelse

    </div>

</div>
@endsection