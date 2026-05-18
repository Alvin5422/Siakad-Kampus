<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Kampus - {{ $campusName }}</title>
    <meta name="description" content="Berita, artikel, prestasi, dan kegiatan terbaru dari {{ $campusName }}.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">
    @include('kampus.partials.layout.navbar')

    <section class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-amber-500 py-20 text-white">
        <div class="mx-auto max-w-7xl px-6">
            <p class="font-black tracking-widest text-amber-200">BERITA & ARTIKEL</p>
            <h1 class="mt-4 text-4xl font-black md:text-6xl">Kabar Terbaru dari Kampus</h1>
            <p class="mt-5 max-w-3xl text-lg leading-relaxed text-emerald-50">Baca berita, prestasi, kegiatan, dan artikel institusi yang dikelola langsung oleh operator informasi kampus.</p>
        </div>
    </section>

    <section class="py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid gap-7 md:grid-cols-2 xl:grid-cols-3">
                @forelse($articles as $article)
                    <article class="group overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm transition hover:shadow-xl">
                        <div class="h-60 overflow-hidden bg-slate-100">
                            @if($article->cover_image_path)
                                <img src="{{ Storage::url($article->cover_image_path) }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center text-slate-400">Belum ada cover</div>
                            @endif
                        </div>
                        <div class="p-7">
                            <div class="flex items-center justify-between gap-3">
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">{{ $article->display_category }}</span>
                                <span class="text-xs font-semibold text-slate-400">{{ optional($article->published_at)->translatedFormat('d F Y') }}</span>
                            </div>
                            <h2 class="mt-5 text-2xl font-black leading-snug text-emerald-950">{{ $article->title }}</h2>
                            <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $article->excerpt }}</p>
                            <a href="{{ route('kampus.articles.show', $article) }}" class="mt-6 inline-flex items-center text-sm font-black text-emerald-800 transition hover:text-amber-600">
                                Baca Selengkapnya
                                <span class="ml-2">&rarr;</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500 xl:col-span-3">
                        Belum ada artikel yang dipublikasikan.
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        </div>
    </section>

    @include('kampus.partials.layout.footer')
</body>
</html>
