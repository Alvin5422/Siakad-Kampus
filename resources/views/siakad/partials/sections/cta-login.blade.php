<section id="akses" class="relative py-20 bg-slate-950 text-white overflow-hidden">

    {{-- Background --}}
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-emerald-950 via-slate-950 to-emerald-950"></div>
    <div class="pointer-events-none absolute -top-24 left-10 w-72 h-72 rounded-full bg-emerald-400/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 right-10 w-80 h-80 rounded-full bg-amber-400/10 blur-3xl"></div>

    <div class="relative max-w-6xl mx-auto px-6">

        <div class="rounded-[2rem] bg-white/5 border border-white/10 backdrop-blur-xl p-8 md:p-12 shadow-2xl">

            <div class="grid lg:grid-cols-2 gap-10 items-center">

                {{-- Kiri --}}
                <div>

                    <p class="text-emerald-300 font-black tracking-widest">
                        AKSES PORTAL AKADEMIK
                    </p>

                    <h2 class="mt-4 text-4xl md:text-5xl font-black leading-tight">
                        Kelola Aktivitas Akademik Lebih Cepat & Modern
                    </h2>

                    <p class="mt-6 text-slate-300 leading-relaxed text-lg">
                        Gunakan SIAKAD STIKS-TAM untuk mengakses layanan akademik
                        kapan saja dan di mana saja. Karena antre hanya cocok
                        untuk beli gorengan, bukan urusan kampus.
                    </p>

                    <div class="mt-8 grid sm:grid-cols-2 gap-4">

                        <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                            <p class="text-xs text-emerald-200">Sistem</p>
                            <h4 class="mt-2 text-xl font-black text-emerald-300">
                                Online 24/7
                            </h4>
                        </div>

                        <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                            <p class="text-xs text-emerald-200">Portal</p>
                            <h4 class="mt-2 text-xl font-black text-amber-300">
                                4 Role Aktif
                            </h4>
                        </div>

                    </div>

                </div>

                {{-- Kanan --}}
                <div class="space-y-5">

                    @auth

                        <div class="rounded-3xl bg-emerald-400/10 border border-emerald-300/20 p-7">

                            <p class="text-sm text-emerald-200">
                                Status Login
                            </p>

                            <h3 class="mt-3 text-3xl font-black text-white">
                                Anda Sudah Masuk
                            </h3>

                            <p class="mt-4 text-slate-300">
                                Lanjutkan ke dashboard sesuai role akun Anda.
                            </p>

                            <a href="{{ route('dashboard') }}"
                               class="mt-7 inline-flex w-full justify-center px-6 py-4 rounded-2xl bg-emerald-500 text-white font-black hover:bg-emerald-400 transition shadow-xl shadow-emerald-500/25">
                                Buka Dashboard Saya
                            </a>

                        </div>

                    @else

                        <div class="rounded-3xl bg-white/5 border border-white/10 p-7">

                            <p class="text-sm text-slate-300">
                                Belum Login
                            </p>

                            <h3 class="mt-3 text-3xl font-black text-white">
                                Masuk ke Sistem Sekarang
                            </h3>

                            <p class="mt-4 text-slate-300">
                                Gunakan email dan password akun resmi Anda.
                            </p>

                            <a href="{{ route('login') }}"
                               class="mt-7 inline-flex w-full justify-center px-6 py-4 rounded-2xl bg-amber-400 text-slate-950 font-black hover:bg-amber-300 transition shadow-xl shadow-amber-400/25">
                                Login SIAKAD
                            </a>

                        </div>

                    @endauth

                    {{-- Tombol kembali --}}
                    <a href="{{ route('kampus.home') }}"
                       class="inline-flex w-full justify-center px-6 py-4 rounded-2xl bg-white/5 border border-white/10 text-white font-bold hover:bg-white/10 transition">
                        Kembali ke Website Kampus
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>
