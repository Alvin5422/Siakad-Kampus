<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->meta_title ?: $article->title }} - {{ $campusName }}</title>
    <meta name="description" content="{{ $article->meta_description ?: $article->excerpt }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">
    @include('kampus.partials.layout.navbar')

    <article class="py-20">
        <div class="mx-auto max-w-4xl px-6">
            <a href="{{ route('kampus.articles.index') }}" class="inline-flex items-center text-sm font-bold text-emerald-800 transition hover:text-amber-600">
                <span class="mr-2">&larr;</span>
                Kembali ke Berita Kampus
            </a>

            <div class="mt-8 rounded-[2.5rem] bg-white p-8 shadow-sm md:p-10">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">{{ $article->display_category }}</span>
                    <span class="text-sm text-slate-500">{{ optional($article->published_at)->translatedFormat('d F Y H:i') }}</span>
                </div>

                <h1 class="mt-5 text-4xl font-black leading-tight text-emerald-950 md:text-5xl">{{ $article->title }}</h1>
                <p class="mt-5 text-lg leading-relaxed text-slate-600">{{ $article->excerpt }}</p>

                @if($article->cover_image_path)
                    <div class="mt-8 overflow-hidden rounded-[2rem]">
                        <img src="{{ Storage::url($article->cover_image_path) }}" alt="{{ $article->title }}" class="h-full w-full object-cover">
                    </div>
                @endif

                <div class="prose prose-slate mt-10 max-w-none whitespace-pre-line">
                    {{ $article->body }}
                </div>
            </div>

            @if($relatedArticles->isNotEmpty())
                <section class="mt-12">
                    <h2 class="text-2xl font-black text-emerald-950">Artikel Terkait</h2>
                    <div class="mt-6 grid gap-5 md:grid-cols-3">
                        @foreach($relatedArticles as $relatedArticle)
                            <a href="{{ route('kampus.articles.show', $relatedArticle) }}" class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                                <p class="text-xs font-black uppercase tracking-[0.2em] text-amber-600">{{ $relatedArticle->display_category }}</p>
                                <h3 class="mt-3 text-lg font-black text-emerald-950">{{ $relatedArticle->title }}</h3>
                                <p class="mt-3 text-sm text-slate-600">{{ $relatedArticle->excerpt }}</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>

    @include('kampus.partials.layout.footer')
</body>
</html>
