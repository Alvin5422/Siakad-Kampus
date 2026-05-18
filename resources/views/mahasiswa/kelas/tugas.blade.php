@extends('layouts.mahasiswa')

@section('title', 'Tugas Kuliah')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-emerald-700/30 bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-xl">
        <p class="text-sm text-emerald-100">Tugas Kuliah</p>

        <h1 class="mt-1 text-2xl font-extrabold md:text-3xl">
            {{ $kelas->mataKuliah->nama_mk ?? '-' }}
        </h1>

        <p class="mt-2 text-sm text-emerald-100">
            {{ $kelas->mataKuliah->kode_mk ?? '-' }} &middot;
            @if($kelas->dosen)
                <a href="{{ route('directory.dosen.show', $kelas->dosen) }}" class="font-semibold text-white underline decoration-white/40 underline-offset-4">
                    {{ $kelas->dosen->nama_lengkap_dengan_gelar ?: $kelas->dosen->nama }}
                </a>
            @else
                Dosen belum tersedia
            @endif
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-6 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Tugas</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Tugas yang dipublikasikan dosen untuk kelas ini.
                </p>
            </div>

            <a href="{{ route('mahasiswa.kelas.index') }}"
               class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                Kembali
            </a>
        </div>

        <div class="space-y-4">
            @forelse($kelas->tugasKuliahs as $tugas)
                @php
                    $pengumpulan = $tugas->pengumpulanTugas->first();
                    $sudahKumpul = ! is_null($pengumpulan);
                    $deadlineLewat = $tugas->deadline && now()->greaterThan($tugas->deadline);
                @endphp

                <div class="rounded-2xl border border-amber-100 bg-amber-50/30 p-5 dark:border-slate-800 dark:bg-slate-800/50">
                    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                                    Pertemuan {{ $tugas->pertemuan ?? '-' }}
                                </span>

                                @if($sudahKumpul)
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">Sudah Dikumpul</span>
                                @elseif($deadlineLewat)
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">Deadline Lewat</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-700">Belum Dikumpul</span>
                                @endif
                            </div>

                            <h3 class="mt-3 text-base font-bold text-slate-800 dark:text-white">{{ $tugas->judul }}</h3>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                {{ $tugas->deskripsi ?? 'Tidak ada deskripsi.' }}
                            </p>

                            <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">
                                <span class="font-semibold">Deadline:</span>
                                {{ $tugas->deadline ? $tugas->deadline->format('d M Y H:i') : 'Tidak dibatasi' }}
                            </p>

                            @if($sudahKumpul)
                                <p class="mt-2 text-sm text-emerald-700 dark:text-emerald-300">
                                    Dikumpulkan: {{ $pengumpulan->submitted_at ? $pengumpulan->submitted_at->format('d M Y H:i') : '-' }}
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @if($sudahKumpul)
                                <a href="{{ route('mahasiswa.kelas.tugas.kumpulkan', [$kelas->id, $tugas->id]) }}"
                                   class="rounded-xl border border-emerald-200 px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">
                                    Lihat Jawaban
                                </a>
                            @elseif(! $deadlineLewat)
                                <a href="{{ route('mahasiswa.kelas.tugas.kumpulkan', [$kelas->id, $tugas->id]) }}"
                                   class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                    Kumpulkan
                                </a>
                            @else
                                <span class="rounded-xl bg-red-100 px-4 py-2 text-sm font-semibold text-red-700">Ditutup</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-amber-200 bg-amber-50/40 p-10 text-center dark:border-slate-700 dark:bg-slate-800/40">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-100 text-lg font-bold text-amber-700">
                        TG
                    </div>

                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">Belum Ada Tugas</h3>

                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Dosen belum memberikan tugas untuk kelas ini. Pantau kelas secara berkala agar tidak tertinggal saat tugas dipublikasikan.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
