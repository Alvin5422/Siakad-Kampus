<section id="statistik" class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-slate-950 py-20 text-white">
    <div class="mx-auto max-w-7xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <p class="font-black tracking-widest text-amber-300">{{ data_get($statisticsContent, 'badge') }}</p>
            <h2 class="mt-4 text-4xl font-black leading-tight md:text-5xl">{{ data_get($statisticsContent, 'title') }}</h2>
            <p class="mt-5 leading-relaxed text-emerald-100">{{ data_get($statisticsContent, 'description') }}</p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach(data_get($statisticsContent, 'items', []) as $item)
                <div class="rounded-[2rem] border border-white/10 bg-white/10 p-8 text-center backdrop-blur transition hover:bg-white/15">
                    <div class="text-5xl font-black text-amber-300">{{ data_get($item, 'number') }}</div>
                    <h3 class="mt-4 text-xl font-black">{{ data_get($item, 'label') }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-emerald-100">{{ data_get($item, 'description') }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-3">
            <div class="rounded-3xl border border-white/10 bg-white/10 p-6">
                <p class="text-sm text-emerald-200">Akreditasi</p>
                <h4 class="mt-2 text-2xl font-black text-amber-300">{{ data_get($statisticsContent, 'accreditation_title') }}</h4>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/10 p-6">
                <p class="text-sm text-emerald-200">Kerjasama</p>
                <h4 class="mt-2 text-2xl font-black text-amber-300">{{ data_get($statisticsContent, 'partnership_title') }}</h4>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/10 p-6">
                <p class="text-sm text-emerald-200">Layanan</p>
                <h4 class="mt-2 text-2xl font-black text-amber-300">{{ data_get($statisticsContent, 'service_title') }}</h4>
            </div>
        </div>
    </div>
</section>
