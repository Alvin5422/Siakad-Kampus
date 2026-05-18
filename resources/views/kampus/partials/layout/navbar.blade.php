<header class="sticky top-0 z-50 bg-emerald-950/95 backdrop-blur border-b border-white/10 shadow-lg">

    <div class="max-w-7xl mx-auto px-6 py-4">

        <div class="flex items-center justify-between gap-6">

            {{-- Logo + Brand --}}
            <a href="{{ route('kampus.home') }}" class="flex items-center gap-4">

                <div class="w-14 h-14 rounded-2xl bg-white p-2 flex items-center justify-center shadow-md">
                    <img
                        src="{{ asset('assets/logo/logo-kampus.png') }}"
                        alt="Logo Kampus"
                        class="w-full h-full object-contain"
                    >
                </div>

                <div>
                    <h1 class="text-white font-black text-lg leading-tight">
                        {{ $campusName }}
                    </h1>

                    <p class="text-emerald-200 text-xs">
                        Website Resmi Kampus
                    </p>
                </div>

            </a>

            {{-- Menu Desktop --}}
            <nav class="hidden lg:flex items-center gap-8 text-sm font-semibold text-white">

                <a href="#tentang" class="hover:text-amber-300 transition">
                    Tentang
                </a>

                <a href="#prodi" class="hover:text-amber-300 transition">
                    Program Studi
                </a>

                <a href="#berita" class="hover:text-amber-300 transition">
                    Berita
                </a>

                <a href="#pengumuman" class="hover:text-amber-300 transition">
                    Pengumuman
                </a>

                <a href="#galeri" class="hover:text-amber-300 transition">
                    Galeri
                </a>

                <a href="#kontak" class="hover:text-amber-300 transition">
                    Kontak
                </a>

            </nav>

            {{-- Action --}}
            <div class="flex items-center gap-3">

                <a href="{{ route('siakad.home') }}"
                   class="px-5 py-2.5 rounded-xl bg-amber-400 text-slate-900 font-bold hover:bg-amber-300 transition">
                    Masuk SIAKAD
                </a>

                <a href="{{ route('kampus.articles.index') }}"
                   class="hidden rounded-xl border border-white/15 px-5 py-2.5 font-bold text-white transition hover:bg-white/10 xl:inline-flex">
                    Berita Kampus
                </a>

            </div>

        </div>

    </div>

</header>
