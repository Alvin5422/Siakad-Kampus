@extends('layouts.dosen')

@section('title', 'Pusat Nilai')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="rounded-3xl bg-gradient-to-r from-emerald-950 via-green-800 to-amber-400 p-6 text-white shadow-xl border border-emerald-700/30">
        <p class="text-sm text-emerald-100">Akademik Dosen</p>

        <h1 class="text-2xl md:text-3xl font-extrabold mt-1">
            Pusat Input Nilai
        </h1>

        <p class="text-sm text-emerald-100 mt-2">
            Pilih kelas mengajar untuk menginput nilai mahasiswa.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Kelas</p>
            <h3 class="text-3xl font-black text-emerald-600 mt-2">
                {{ $kelas->count() }}
            </h3>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Mahasiswa</p>
            <h3 class="text-3xl font-black text-blue-600 mt-2">
                {{ $kelas->sum(fn($item) => $item->details->count()) }}
            </h3>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelas Sudah Dinilai</p>
            <h3 class="text-3xl font-black text-amber-500 mt-2">
                {{ $kelas->filter(fn($item) => $item->details->count() > 0 && $item->details->every(fn($detail) => $detail->nilai))->count() }}
            </h3>
        </div>
    </div>

    {{-- Daftar Kelas --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                    Daftar Kelas Penilaian
                </h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Klik input nilai untuk membuka daftar mahasiswa pada kelas tersebut.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @forelse($kelas as $item)
                @php
                    $totalMahasiswa = $item->details->count();
                    $sudahDinilai = $item->details->filter(fn($detail) => $detail->nilai)->count();

                    $persen = $totalMahasiswa > 0
                        ? round(($sudahDinilai / $totalMahasiswa) * 100)
                        : 0;
                @endphp

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5 hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1">
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                    {{ $item->mataKuliah->kode_mk ?? '-' }}
                                </span>

                                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                    {{ $item->nama_kelas }}
                                </span>

                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    {{ $persen >= 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $persen >= 100 ? 'Lengkap' : 'Belum Lengkap' }}
                                </span>
                            </div>

                            <h3 class="text-lg font-black text-slate-800 dark:text-white mt-3">
                                {{ $item->mataKuliah->nama_mk ?? '-' }}
                            </h3>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                {{ $item->programStudi->nama_prodi ?? '-' }}
                            </p>

                            <div class="mt-4">
                                <div class="flex justify-between text-xs text-slate-500 dark:text-slate-400 mb-1">
                                    <span>Progress Penilaian</span>
                                    <span>{{ $sudahDinilai }}/{{ $totalMahasiswa }} mahasiswa</span>
                                </div>

                                <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                    <div class="h-full rounded-full bg-emerald-500"
                                         style="width: {{ $persen }}%"></div>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('dosen.kelas.nilai', $item->id) }}"
                           class="shrink-0 px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                            Input Nilai
                        </a>
                    </div>
                </div>
            @empty
                <div class="lg:col-span-2 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Belum ada kelas mengajar. Sistem nilai belum punya korban akademik.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection