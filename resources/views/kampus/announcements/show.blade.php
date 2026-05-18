<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $announcement->meta_title ?: $announcement->title }} - {{ $campusName }}</title>
    <meta name="description" content="{{ $announcement->meta_description ?: $announcement->summary }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">
    @include('kampus.partials.layout.navbar')

    <section class="py-20">
        <div class="mx-auto max-w-4xl px-6">
            <a href="{{ route('kampus.announcements.index') }}" class="inline-flex items-center text-sm font-bold text-emerald-800 transition hover:text-amber-600">
                <span class="mr-2">&larr;</span>
                Kembali ke Pengumuman
            </a>

            <div class="mt-8 rounded-[2.5rem] bg-white p-8 shadow-sm md:p-10">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-black text-sky-700">{{ $announcement->audience }}</span>
                    @if($announcement->is_pinned)
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">Pinned</span>
                    @endif
                </div>

                <h1 class="mt-5 text-4xl font-black leading-tight text-emerald-950 md:text-5xl">{{ $announcement->title }}</h1>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">{{ $announcement->summary }}</p>

                <div class="mt-5 flex flex-wrap gap-4 text-sm text-slate-500">
                    <span>Publikasi: {{ optional($announcement->published_at)->translatedFormat('d F Y H:i') }}</span>
                    <span>Kedaluwarsa: {{ optional($announcement->expires_at)->translatedFormat('d F Y H:i') ?: '-' }}</span>
                </div>

                <div class="prose prose-slate mt-10 max-w-none whitespace-pre-line">
                    {{ $announcement->body }}
                </div>
            </div>
        </div>
    </section>

    @include('kampus.partials.layout.footer')
</body>
</html>
