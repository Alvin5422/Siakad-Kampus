@extends('layouts.dosen')

@section('title', 'Tugas Kuliah')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="rounded-3xl bg-gradient-to-r from-emerald-950 via-green-800 to-amber-400 p-6 text-white shadow-xl border border-emerald-700/30">
        <p class="text-sm text-emerald-100">Tugas Perkuliahan</p>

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

    {{-- Form Tambah Tugas --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800 dark:text-white">
            Tambah Tugas Baru
        </h2>

        <form method="POST"
              action="{{ route('dosen.kelas.tugas.store', $kelas->id) }}"
              enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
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
                    Deadline
                </label>
                <input type="datetime-local"
                       name="deadline"
                       value="{{ old('deadline') }}"
                       class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                    Judul Tugas
                </label>
                <input type="text"
                       name="judul"
                       value="{{ old('judul') }}"
                       placeholder="Contoh: Tugas 1 - Membuat Halaman Login"
                       class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                       required>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                    Deskripsi / Instruksi
                </label>
                <textarea name="deskripsi"
                          rows="4"
                          placeholder="Tuliskan instruksi tugas..."
                          class="w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">
                    File Tugas
                </label>
                <input type="file"
                       name="file_tugas"
                       class="w-full rounded-xl border border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white p-2">
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    Format: PDF, DOC, DOCX, PPT, PPTX, ZIP, RAR. Maksimal 10MB.
                </p>
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                    Simpan Tugas
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Tugas --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                    Daftar Tugas
                </h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Kelola tugas yang diberikan kepada mahasiswa.
                </p>
            </div>

            <a href="{{ route('dosen.kelas.index') }}"
               class="px-4 py-2 rounded-xl border border-emerald-200 text-emerald-700 text-sm font-semibold hover:bg-emerald-50 transition">
                Kembali
            </a>
        </div>

        <div class="space-y-4">
            @forelse($kelas->tugasKuliahs->sortByDesc('id') as $tugas)
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">

                        <div class="flex-1">
                            <div class="flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                                    Pertemuan {{ $tugas->pertemuan ?? '-' }}
                                </span>

                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    {{ $tugas->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $tugas->is_published ? 'Published' : 'Draft' }}
                                </span>

                                @if($tugas->deadline)
                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                        Deadline: {{ $tugas->deadline->format('d M Y H:i') }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-bold text-slate-800 dark:text-white mt-3">
                                {{ $tugas->judul }}
                            </h3>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                {{ $tugas->deskripsi ?? 'Tidak ada deskripsi.' }}
                            </p>

                            @if($tugas->file_tugas)
                                <a href="{{ asset('storage/'.$tugas->file_tugas) }}"
                                   target="_blank"
                                   class="inline-flex mt-4 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                    Download File Tugas
                                </a>
                            @endif
                        </div>

                        <a href="{{ route('dosen.kelas.tugas.pengumpulan', [$kelas->id, $tugas->id]) }}"
                        class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-bold hover:bg-blue-700 transition">
                            Pengumpulan
                        </a>

                        <form method="POST"
                              action="{{ route('dosen.kelas.tugas.destroy', [$kelas->id, $tugas->id]) }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    onclick="return confirm('Hapus tugas ini?')"
                                    class="px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition">
                                Hapus
                            </button>
                        </form>

                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Belum ada tugas. Mahasiswa boleh bernapas sebentar.
                    </p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection