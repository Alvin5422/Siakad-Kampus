@extends('layouts.dosen')

@section('title', 'Pengumpulan Tugas')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="rounded-3xl bg-gradient-to-r from-emerald-950 via-green-800 to-amber-400 p-6 text-white shadow-xl border border-emerald-700/30">
        <p class="text-sm text-emerald-100">Monitoring Pengumpulan</p>

        <h1 class="text-2xl md:text-3xl font-extrabold mt-1">
            {{ $tugas->judul }}
        </h1>

        <p class="text-sm text-emerald-100 mt-2">
            {{ $kelas->mataKuliah->nama_mk ?? '-' }} • {{ $kelas->nama_kelas }}
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-100 text-emerald-700 border border-emerald-200 text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Mahasiswa</p>
            <h3 class="text-3xl font-black text-emerald-600 mt-2">
                {{ $mahasiswaKelas->count() }}
            </h3>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5 shadow-sm">
            <p class="text-sm text-slate-500">Sudah Mengumpulkan</p>
            <h3 class="text-3xl font-black text-blue-600 mt-2">
                {{ $tugas->pengumpulanTugas->count() }}
            </h3>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border p-5 shadow-sm">
            <p class="text-sm text-slate-500">Belum Mengumpulkan</p>
            <h3 class="text-3xl font-black text-amber-500 mt-2">
                {{ $mahasiswaKelas->count() - $tugas->pengumpulanTugas->count() }}
            </h3>
        </div>
    </div>

    {{-- Detail --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                    Daftar Pengumpulan Mahasiswa
                </h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Pantau jawaban, nilai, dan feedback mahasiswa.
                </p>
            </div>

            <a href="{{ route('dosen.kelas.tugas', $kelas->id) }}"
               class="px-4 py-2 rounded-xl border border-emerald-200 text-emerald-700 text-sm font-semibold hover:bg-emerald-50 transition">
                Kembali
            </a>
        </div>

        <div class="space-y-4">
            @forelse($mahasiswaKelas as $mahasiswa)
                @php
                    $pengumpulan = $tugas->pengumpulanTugas
                        ->firstWhere('mahasiswa_id', $mahasiswa->id);

                    $terlambat = $pengumpulan
                        && $tugas->deadline
                        && $pengumpulan->submitted_at
                        && $pengumpulan->submitted_at->gt($tugas->deadline);
                @endphp

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <div class="flex flex-col lg:flex-row lg:justify-between gap-4">

                        <div class="flex-1">
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                    {{ $mahasiswa->nim ?? '-' }}
                                </span>

                                @if($pengumpulan)
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                        Sudah Mengumpulkan
                                    </span>

                                    @if($terlambat)
                                        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                            Terlambat
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                            Tepat Waktu
                                        </span>
                                    @endif
                                @else
                                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                        Belum Mengumpulkan
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-bold text-slate-800 dark:text-white mt-3">
                                {{ $mahasiswa->nama ?? '-' }}
                            </h3>

                            @if($pengumpulan)
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                    Dikumpulkan:
                                    {{ $pengumpulan->submitted_at?->format('d M Y H:i') ?? '-' }}
                                </p>

                                @if($pengumpulan->catatan)
                                    <p class="text-sm text-slate-600 dark:text-slate-300 mt-2">
                                        Catatan: {{ $pengumpulan->catatan }}
                                    </p>
                                @endif

                                <div class="flex flex-wrap gap-2 mt-3">
                                    @if($pengumpulan->file_path)
                                        <a href="{{ asset('storage/'.$pengumpulan->file_path) }}"
                                           target="_blank"
                                           class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                            Download Jawaban
                                        </a>
                                    @endif

                                    @if($pengumpulan->link_url)
                                        <a href="{{ $pengumpulan->link_url }}"
                                           target="_blank"
                                           class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                            Buka Link Jawaban
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>

                        @if($pengumpulan)
                            <form method="POST"
                                  action="{{ route('dosen.kelas.tugas.pengumpulan.nilai', [$kelas->id, $tugas->id, $pengumpulan->id]) }}"
                                  class="w-full lg:w-80 space-y-3">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-1">
                                        Nilai
                                    </label>
                                    <input type="number"
                                           name="nilai"
                                           min="0"
                                           max="100"
                                           step="0.01"
                                           value="{{ old('nilai', $pengumpulan->nilai) }}"
                                           class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-500 mb-1">
                                        Feedback
                                    </label>
                                    <textarea name="feedback"
                                              rows="3"
                                              class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('feedback', $pengumpulan->feedback) }}</textarea>
                                </div>

                                <button type="submit"
                                        class="w-full px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                                    Simpan Nilai
                                </button>
                            </form>
                        @endif

                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Belum ada mahasiswa pada kelas ini. Tugasnya mengambang di alam ide.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection