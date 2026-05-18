<section id="tentang" class="bg-slate-50 py-20">
    <div class="mx-auto grid max-w-7xl gap-12 px-6 lg:grid-cols-2 lg:items-center">
        <div class="relative">
            <div class="rounded-[2rem] border border-slate-200 bg-white p-4 shadow-xl">
                <div class="flex h-[420px] items-center justify-center overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-emerald-100 to-amber-100 text-center">
                    @if(data_get($aboutContent, 'image_path'))
                        <img src="{{ Storage::url(data_get($aboutContent, 'image_path')) }}" alt="{{ data_get($aboutContent, 'image_title') }}" class="h-full w-full object-cover">
                    @else
                        <div class="px-8">
                            <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-3xl bg-emerald-900 font-black text-amber-300">
                                FOTO
                            </div>
                            <h3 class="mt-6 text-2xl font-black text-emerald-950">{{ data_get($aboutContent, 'image_title') }}</h3>
                            <p class="mt-3 text-sm text-slate-600">{{ data_get($aboutContent, 'image_caption') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="absolute -bottom-6 -right-6 hidden rounded-3xl bg-emerald-950 p-6 text-white shadow-xl md:block">
                <p class="text-sm text-emerald-200">{{ data_get($aboutContent, 'highlight_label') }}</p>
                <h4 class="text-2xl font-black text-amber-300">{{ data_get($aboutContent, 'highlight_title') }}</h4>
            </div>
        </div>

        <div>
            <p class="font-black tracking-wide text-amber-600">{{ data_get($aboutContent, 'badge') }}</p>
            <h2 class="mt-4 text-4xl font-black leading-tight text-emerald-950 md:text-5xl">
                {{ data_get($aboutContent, 'title') }}
            </h2>

            <p class="mt-6 leading-relaxed text-slate-600">{{ data_get($aboutContent, 'intro') }}</p>
            <p class="mt-4 leading-relaxed text-slate-600">{{ data_get($aboutContent, 'description') }}</p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h4 class="font-black text-emerald-950">{{ data_get($aboutContent, 'vision_title') }}</h4>
                    <p class="mt-2 text-sm text-slate-500">{{ data_get($aboutContent, 'vision_body') }}</p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <h4 class="font-black text-emerald-950">{{ data_get($aboutContent, 'mission_title') }}</h4>
                    <p class="mt-2 text-sm text-slate-500">{{ data_get($aboutContent, 'mission_body') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
