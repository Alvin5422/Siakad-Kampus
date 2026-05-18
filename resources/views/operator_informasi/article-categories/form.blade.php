@extends('layouts.operator-informasi')

@section('title', $mode === 'create' ? 'Tambah Kategori Artikel' : 'Edit Kategori Artikel')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-white p-6 shadow-sm">
        <h1 class="text-3xl font-bold text-slate-900">{{ $mode === 'create' ? 'Tambah Kategori Artikel' : 'Edit Kategori Artikel' }}</h1>
        <p class="mt-2 text-sm text-slate-600">Kategori yang baik membantu operator informasi menjaga struktur berita kampus tetap rapi dan mudah dicari pengunjung.</p>
    </section>

    <form action="{{ $mode === 'create' ? route('operator-informasi.article-categories.store') : route('operator-informasi.article-categories.update', $category) }}" method="POST" class="rounded-3xl bg-white p-6 shadow-sm">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Nama Kategori</span>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Urutan Tampil</span>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $category->sort_order) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Deskripsi Kategori</span>
                <textarea name="description" rows="4" class="w-full rounded-2xl border border-slate-300 px-4 py-3">{{ old('description', $category->description) }}</textarea>
            </label>
        </div>

        <div class="mt-6">
            <label class="inline-flex items-center gap-3 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                Kategori aktif
            </label>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('operator-informasi.article-categories.index') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700">Kembali</a>
            <button type="submit" class="rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">Simpan Kategori</button>
        </div>
    </form>
</div>
@endsection
