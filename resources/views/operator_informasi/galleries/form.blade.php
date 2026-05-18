@extends('layouts.operator-informasi')

@section('title', $mode === 'create' ? 'Tambah Foto Galeri' : 'Edit Foto Galeri')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-white p-6 shadow-sm">
        <h1 class="text-3xl font-bold text-slate-900">{{ $mode === 'create' ? 'Tambah Foto Galeri' : 'Edit Foto Galeri' }}</h1>
        <p class="mt-2 text-sm text-slate-600">Unggah dokumentasi visual kampus yang representatif, rapi, dan mudah dipahami pengunjung website.</p>
    </section>

    <form action="{{ $mode === 'create' ? route('operator-informasi.galleries.store') : route('operator-informasi.galleries.update', $item) }}" method="POST" enctype="multipart/form-data" class="rounded-3xl bg-white p-6 shadow-sm">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Judul Foto</span>
                <input type="text" name="title" value="{{ old('title', $item->title) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Kategori</span>
                <input type="text" name="category" value="{{ old('category', $item->category) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Tanggal Pengambilan</span>
                <input type="date" name="taken_at" value="{{ old('taken_at', optional($item->taken_at)->format('Y-m-d')) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Deskripsi</span>
                <textarea name="description" rows="4" class="w-full rounded-2xl border border-slate-300 px-4 py-3">{{ old('description', $item->description) }}</textarea>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Gambar</span>
                <input type="file" name="image" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                <p class="text-xs text-slate-500">Gunakan foto rasio 4:3, minimal 1200 x 900 piksel.</p>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Urutan Tampil</span>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $item->sort_order) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
        </div>

        <div class="mt-6 flex flex-wrap gap-6">
            <label class="inline-flex items-center gap-3 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                Foto aktif
            </label>
            <label class="inline-flex items-center gap-3 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $item->is_featured) ? 'checked' : '' }}>
                Jadikan featured
            </label>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('operator-informasi.galleries.index') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700">Kembali</a>
            <button type="submit" class="rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">Simpan Foto</button>
        </div>
    </form>
</div>
@endsection
