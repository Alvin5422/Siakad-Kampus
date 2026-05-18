@extends('layouts.dosen')

@section('title', 'Presensi Kelas')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="rounded-3xl bg-gradient-to-r from-emerald-950 via-green-800 to-amber-400 p-6 text-white shadow-xl border border-emerald-700/30">
        <p class="text-sm text-emerald-100">Presensi Dosen</p>

        <h1 class="text-2xl md:text-3xl font-extrabold mt-1">
            {{ $kelas->mataKuliah->nama_mk ?? '-' }}
        </h1>

        <p class="text-sm text-emerald-100 mt-2">
            {{ $kelas->nama_kelas }} • {{ $kelas->programStudi->nama_prodi ?? '-' }}
        </p>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-100 text-emerald-700 border border-emerald-200 text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Buat Pertemuan --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800 dark:text-white">
            Buka Pertemuan Presensi
        </h2>

        <form method="POST"
              action="{{ route('dosen.kelas.presensi.store', $kelas->id) }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                    Pertemuan
                </label>
                <input type="number"
                       name="pertemuan"
                       min="1"
                       value="{{ old('pertemuan') }}"
                       class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                    Tanggal
                </label>
                <input type="date"
                       name="tanggal"
                       value="{{ old('tanggal', now()->toDateString()) }}"
                       class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                    Topik
                </label>
                <input type="text"
                       name="topik"
                       value="{{ old('topik') }}"
                       placeholder="Contoh: Pengenalan CSS"
                       class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </div>

            <div class="md:col-span-4">
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                    Catatan
                </label>
                <textarea name="catatan"
                          rows="3"
                          placeholder="Catatan opsional"
                          class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('catatan') }}</textarea>
            </div>

            <div class="md:col-span-4 flex justify-end">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                    Buka Presensi
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Pertemuan --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                    Daftar Pertemuan
                </h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Kelola status presensi kelas ini.
                </p>
            </div>

            <a href="{{ route('dosen.kelas.index') }}"
               class="px-4 py-2 rounded-xl border border-emerald-200 text-emerald-700 text-sm font-semibold hover:bg-emerald-50 transition">
                Kembali
            </a>
        </div>

        <div class="space-y-3">
            @forelse($kelas->presensiPertemuans->sortBy('pertemuan') as $pertemuan)
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        <div>
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                    Pertemuan {{ $pertemuan->pertemuan }}
                                </span>

                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    {{ $pertemuan->status === 'dibuka'
                                        ? 'bg-emerald-100 text-emerald-700'
                                        : 'bg-slate-100 text-slate-700' }}">
                                    {{ ucfirst($pertemuan->status) }}
                                </span>

                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                    Hadir: {{ $pertemuan->presensiMahasiswas->where('status', 'hadir')->count() }}
                                </span>
                            </div>

                            <h3 class="font-bold text-slate-800 dark:text-white mt-3">
                                {{ $pertemuan->topik ?? 'Topik belum diisi' }}
                            </h3>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                {{ $pertemuan->tanggal?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <form method="POST"
                              action="{{ route('dosen.kelas.presensi.status', [$kelas->id, $pertemuan->id]) }}">
                            @csrf
                            @method('PATCH')

                            <input type="hidden"
                                   name="status"
                                   value="{{ $pertemuan->status === 'dibuka' ? 'ditutup' : 'dibuka' }}">

                            <button type="submit"
                                    class="px-4 py-2 rounded-xl text-sm font-bold transition
                                    {{ $pertemuan->status === 'dibuka'
                                        ? 'bg-red-600 text-white hover:bg-red-700'
                                        : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                                {{ $pertemuan->status === 'dibuka' ? 'Tutup Presensi' : 'Buka Lagi' }}
                            </button>
                        </form>

                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Belum ada pertemuan presensi. Silakan buat dulu, karena mahasiswa tidak bisa hadir ke sesuatu yang belum ada. Mengejutkan.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection