@extends('layouts.mahasiswa')

@section('title', 'Presensi Kuliah')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="rounded-3xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-xl border border-emerald-700/30">
        <p class="text-sm text-emerald-100">Presensi Kuliah</p>

        <h1 class="text-2xl md:text-3xl font-extrabold mt-1">
            {{ $kelas->mataKuliah->nama_mk ?? '-' }}
        </h1>

        <p class="text-sm text-emerald-100 mt-2">
            {{ $kelas->mataKuliah->kode_mk ?? '-' }} •
            {{ $kelas->dosen->nama ?? 'Dosen belum tersedia' }}
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-100 text-emerald-700 border border-emerald-200 text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-red-100 text-red-700 border border-red-200 text-sm font-semibold">
            {{ session('error') }}
        </div>
    @endif

    {{-- Card --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                    Daftar Pertemuan
                </h2>

                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Riwayat kehadiran Anda pada kelas ini.
                </p>
            </div>

            <a href="{{ route('mahasiswa.kelas.index') }}"
               class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                Kembali
            </a>
        </div>

        <div class="space-y-4">
            @forelse($kelas->presensiPertemuans as $pertemuan)
                @php
                    $presensi = $pertemuan->presensiMahasiswas->first();
                    $sudahPresensi = !is_null($presensi);
                @endphp

                <div class="rounded-2xl border border-emerald-100 dark:border-slate-800 p-5 bg-emerald-50/30 dark:bg-slate-800/50">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                    Pertemuan {{ $pertemuan->pertemuan }}
                                </span>

                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    {{ $pertemuan->status === 'dibuka'
                                        ? 'bg-emerald-100 text-emerald-700'
                                        : 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($pertemuan->status) }}
                                </span>

                                @if($sudahPresensi)
                                    <span class="px-3 py-1 rounded-full text-xs font-bold
                                        @if($presensi->status === 'hadir')
                                            bg-emerald-100 text-emerald-700
                                        @elseif($presensi->status === 'izin')
                                            bg-blue-100 text-blue-700
                                        @elseif($presensi->status === 'sakit')
                                            bg-amber-100 text-amber-700
                                        @else
                                            bg-red-100 text-red-700
                                        @endif">
                                        {{ ucfirst($presensi->status) }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                        Belum Presensi
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-base font-bold text-slate-800 dark:text-white mt-3">
                                {{ $pertemuan->topik ?? 'Topik belum diisi' }}
                            </h3>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                Tanggal:
                                {{ $pertemuan->tanggal ? $pertemuan->tanggal->format('d M Y') : '-' }}
                            </p>

                            @if($pertemuan->catatan)
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                    {{ $pertemuan->catatan }}
                                </p>
                            @endif

                            @if($sudahPresensi)
                                <p class="text-sm text-emerald-700 dark:text-emerald-300 mt-2">
                                    Waktu presensi:
                                    {{ $presensi->waktu_presensi ? $presensi->waktu_presensi->format('d M Y H:i') : '-' }}
                                </p>

                                @if($presensi->keterangan)
                                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                        Keterangan: {{ $presensi->keterangan }}
                                    </p>
                                @endif
                            @endif
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @if(!$sudahPresensi && $pertemuan->status === 'dibuka')
                            <form method="POST"
                                action="{{ route('mahasiswa.kelas.presensi.isi', [$kelas->id, $pertemuan->id]) }}">
                                @csrf

                                <button type="submit"
                                        class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                                    Isi Presensi
                                </button>
                            </form>
                            @elseif($sudahPresensi)
                                <span class="px-4 py-2 rounded-xl bg-emerald-100 text-emerald-700 text-sm font-semibold">
                                    Selesai
                                </span>
                            @else
                                <span class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 text-sm font-semibold">
                                    Ditutup
                                </span>
                            @endif
                        </div>

                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-amber-200 dark:border-slate-700 p-10 text-center bg-amber-50/40 dark:bg-slate-800/40">
                    <div class="text-5xl mb-4">🧾</div>

                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                        Belum Ada Presensi
                    </h3>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                        Dosen belum membuka presensi untuk kelas ini. Untuk sekali ini, keterlambatan bukan salah mahasiswa.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection