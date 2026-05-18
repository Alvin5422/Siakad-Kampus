@extends('layouts.operator-informasi')

@section('title', 'Galeri Kampus')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-sm lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-slate-500">CMS Kampus</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Galeri Kampus</h1>
            <p class="mt-2 max-w-3xl text-sm text-slate-600">Kelola dokumentasi visual kampus untuk memperkuat citra publik dan menampilkan aktivitas kampus yang nyata.</p>
        </div>
        <a href="{{ route('operator-informasi.galleries.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
            Tambah Foto
        </a>
    </section>

    <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
        @forelse($items as $item)
            <article class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
                <div class="h-72 overflow-hidden bg-slate-100">
                    <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                </div>
                <div class="space-y-4 p-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-black text-sky-700">{{ $item->category }}</span>
                        <span class="rounded-full px-3 py-1 text-xs font-black {{ $item->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        @if($item->is_featured)
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">Featured</span>
                        @endif
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-slate-900">{{ $item->title }}</h2>
                        @if($item->description)
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item->description }}</p>
                        @endif
                    </div>
                    <div class="text-sm text-slate-500">
                        Tanggal: {{ optional($item->taken_at)->translatedFormat('d F Y') ?: '-' }}
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('operator-informasi.galleries.edit', $item) }}" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">Edit</a>
                        <form action="{{ route('operator-informasi.galleries.destroy', $item) }}" method="POST" onsubmit="return confirm('Arsipkan foto galeri ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-2xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">Arsipkan</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500 xl:col-span-3">
                Belum ada foto galeri yang dipublikasikan.
            </div>
        @endforelse
    </section>

    <section class="rounded-3xl border border-slate-200 bg-sky-50 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800">Standar Foto Galeri</h2>
        <div class="mt-3 grid gap-3 text-sm text-slate-600 md:grid-cols-3">
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Rasio Wajib</p>
                <p class="mt-1">4:3 agar grid galeri rapi dan tidak saling melompat.</p>
            </div>
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Resolusi Minimum</p>
                <p class="mt-1">1200 x 900 piksel supaya tetap jernih saat dibuka pengunjung.</p>
            </div>
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Saran Konten</p>
                <p class="mt-1">Pilih foto dengan cahaya baik, objek jelas, dan hindari terlalu banyak elemen kecil.</p>
            </div>
        </div>
    </section>
</div>
@endsection
