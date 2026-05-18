@extends('layouts.mahasiswa')

@section('title', 'Kumpulkan Tugas')

@section('content')
<div class="space-y-6">

    <div class="rounded-3xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-xl">
        <p class="text-sm text-emerald-100">Pengumpulan Tugas</p>

        <h1 class="text-2xl md:text-3xl font-extrabold mt-1">
            {{ $tugas->judul }}
        </h1>

        <p class="text-sm text-emerald-100 mt-2">
            {{ $kelas->mataKuliah->nama_mk ?? '-' }}
        </p>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

        <form method="POST"
              action="{{ route('mahasiswa.kelas.tugas.kumpulkan.store', [$kelas->id, $tugas->id]) }}"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                    Catatan
                </label>

                <textarea name="catatan" rows="4"
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('catatan', $pengumpulan->catatan ?? '') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                    Link Tugas
                </label>

                <input type="url"
                       name="link_url"
                       value="{{ old('link_url', $pengumpulan->link_url ?? '') }}"
                       class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200 mb-2">
                    Upload File
                </label>

                <input type="file"
                       name="file"
                       class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </div>

            <div class="flex gap-3">
                <button type="submit"
                        class="px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition">
                    Simpan Tugas
                </button>

                <a href="{{ route('mahasiswa.kelas.tugas', $kelas->id) }}"
                   class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 dark:text-slate-200">
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>
@endsection