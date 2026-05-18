@extends('layouts.dosen')

@section('title', 'Materi Kuliah')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="rounded-3xl bg-gradient-to-r from-emerald-950 via-green-800 to-amber-400 p-6 text-white shadow-xl border border-emerald-700/30">
        <p class="text-sm text-emerald-100">Materi Perkuliahan</p>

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

    {{-- Form Upload --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

        <h2 class="text-lg font-bold text-slate-800 dark:text-white">
            Tambah Materi Baru
        </h2>

        <form method="POST"
              action="{{ route('dosen.kelas.materi.store', $kelas->id) }}"
              enctype="multipart/form-data"
              class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
            @csrf

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-1">Judul</label>
                <input type="text" name="judul"
                    class="w-full rounded-xl border-slate-300"
                    required>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                    class="w-full rounded-xl border-slate-300"></textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">File Materi</label>
                <input type="file" name="file_materi"
                    class="w-full rounded-xl border-slate-300">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Video Upload</label>
                <input type="file" name="video_materi"
                    class="w-full rounded-xl border-slate-300">
                <p class="mt-1 text-xs text-slate-500">
                    Upload video pembelajaran jika Anda ingin mahasiswa menonton langsung dari portal kampus.
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Link Video</label>
                <input type="url" name="link_video"
                    class="w-full rounded-xl border-slate-300"
                    placeholder="https://youtube.com/...">
                <p class="mt-1 text-xs text-slate-500">
                    Gunakan link video untuk YouTube atau sumber video eksternal.
                </p>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">Referensi</label>
                <input type="text" name="link_referensi"
                    class="w-full rounded-xl border-slate-300"
                    placeholder="Link buku / jurnal / pustaka">
                <p class="mt-1 text-xs text-slate-500">
                    Bisa berupa link buku digital, jurnal, artikel, modul, atau referensi belajar lain.
                </p>
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700 transition">
                    Simpan Materi
                </button>
            </div>

        </form>
    </div>

    {{-- List Materi --}}
    <div class="space-y-4">

        @forelse($kelas->materiKuliahs->sortByDesc('id') as $item)

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

            <div class="flex justify-between gap-4">

                <div class="flex-1">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                        {{ $item->judul }}
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        {{ $item->deskripsi }}
                    </p>

                    <div class="mt-4 flex flex-wrap gap-2">

                        @if($item->file_materi)
                        <a href="{{ asset('storage/'.$item->file_materi) }}"
                           target="_blank"
                           class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                            File Materi
                        </a>
                        @endif

                        @if($item->video_materi)
                        <a href="{{ asset('storage/'.$item->video_materi) }}"
                           target="_blank"
                           class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                            Video Upload
                        </a>
                        @endif

                        @if($item->link_video)
                        <a href="{{ $item->link_video }}"
                           target="_blank"
                           class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-bold">
                            Link Video
                        </a>
                        @endif

                        @if($item->link_referensi)
                        <a href="{{ $item->link_referensi }}"
                           target="_blank"
                           class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                            Referensi
                        </a>
                        @endif

                    </div>
                </div>

                <form method="POST"
                      action="{{ route('dosen.kelas.materi.destroy', [$kelas->id, $item->id]) }}">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        onclick="return confirm('Hapus materi ini?')"
                        class="px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-bold hover:bg-red-700 transition">
                        Hapus
                    </button>
                </form>

            </div>

        </div>

        @empty

        <div class="rounded-2xl border border-dashed border-slate-300 p-10 text-center text-slate-500">
            Belum ada materi. Perkuliahan masih filosofis.
        </div>

        @endforelse

    </div>

</div>
@endsection
