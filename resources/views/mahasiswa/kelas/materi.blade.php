@extends('layouts.mahasiswa')

@section('title', 'Materi Kuliah')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-emerald-700/30 bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-xl">
        <p class="text-sm text-emerald-100">Materi Perkuliahan</p>

        <h1 class="mt-1 text-2xl font-extrabold md:text-3xl">
            {{ $kelas->mataKuliah->nama_mk ?? '-' }}
        </h1>

        <p class="mt-2 text-sm text-emerald-100">
            {{ $kelas->nama_kelas }} &middot; {{ $kelas->programStudi->nama_prodi ?? '-' }}
        </p>
    </div>

    <div class="space-y-4">
        @forelse($kelas->materiKuliahs->sortByDesc('id') as $item)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">{{ $item->judul }}</h3>

                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    {{ $item->deskripsi ?? 'Tidak ada deskripsi.' }}
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Dosen:
                    @if($item->dosen)
                        <a href="{{ route('directory.dosen.show', $item->dosen) }}" class="font-semibold text-emerald-700 hover:text-emerald-800">
                            {{ $item->dosen->nama_lengkap_dengan_gelar ?: $item->dosen->nama }}
                        </a>
                    @else
                        -
                    @endif
                </p>

                <div class="mt-4 flex flex-wrap gap-2">
                    @if($item->file_materi)
                        <a href="{{ asset('storage/' . $item->file_materi) }}" target="_blank" class="rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-700">
                            Download File
                        </a>
                    @endif

                    @if($item->video_materi)
                        <a href="{{ asset('storage/' . $item->video_materi) }}" target="_blank" class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                            Tonton Video
                        </a>
                    @endif

                    @if($item->link_video)
                        <a href="{{ $item->link_video }}" target="_blank" class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">
                            Link Video
                        </a>
                    @endif

                    @if($item->link_referensi)
                        <a href="{{ $item->link_referensi }}" target="_blank" class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                            Referensi
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 p-10 text-center dark:border-slate-700">
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Belum ada materi kuliah untuk kelas ini.
                </p>
            </div>
        @endforelse
    </div>
</div>
@endsection
