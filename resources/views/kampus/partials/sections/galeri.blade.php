<section id="galeri" class="bg-slate-100 py-20">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="font-black tracking-widest text-amber-600">GALERI KAMPUS</p>
                <h2 class="mt-3 text-4xl font-black leading-tight text-emerald-950 md:text-5xl">Wajah Kampus yang Nyata</h2>
                <p class="mt-5 leading-relaxed text-slate-600">
                    Tampilkan suasana perkuliahan, kegiatan mahasiswa, seminar, dan aktivitas institusi untuk memperkuat citra publik kampus.
                </p>
            </div>

            <div>
                <a href="{{ route('kampus.gallery.index') }}" class="inline-flex items-center rounded-2xl bg-emerald-950 px-6 py-3 font-bold text-white transition hover:bg-emerald-900">
                    Buka Galeri
                    <span class="ml-2">&rarr;</span>
                </a>
            </div>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            @forelse($homepageGalleryItems as $item)
                <article class="group overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm">
                    <div class="h-72 overflow-hidden bg-slate-200">
                        <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">{{ $item->category }}</span>
                            <span class="text-xs font-semibold text-slate-400">{{ optional($item->taken_at)->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="mt-4 text-2xl font-black text-emerald-950">{{ $item->title }}</h3>
                        @if($item->description)
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $item->description }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500 xl:col-span-3">
                    Galeri kampus belum dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>
</section>
