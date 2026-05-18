@extends('layouts.operator-informasi')

@section('title', 'Banner Kampus')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-sm lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-slate-500">CMS Kampus</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Banner Kampus</h1>
            <p class="mt-2 max-w-3xl text-sm text-slate-600">Kelola banner utama, kampanye PMB, informasi acara besar, dan sorotan visual website kampus.</p>
        </div>
        <a href="{{ route('operator-informasi.banners.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
            Tambah Banner
        </a>
    </section>

    <section class="grid gap-5 xl:grid-cols-2">
        @forelse($banners as $banner)
            <article class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
                <div class="h-64 bg-slate-100">
                    @if($banner->image_path)
                        <img src="{{ Storage::url($banner->image_path) }}" alt="{{ $banner->title }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center text-slate-400">Belum ada gambar banner</div>
                    @endif
                </div>
                <div class="space-y-4 p-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full px-3 py-1 text-xs font-black {{ $banner->status === 'published' ? 'bg-emerald-100 text-emerald-700' : ($banner->status === 'scheduled' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-600') }}">
                            {{ \App\Models\CampusBanner::statusOptions()[$banner->status] ?? ucfirst($banner->status) }}
                        </span>
                        @if($banner->is_featured)
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">Featured</span>
                        @endif
                        <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-black text-sky-700">Urutan {{ $banner->sort_order }}</span>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-slate-900">{{ $banner->title }}</h2>
                        @if($banner->subtitle)
                            <p class="mt-2 text-sm font-semibold text-slate-500">{{ $banner->subtitle }}</p>
                        @endif
                        @if($banner->description)
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $banner->description }}</p>
                        @endif
                    </div>
                    <p class="text-sm text-slate-500">Publish: {{ optional($banner->publish_at)->translatedFormat('d F Y H:i') ?: '-' }}</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('operator-informasi.banners.edit', $banner) }}" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">Edit</a>
                        <form action="{{ route('operator-informasi.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Arsipkan banner ini dari website kampus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-2xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">Arsipkan</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500 xl:col-span-2">
                Belum ada banner kampus. Tambahkan banner pertama untuk menampilkan sorotan utama di halaman depan.
            </div>
        @endforelse
    </section>

    <section class="rounded-3xl border border-slate-200 bg-sky-50 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800">Standar Foto Banner</h2>
        <div class="mt-3 grid gap-3 text-sm text-slate-600 md:grid-cols-3">
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Rasio Wajib</p>
                <p class="mt-1">16:9 agar hero website tetap stabil dan tidak berubah frame.</p>
            </div>
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Resolusi Minimum</p>
                <p class="mt-1">1600 x 900 piksel untuk tampilan hero yang tajam.</p>
            </div>
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Saran Komposisi</p>
                <p class="mt-1">Simpan objek utama di tengah karena gambar tampil dengan crop otomatis yang aman.</p>
            </div>
        </div>
    </section>
</div>
@endsection
