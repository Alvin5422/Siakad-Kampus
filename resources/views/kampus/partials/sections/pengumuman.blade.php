<section id="pengumuman" class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="font-black tracking-widest text-amber-600">PENGUMUMAN RESMI</p>
                <h2 class="mt-3 text-4xl font-black leading-tight text-emerald-950 md:text-5xl">Informasi Penting Kampus</h2>
                <p class="mt-5 leading-relaxed text-slate-600">
                    Semua pemberitahuan resmi kampus dapat ditangani operator informasi agar halaman utama selalu aktual dan mudah dipantau.
                </p>
            </div>

            <div>
                <a href="{{ route('kampus.announcements.index') }}" class="inline-flex items-center rounded-2xl bg-emerald-950 px-6 py-3 font-bold text-white transition hover:bg-emerald-900">
                    Semua Pengumuman
                    <span class="ml-2">&rarr;</span>
                </a>
            </div>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @forelse($homepageAnnouncements as $announcement)
                <article class="rounded-[2rem] border border-slate-200 bg-slate-50 p-7 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">
                            {{ $announcement->audience }}
                        </span>
                        @if($announcement->is_pinned)
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-700">
                                Prioritas
                            </span>
                        @endif
                    </div>

                    <h3 class="mt-5 text-2xl font-black leading-snug text-emerald-950">
                        {{ $announcement->title }}
                    </h3>

                    <p class="mt-4 text-sm leading-relaxed text-slate-600">
                        {{ $announcement->summary }}
                    </p>

                    <div class="mt-6 flex items-center justify-between gap-3 text-sm text-slate-500">
                        <span>{{ optional($announcement->published_at)->translatedFormat('d F Y') }}</span>
                        <a href="{{ route('kampus.announcements.show', $announcement) }}" class="font-black text-emerald-800 transition hover:text-amber-600">
                            Baca Detail
                        </a>
                    </div>
                </article>
            @empty
                <div class="rounded-[2rem] border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-slate-500 lg:col-span-3">
                    Belum ada pengumuman resmi yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>
</section>
