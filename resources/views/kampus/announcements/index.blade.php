<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Kampus - {{ $campusName }}</title>
    <meta name="description" content="Pengumuman resmi dan informasi penting terbaru dari {{ $campusName }}.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">
    @include('kampus.partials.layout.navbar')

    <section class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-sky-700 py-20 text-white">
        <div class="mx-auto max-w-7xl px-6">
            <p class="font-black tracking-widest text-amber-200">PENGUMUMAN RESMI</p>
            <h1 class="mt-4 text-4xl font-black md:text-6xl">Pusat Pengumuman Kampus</h1>
            <p class="mt-5 max-w-3xl text-lg leading-relaxed text-emerald-50">Informasi penting, jadwal resmi, dan pemberitahuan kampus yang perlu segera diketahui publik.</p>
        </div>
    </section>

    <section class="py-20">
        <div class="mx-auto max-w-6xl px-6">
            <div class="space-y-5">
                @forelse($announcements as $announcement)
                    <article class="rounded-[2rem] border border-slate-200 bg-white p-7 shadow-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-black text-sky-700">{{ $announcement->audience }}</span>
                            @if($announcement->is_pinned)
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">Pinned</span>
                            @endif
                        </div>
                        <h2 class="mt-4 text-3xl font-black text-emerald-950">{{ $announcement->title }}</h2>
                        <p class="mt-4 text-base leading-relaxed text-slate-600">{{ $announcement->summary }}</p>
                        <div class="mt-5 flex flex-wrap gap-4 text-sm text-slate-500">
                            <span>Publikasi: {{ optional($announcement->published_at)->translatedFormat('d F Y H:i') }}</span>
                            <span>Kedaluwarsa: {{ optional($announcement->expires_at)->translatedFormat('d F Y H:i') ?: '-' }}</span>
                        </div>
                        <a href="{{ route('kampus.announcements.show', $announcement) }}" class="mt-6 inline-flex items-center text-sm font-black text-emerald-800 transition hover:text-amber-600">
                            Baca Pengumuman
                            <span class="ml-2">&rarr;</span>
                        </a>
                    </article>
                @empty
                    <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                        Belum ada pengumuman kampus yang aktif.
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $announcements->links() }}
            </div>
        </div>
    </section>

    @include('kampus.partials.layout.footer')
</body>
</html>
