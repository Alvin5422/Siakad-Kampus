<section class="relative overflow-hidden bg-gradient-to-r from-emerald-950 via-emerald-900 to-amber-500 py-20 text-white">
    <div class="pointer-events-none absolute -top-20 left-10 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-20 right-10 h-80 w-80 rounded-full bg-amber-200/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-6">
        <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
            <div>
                <p class="font-black tracking-widest text-amber-200">{{ data_get($ctaContent, 'badge') }}</p>
                <h2 class="mt-4 text-4xl font-black leading-tight md:text-5xl">{{ data_get($ctaContent, 'title') }}</h2>
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-emerald-100">{{ data_get($ctaContent, 'description') }}</p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ data_get($ctaContent, 'primary_url', route('siakad.home')) }}" class="rounded-2xl bg-white px-7 py-4 font-black text-emerald-950 transition hover:bg-amber-100">
                        {{ data_get($ctaContent, 'primary_label') }}
                    </a>
                    <a href="{{ data_get($ctaContent, 'secondary_url', route('login')) }}" class="rounded-2xl border border-white/30 px-7 py-4 font-bold transition hover:bg-white/10">
                        {{ data_get($ctaContent, 'secondary_label') }}
                    </a>
                </div>
            </div>

            <div class="rounded-[2rem] border border-white/20 bg-white/10 p-8 shadow-2xl backdrop-blur">
                <h3 class="text-2xl font-black text-white">{{ data_get($ctaContent, 'panel_title') }}</h3>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    @foreach(data_get($ctaContent, 'features', []) as $fitur)
                        <div class="rounded-2xl border border-white/10 bg-white/10 px-5 py-4 font-semibold">
                            {{ $fitur }}
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 rounded-2xl bg-amber-300 px-5 py-4 font-black text-slate-900">
                    {{ data_get($ctaContent, 'highlight_text') }}
                </div>
            </div>
        </div>
    </div>
</section>
