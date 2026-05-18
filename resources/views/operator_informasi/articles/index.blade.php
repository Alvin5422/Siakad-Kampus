@extends('layouts.operator-informasi')

@section('title', 'Berita & Artikel')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-sm lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-slate-500">CMS Kampus</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Berita & Artikel</h1>
            <p class="mt-2 max-w-3xl text-sm text-slate-600">Kelola berita kampus, prestasi, artikel institusi, dan konten publik yang lebih panjang dan profesional.</p>
        </div>
        <a href="{{ route('operator-informasi.articles.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
            Tulis Artikel
        </a>
    </section>

    <section class="space-y-5">
        @forelse($articles as $article)
            <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-5 xl:flex-row">
                    <div class="h-52 w-full overflow-hidden rounded-[1.5rem] bg-slate-100 xl:w-80">
                        @if($article->cover_image_path)
                            <img src="{{ Storage::url($article->cover_image_path) }}" alt="{{ $article->title }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-slate-400">Belum ada cover</div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-black text-sky-700">{{ $article->display_category }}</span>
                            <span class="rounded-full px-3 py-1 text-xs font-black {{ $article->status === 'published' ? 'bg-emerald-100 text-emerald-700' : ($article->status === 'scheduled' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-600') }}">
                                {{ \App\Models\CampusArticle::statusOptions()[$article->status] ?? ucfirst($article->status) }}
                            </span>
                            @if($article->is_featured)
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">Featured</span>
                            @endif
                        </div>
                        <h2 class="mt-4 text-2xl font-black text-slate-900">{{ $article->title }}</h2>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $article->excerpt }}</p>
                        <div class="mt-4 flex flex-wrap gap-4 text-sm text-slate-500">
                            <span>Slug: {{ $article->slug }}</span>
                            <span>Publikasi: {{ optional($article->published_at)->translatedFormat('d F Y H:i') }}</span>
                            <span>Penulis: {{ $article->author?->name ?? '-' }}</span>
                        </div>
                        <div class="mt-5 flex flex-wrap gap-3">
                            <a href="{{ route('kampus.articles.show', $article) }}" target="_blank" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">Lihat Publik</a>
                            <a href="{{ route('operator-informasi.articles.edit', $article) }}" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">Edit</a>
                            <form action="{{ route('operator-informasi.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Arsipkan artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-2xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">Arsipkan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                Belum ada artikel kampus yang ditulis.
            </div>
        @endforelse
    </section>

    <section class="rounded-3xl border border-slate-200 bg-sky-50 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800">Standar Foto Berita</h2>
        <div class="mt-3 grid gap-3 text-sm text-slate-600 md:grid-cols-3">
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Rasio Wajib</p>
                <p class="mt-1">16:9 agar tampilan kartu berita dan header artikel tetap konsisten.</p>
            </div>
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Resolusi Minimum</p>
                <p class="mt-1">1200 x 675 piksel untuk hasil publik yang tajam.</p>
            </div>
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Saran Konten</p>
                <p class="mt-1">Gunakan foto horizontal yang fokusnya jelas dan tidak penuh tulisan kecil.</p>
            </div>
        </div>
    </section>
</div>
@endsection
