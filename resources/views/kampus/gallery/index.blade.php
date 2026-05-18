<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Kampus - {{ $campusName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">
    @include('kampus.partials.layout.navbar')

    <section class="bg-gradient-to-br from-slate-950 via-emerald-950 to-amber-500 py-20 text-white">
        <div class="mx-auto max-w-7xl px-6">
            <p class="font-black tracking-widest text-amber-200">GALERI KAMPUS</p>
            <h1 class="mt-4 text-4xl font-black md:text-6xl">Visual Kampus & Kegiatannya</h1>
            <p class="mt-5 max-w-3xl text-lg leading-relaxed text-emerald-50">Dokumentasi kegiatan, suasana perkuliahan, prestasi, dan momen penting kampus yang dikelola operator informasi.</p>
        </div>
    </section>

    <section class="py-20">
        <div class="mx-auto max-w-7xl px-6">
            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($items as $item)
                    <article class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
                        <div class="h-80 overflow-hidden">
                            <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition duration-300 hover:scale-105">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-3">
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">{{ $item->category }}</span>
                                <span class="text-xs font-semibold text-slate-400">{{ optional($item->taken_at)->translatedFormat('d M Y') }}</span>
                            </div>
                            <h2 class="mt-4 text-2xl font-black text-emerald-950">{{ $item->title }}</h2>
                            @if($item->description)
                                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $item->description }}</p>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500 xl:col-span-3">
                        Belum ada foto galeri kampus yang tersedia.
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $items->links() }}
            </div>
        </div>
    </section>

    @include('kampus.partials.layout.footer')
</body>
</html>
