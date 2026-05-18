<section id="berita" class="bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="font-black tracking-widest text-amber-600">{{ data_get($newsContent, 'badge') }}</p>
                <h2 class="mt-3 text-4xl font-black leading-tight text-emerald-950 md:text-5xl">{{ data_get($newsContent, 'title') }}</h2>
                <p class="mt-5 leading-relaxed text-slate-600">{{ data_get($newsContent, 'description') }}</p>
            </div>

            <div>
                <a href="{{ data_get($newsContent, 'button_url', route('kampus.articles.index')) }}" class="inline-flex items-center rounded-2xl bg-emerald-950 px-6 py-3 font-bold text-white transition hover:bg-emerald-900">
                    {{ data_get($newsContent, 'button_label', 'Semua Berita') }}
                    <span class="ml-2">&rarr;</span>
                </a>
            </div>
        </div>

        <div class="mt-14 grid gap-7 md:grid-cols-2 xl:grid-cols-3">
            @forelse(data_get($newsContent, 'items', []) as $item)
                <article class="group overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-sm transition hover:shadow-xl">
                    <div class="flex h-56 items-center justify-center overflow-hidden bg-gradient-to-br from-emerald-100 via-white to-amber-100">
                        @if(!empty($item['image_path']))
                            <img src="{{ Storage::url($item['image_path']) }}" alt="{{ data_get($item, 'title') }}" class="h-full w-full object-cover">
                        @else
                            <div class="text-center">
                                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-950 font-black text-amber-300">
                                    FOTO
                                </div>
                                <p class="mt-4 text-sm font-bold text-slate-500">Thumbnail Berita</p>
                            </div>
                        @endif
                    </div>

                    <div class="p-7">
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">
                                {{ data_get($item, 'category') }}
                            </span>
                            <span class="text-xs font-semibold text-slate-400">
                                {{ data_get($item, 'date') }}
                            </span>
                        </div>

                        <h3 class="mt-5 text-2xl font-black leading-snug text-emerald-950 transition group-hover:text-amber-600">
                            {{ data_get($item, 'title') }}
                        </h3>

                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            {{ data_get($item, 'summary') }}
                        </p>

                        <div class="mt-6">
                            <a href="{{ data_get($item, 'url', '#') }}" class="inline-flex items-center text-sm font-black text-emerald-800 transition hover:text-amber-600">
                                Baca Selengkapnya
                                <span class="ml-2">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500 xl:col-span-3">
                    Belum ada berita kampus yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>
</section>
