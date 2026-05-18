<section class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-amber-500 text-white">
    <div class="pointer-events-none absolute inset-0 bg-black/20"></div>
    <div class="pointer-events-none absolute -top-24 -right-24 h-96 w-96 rounded-full bg-amber-300/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-emerald-300/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl gap-12 px-6 py-24 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-bold text-amber-200">
                {{ data_get($heroContent, 'badge') }}
            </p>

            <h2 class="mt-6 text-4xl font-black leading-tight md:text-6xl">
                {{ data_get($heroContent, 'title') }}
            </h2>

            <p class="mt-6 max-w-xl text-lg leading-relaxed text-emerald-50">
                {{ data_get($heroContent, 'description') }}
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ $featuredBanner?->cta_url ?: data_get($heroContent, 'primary_url', '#prodi') }}" class="rounded-2xl bg-white px-7 py-4 font-black text-emerald-950 transition hover:bg-amber-100">
                    {{ $featuredBanner?->cta_label ?: data_get($heroContent, 'primary_label') }}
                </a>

                <a href="{{ data_get($heroContent, 'secondary_url', route('siakad.home')) }}" class="rounded-2xl bg-amber-400 px-7 py-4 font-black text-slate-900 transition hover:bg-amber-300">
                    {{ data_get($heroContent, 'secondary_label') }}
                </a>
            </div>
        </div>

        <div class="relative">
            <div class="rounded-[2rem] border border-white/20 bg-white/10 p-4 shadow-2xl backdrop-blur">
                <div class="relative flex h-[420px] items-center justify-center overflow-hidden rounded-[1.5rem] border border-white/20 bg-white/15 text-center">
                    @if($featuredBanner?->image_path)
                        <img src="{{ Storage::url($featuredBanner->image_path) }}" alt="{{ $featuredBanner->title }}" class="h-full w-full object-cover">
                        <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent p-6 text-left">
                            <p class="text-xs font-black uppercase tracking-[0.25em] text-amber-200">Banner Utama Kampus</p>
                            <h3 class="mt-2 text-2xl font-black text-white">{{ $featuredBanner->title }}</h3>
                            @if($featuredBanner->subtitle)
                                <p class="mt-2 max-w-xl text-sm text-emerald-50">{{ $featuredBanner->subtitle }}</p>
                            @endif
                        </div>
                    @elseif(data_get($heroContent, 'image_path'))
                        <img src="{{ Storage::url(data_get($heroContent, 'image_path')) }}" alt="{{ data_get($heroContent, 'image_title') }}" class="h-full w-full object-cover">
                    @else
                        <div class="px-8">
                            <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-3xl bg-white/20 font-black text-amber-200">
                                FOTO
                            </div>
                            <h3 class="mt-6 text-2xl font-black">{{ $featuredBanner?->title ?: data_get($heroContent, 'image_title') }}</h3>
                            <p class="mt-3 text-sm text-emerald-100">{{ $featuredBanner?->subtitle ?: data_get($heroContent, 'image_caption') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="absolute -bottom-6 -left-6 hidden rounded-3xl bg-white p-5 text-slate-900 shadow-xl md:block">
                <p class="text-xs font-bold text-slate-500">Portal Akademik</p>
                <h4 class="text-xl font-black text-emerald-950">{{ data_get($heroContent, 'portal_label') }}</h4>
            </div>
        </div>
    </div>

    @if($homepageBanners->count() > 1)
        <div class="relative mx-auto -mt-8 grid max-w-7xl gap-4 px-6 pb-10 md:grid-cols-3">
            @foreach($homepageBanners->take(3) as $banner)
                <article class="rounded-[1.75rem] border border-white/15 bg-white/10 p-5 backdrop-blur">
                    <p class="text-xs font-black uppercase tracking-[0.25em] text-amber-200">Sorotan Kampus</p>
                    <h3 class="mt-3 text-xl font-black text-white">{{ $banner->title }}</h3>
                    @if($banner->subtitle)
                        <p class="mt-2 text-sm text-emerald-50">{{ $banner->subtitle }}</p>
                    @endif
                    @if($banner->cta_label && $banner->cta_url)
                        <a href="{{ $banner->cta_url }}" class="mt-4 inline-flex items-center text-sm font-bold text-amber-200 transition hover:text-white">
                            {{ $banner->cta_label }}
                            <span class="ml-2">&rarr;</span>
                        </a>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
