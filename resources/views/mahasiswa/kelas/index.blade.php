@extends('layouts.mahasiswa')

@section('title', 'Ruang Kelas')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl border border-emerald-700/30 bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-xl">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-emerald-100">Portal Pembelajaran</p>
                <h1 class="mt-1 text-2xl font-extrabold md:text-3xl">Ruang Kelas Mahasiswa</h1>
                <p class="mt-2 text-sm text-emerald-100">
                    Semua kelas aktif semester {{ $tahunAktif?->nama ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : '-' }}.
                </p>
            </div>

            <div class="rounded-full border border-amber-200/30 bg-white/15 px-4 py-2 text-sm font-semibold">
                {{ $kelas->count() }} Kelas Aktif
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Status KRS</p>
            <h2 class="mt-2 text-2xl font-extrabold text-emerald-600">
                {{ $krsAktif ? ucfirst($krsAktif->status) : 'Belum Ada' }}
            </h2>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Kelas</p>
            <h2 class="mt-2 text-2xl font-extrabold text-blue-600">{{ $kelas->count() }}</h2>
        </div>

        <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Semester</p>
            <h2 class="mt-2 text-2xl font-extrabold text-amber-600">{{ $tahunAktif?->semester ? ucfirst($tahunAktif->semester) : '-' }}</h2>
        </div>
    </div>

    @include('partials.global.contact-hub', ['contactCards' => $contactCards])

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
        @forelse($kelas as $detail)
            @php
                $item = $detail->kelasKuliah;
                $mode = $item->mode_pertemuan ?? 'offline';
            @endphp

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                            {{ $item->mataKuliah->nama_mk ?? '-' }}
                        </h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ $item->mataKuliah->kode_mk ?? '-' }} &middot; {{ $detail->sks ?? 0 }} SKS
                        </p>
                    </div>

                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                        @if($mode === 'online')
                            bg-blue-100 text-blue-700
                        @elseif($mode === 'hybrid')
                            bg-purple-100 text-purple-700
                        @else
                            bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200
                        @endif
                    ">
                        {{ ucfirst($mode) }}
                    </span>
                </div>

                <div class="mt-5 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                    <p><span class="font-semibold">Dosen:</span> {{ $item->dosen->nama ?? 'Belum ditentukan' }}</p>
                    <p><span class="font-semibold">Jadwal:</span> {{ $item->hari ?? '-' }}, {{ $item->jam_mulai ?? '-' }} - {{ $item->jam_selesai ?? '-' }}</p>
                    <p><span class="font-semibold">Lokasi:</span> {{ $item->ruangan ?? ($mode === 'online' ? 'Online Meeting' : '-') }}</p>
                </div>

                @if($item->dosen)
                    <div class="mt-5 rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 dark:border-slate-800 dark:bg-slate-800/60">
                        <div class="flex items-start gap-4">
                            <div class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-2xl bg-white text-sm font-bold text-emerald-700 dark:bg-slate-700 dark:text-slate-100">
                                @if($item->dosen->user?->profile_photo)
                                    <img src="{{ asset('storage/' . $item->dosen->user->profile_photo) }}" alt="{{ $item->dosen->nama }}" class="h-full w-full object-cover">
                                @else
                                    {{ strtoupper(substr($item->dosen->nama, 0, 1)) }}
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">Profil Dosen Pengampu</p>
                                <a href="{{ route('directory.dosen.show', $item->dosen) }}" class="mt-1 inline-block font-semibold text-emerald-700 transition hover:text-emerald-800 dark:text-emerald-300">
                                    {{ $item->dosen->nama_lengkap_dengan_gelar ?: $item->dosen->nama }}
                                </a>
                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    {{ $item->dosen->jabatan_akademik ?: 'Dosen Pengampu' }} @if($item->dosen->programStudi?->nama_prodi) &middot; {{ $item->dosen->programStudi->nama_prodi }} @endif
                                </p>
                                <div class="mt-2 grid grid-cols-1 gap-2 text-sm text-slate-600 dark:text-slate-300 md:grid-cols-2">
                                    <p><span class="font-semibold">Email:</span> {{ $item->dosen->user?->email ?: '-' }}</p>
                                    <p><span class="font-semibold">Bidang:</span> {{ data_get($item->dosen->profile_data, 'bidang_keahlian', '-') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mt-6 flex flex-wrap gap-3">
                    @if(in_array($mode, ['online', 'hybrid']) && $item->link_online)
                        <a href="{{ $item->link_online }}"
                           target="_blank"
                           class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                            Masuk Kelas
                        </a>
                    @endif

                    <a href="{{ route('mahasiswa.kelas.materi', $item->id) }}"
                       class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        Materi
                    </a>

                    <a href="{{ route('mahasiswa.kelas.tugas', $item->id) }}"
                       class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-600">
                        Tugas
                    </a>

                    <a href="{{ route('mahasiswa.kelas.presensi', $item->id) }}"
                       class="rounded-xl border border-emerald-200 px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">
                        Presensi
                    </a>
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-emerald-200 bg-white p-10 text-center dark:border-slate-700 dark:bg-slate-900 xl:col-span-2">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-100 text-2xl font-bold text-emerald-700">
                    KL
                </div>
                <h2 class="mt-5 text-xl font-bold text-slate-800 dark:text-white">Belum Ada Kelas Aktif</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    KRS Anda belum disetujui atau jadwal kelas belum dipublikasikan. Hubungi dosen wali atau BAAK jika membutuhkan bantuan.
                </p>
            </div>
        @endforelse
    </div>
</div>
@endsection
