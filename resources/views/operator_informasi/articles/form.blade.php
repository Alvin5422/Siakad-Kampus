@extends('layouts.operator-informasi')

@section('title', $mode === 'create' ? 'Tulis Artikel Kampus' : 'Edit Artikel Kampus')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-white p-6 shadow-sm">
        <h1 class="text-3xl font-bold text-slate-900">{{ $mode === 'create' ? 'Tulis Artikel Kampus' : 'Edit Artikel Kampus' }}</h1>
        <p class="mt-2 text-sm text-slate-600">Gunakan artikel untuk berita resmi, prestasi, kegiatan, dan publikasi institusi yang perlu dibaca lengkap.</p>
    </section>

    <form action="{{ $mode === 'create' ? route('operator-informasi.articles.store') : route('operator-informasi.articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="rounded-3xl bg-white p-6 shadow-sm">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Judul Artikel</span>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Kategori</span>
                <select name="category_id" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                    <option value="">Pilih kategori artikel</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) old('category_id', $article->category_id) === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Tanggal Publikasi</span>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Slug URL</span>
                <input type="text" name="slug" value="{{ old('slug', $article->slug) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                <p class="text-xs text-slate-500">Kosongkan jika ingin otomatis mengikuti judul artikel.</p>
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Ringkasan</span>
                <textarea name="excerpt" rows="4" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>{{ old('excerpt', $article->excerpt) }}</textarea>
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Isi Artikel</span>
                <textarea name="body" rows="12" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>{{ old('body', $article->body) }}</textarea>
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Cover Artikel</span>
                <input type="file" name="cover_image" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                <p class="text-xs text-slate-500">Gunakan foto rasio 16:9, minimal 1200 x 675 piksel.</p>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Status Editorial</span>
                <select name="status" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                    @foreach(\App\Models\CampusArticle::statusOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('status', $article->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">SEO Meta Title</span>
                <input type="text" name="meta_title" value="{{ old('meta_title', $article->meta_title) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">SEO Meta Description</span>
                <textarea name="meta_description" rows="3" class="w-full rounded-2xl border border-slate-300 px-4 py-3">{{ old('meta_description', $article->meta_description) }}</textarea>
            </label>
        </div>

        <div class="mt-6 flex flex-wrap gap-6">
            <label class="inline-flex items-center gap-3 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}>
                Jadikan artikel unggulan
            </label>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('operator-informasi.articles.index') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700">Kembali</a>
            <button type="submit" class="rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">Simpan Artikel</button>
        </div>

        <div class="mt-8 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-slate-600">
            <p class="font-semibold text-slate-800">Panduan Workflow</p>
            <p class="mt-2">`Draft` tidak tampil di publik. `Scheduled` akan tampil otomatis saat tanggal publikasi tiba. `Published` tampil langsung, tetapi jika tanggal publikasi masih di masa depan sistem otomatis memperlakukannya sebagai scheduled.</p>
        </div>
    </form>
</div>
@endsection
