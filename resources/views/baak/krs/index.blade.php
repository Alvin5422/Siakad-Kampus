@extends('layouts.baak')

@section('title', 'Validasi KRS BAAK')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-sm">
        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-sm text-emerald-100">
                    Panel Akademik
                </p>

                <h1 class="text-3xl font-bold mt-2">
                    Validasi KRS
                </h1>

                <p class="text-emerald-50 mt-2 max-w-2xl">
                    Kelola pengajuan KRS mahasiswa yang menunggu persetujuan BAAK.
                </p>
            </div>

            <div class="rounded-2xl bg-white/10 border border-white/20 px-5 py-4 backdrop-blur-sm text-center">
                <p class="text-xs text-emerald-100 uppercase tracking-wider">
                    Pending
                </p>

                <p class="text-3xl font-extrabold mt-1">
                    {{ $krsList->total() }}
                </p>
            </div>
        </div>
    </section>

    {{-- Alert --}}
    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Table --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6">

        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                    Daftar Pengajuan KRS
                </h2>

                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Menampilkan data KRS berstatus diajukan.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('baak.krs.index', ['status' => 'semua']) }}"
                class="px-3 py-1 rounded-full text-xs font-semibold {{ $status === 'semua' ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600' }}">
                    Semua {{ $statusCounts['semua'] ?? 0 }}
                </a>

                <a href="{{ route('baak.krs.index', ['status' => 'diajukan']) }}"
                class="px-3 py-1 rounded-full text-xs font-semibold {{ $status === 'diajukan' ? 'bg-orange-600 text-white' : 'bg-orange-100 text-orange-700' }}">
                    Diajukan {{ $statusCounts['diajukan'] ?? 0 }}
                </a>

                <a href="{{ route('baak.krs.index', ['status' => 'disetujui']) }}"
                class="px-3 py-1 rounded-full text-xs font-semibold {{ $status === 'disetujui' ? 'bg-emerald-600 text-white' : 'bg-emerald-100 text-emerald-700' }}">
                    Disetujui {{ $statusCounts['disetujui'] ?? 0 }}
                </a>

                <a href="{{ route('baak.krs.index', ['status' => 'ditolak']) }}"
                class="px-3 py-1 rounded-full text-xs font-semibold {{ $status === 'ditolak' ? 'bg-red-600 text-white' : 'bg-red-100 text-red-700' }}">
                    Ditolak {{ $statusCounts['ditolak'] ?? 0 }}
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-sm">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-left text-slate-500 dark:text-slate-400">
                        <th class="py-3 px-3">Mahasiswa</th>
                        <th class="py-3 px-3">NIM</th>
                        <th class="py-3 px-3">Program Studi</th>
                        <th class="py-3 px-3">Semester</th>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($krsList as $item)
                        <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">

                            <td class="py-4 px-3 font-semibold text-slate-800 dark:text-white">
                                {{ $item->mahasiswa->nama ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $item->mahasiswa->nim ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $item->mahasiswa->programStudi->nama_prodi ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $item->tahunAkademik->nama ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-slate-500 dark:text-slate-400">
                                {{ $item->created_at->translatedFormat('d M Y') }}
                            </td>

                            <td class="py-4 px-3">
                                @php
                                    $statusClass = match ($item->status) {
                                        'diajukan' => 'bg-orange-100 text-orange-700',
                                        'disetujui' => 'bg-emerald-100 text-emerald-700',
                                        'ditolak' => 'bg-red-100 text-red-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="py-4 px-3 text-right">
                                <a href="{{ route('baak.krs.show', $item->id) }}"
                                   class="inline-flex items-center px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">
                                    Detail
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada data KRS untuk filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $krsList->links() }}
        </div>

    </section>

</div>
@endsection
