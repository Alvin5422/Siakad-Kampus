<header class="sticky top-0 z-50 border-b border-emerald-400/10 bg-slate-950/80 backdrop-blur-xl">

    <div class="max-w-7xl mx-auto px-6 py-4">

        <div class="flex items-center justify-between gap-6">

            {{-- Brand --}}
            <a href="{{ route('siakad.home') }}" class="flex items-center gap-4 group">

                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/10 backdrop-blur flex items-center justify-center shadow-xl overflow-hidden">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Logo Kampus"
                        class="w-full h-full object-contain p-2"
                    >
                </div>

                <div>
                    <h1 class="text-white text-lg font-black leading-tight group-hover:text-emerald-300 transition">
                        SIAKAD STIKS-TAM
                    </h1>

                    <p class="text-xs text-emerald-200">
                        Sistem Akademik Digital
                    </p>
                </div>

            </a>

            {{-- Menu Desktop --}}
            <nav class="hidden lg:flex items-center gap-8 text-sm font-semibold text-slate-200">

                <a href="#fitur" class="hover:text-emerald-300 transition">
                    Fitur
                </a>

                <a href="#portal" class="hover:text-emerald-300 transition">
                    Portal Role
                </a>

                <a href="#akses" class="hover:text-emerald-300 transition">
                    Akses
                </a>

                <a href="{{ route('kampus.home') }}" class="hover:text-amber-300 transition">
                    Website Kampus
                </a>

            </nav>

            {{-- Action --}}
            <div class="flex items-center gap-3">

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-5 py-2.5 rounded-xl bg-emerald-500 text-white font-black hover:bg-emerald-400 transition shadow-lg shadow-emerald-500/20">
                        Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-5 py-2.5 rounded-xl bg-amber-400 text-slate-900 font-black hover:bg-amber-300 transition shadow-lg shadow-amber-400/20">
                        Login
                    </a>
                @endauth

            </div>

        </div>

    </div>

</header>