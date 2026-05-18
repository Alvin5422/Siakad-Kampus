<footer class="relative bg-slate-950 text-slate-400 border-t border-white/10">

    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-emerald-950/40 via-slate-950 to-emerald-950/40"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-12">

        <div class="grid lg:grid-cols-3 gap-10">

            {{-- Brand --}}
            <div>
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center overflow-hidden">
                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="Logo Kampus"
                            class="w-full h-full object-contain p-2"
                        >
                    </div>

                    <div>
                        <h3 class="text-white text-xl font-black">
                            SIAKAD STIKS-TAM
                        </h3>
                        <p class="text-sm text-emerald-300">
                            Sistem Akademik Digital
                        </p>
                    </div>
                </div>

                <p class="mt-6 text-sm leading-relaxed">
                    Gateway resmi Sistem Informasi Akademik STIKS Tamalanrea untuk
                    mahasiswa, dosen, BAAK, dan superadmin. Tidak perlu drama
                    mencari menu akademik di tempat yang salah.
                </p>
            </div>

            {{-- Link --}}
            <div>
                <h4 class="text-white font-black">
                    Akses Cepat
                </h4>

                <div class="mt-5 space-y-3 text-sm">
                    <a href="{{ route('kampus.home') }}" class="block hover:text-amber-300 transition">
                        Website Kampus
                    </a>

                    <a href="{{ route('siakad.home') }}" class="block hover:text-amber-300 transition">
                        Gateway SIAKAD
                    </a>

                    <a href="{{ route('login') }}" class="block hover:text-amber-300 transition">
                        Login
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="block hover:text-emerald-300 transition">
                            Dashboard Saya
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Status --}}
            <div>
                <h4 class="text-white font-black">
                    Status Sistem
                </h4>

                <div class="mt-5 space-y-4 text-sm">

                    <div class="flex items-center justify-between gap-4 rounded-2xl bg-white/5 border border-white/10 px-5 py-4">
                        <span>SIAKAD</span>
                        <span class="text-emerald-300 font-black">Online</span>
                    </div>

                    <div class="flex items-center justify-between gap-4 rounded-2xl bg-white/5 border border-white/10 px-5 py-4">
                        <span>Akses Role</span>
                        <span class="text-amber-300 font-black">4 Portal</span>
                    </div>

                </div>
            </div>

        </div>

        {{-- Bottom --}}
        <div class="mt-12 pt-6 border-t border-white/10 flex flex-col md:flex-row md:items-center md:justify-between gap-4 text-sm">

            <p>
                © {{ date('Y') }} SIAKAD STIKS-TAM. All rights reserved.
            </p>

            <p class="text-emerald-300 font-semibold">
                STIKS Tamalanrea Makassar
            </p>

        </div>

    </div>

</footer>
