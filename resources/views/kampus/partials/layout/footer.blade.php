<footer id="kontak" class="bg-slate-950 text-slate-300">
    <div class="mx-auto grid max-w-7xl gap-10 px-6 py-16 lg:grid-cols-4">
        <div class="lg:col-span-2">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white p-2">
                    <img src="{{ asset('assets/logo/logo-kampus.png') }}" alt="Logo Kampus" class="h-full w-full object-contain">
                </div>

                <div>
                    <h3 class="text-xl font-black text-white">{{ data_get($footerContent, 'brand_name') }}</h3>
                    <p class="text-sm text-emerald-300">{{ data_get($footerContent, 'brand_city') }}</p>
                </div>
            </div>

            <p class="mt-6 max-w-xl text-sm leading-relaxed text-slate-400">
                {{ data_get($footerContent, 'description') }}
            </p>
        </div>

        <div>
            <h4 class="font-black text-white">Link Cepat</h4>
            <div class="mt-5 space-y-3 text-sm">
                <a href="{{ route('kampus.home') }}" class="block transition hover:text-amber-300">Beranda</a>
                <a href="#tentang" class="block transition hover:text-amber-300">Tentang Kampus</a>
                <a href="#prodi" class="block transition hover:text-amber-300">Program Studi</a>
                <a href="{{ route('kampus.articles.index') }}" class="block transition hover:text-amber-300">Berita</a>
                <a href="{{ route('kampus.announcements.index') }}" class="block transition hover:text-amber-300">Pengumuman</a>
                <a href="{{ route('kampus.gallery.index') }}" class="block transition hover:text-amber-300">Galeri</a>
                <a href="{{ route('siakad.home') }}" class="block transition hover:text-amber-300">Portal SIAKAD</a>
            </div>
        </div>

        <div>
            <h4 class="font-black text-white">Kontak Kampus</h4>
            <div class="mt-5 space-y-4 text-sm text-slate-400">
                <div>
                    <p class="font-bold text-slate-200">Alamat</p>
                    <p class="mt-1">{{ data_get($footerContent, 'address') }}</p>
                </div>
                <div>
                    <p class="font-bold text-slate-200">Email</p>
                    <p class="mt-1">{{ data_get($footerContent, 'email') }}</p>
                </div>
                <div>
                    <p class="font-bold text-slate-200">Telepon</p>
                    <p class="mt-1">{{ data_get($footerContent, 'phone') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-6 py-6 text-sm text-slate-500 md:flex-row md:items-center md:justify-between">
            <p>&copy; {{ date('Y') }} {{ data_get($footerContent, 'copyright_text') }}</p>

            <div class="flex gap-4">
                <a href="{{ route('siakad.home') }}" class="transition hover:text-amber-300">SIAKAD STIKS-TAM</a>
                <a href="{{ route('login') }}" class="transition hover:text-amber-300">Login</a>
            </div>
        </div>
    </div>
</footer>
