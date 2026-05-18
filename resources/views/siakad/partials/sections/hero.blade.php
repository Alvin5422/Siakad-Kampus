<section class="relative overflow-hidden bg-slate-950 text-white">

    {{-- Background Glow --}}
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(16,185,129,0.28),transparent_35%),radial-gradient(circle_at_bottom_right,rgba(245,158,11,0.20),transparent_35%)]"></div>
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-emerald-950/80 via-slate-950 to-slate-950"></div>

    {{-- Grid Pattern --}}
    <div class="pointer-events-none absolute inset-0 opacity-[0.08]"
         style="background-image: linear-gradient(rgba(255,255,255,.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.5) 1px, transparent 1px); background-size: 48px 48px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-6 py-24 lg:py-28 grid lg:grid-cols-2 gap-14 items-center">

        {{-- Left Content --}}
        <div>

            <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-emerald-400/10 border border-emerald-300/20 text-emerald-200 text-sm font-bold">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-lg shadow-emerald-400/60"></span>
                Gateway Akademik Digital STIKS-TAM
            </div>

            <h2 class="mt-7 text-4xl md:text-6xl font-black leading-tight">
                Satu Portal untuk
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 to-amber-300">
                    Seluruh Aktivitas Akademik
                </span>
            </h2>

            <p class="mt-6 text-lg text-emerald-50/80 leading-relaxed max-w-2xl">
                SIAKAD STIKS-TAM menghubungkan mahasiswa, dosen, BAAK, dan superadmin
                dalam satu sistem digital untuk KRS, presensi, tugas, nilai, KHS,
                transkrip, dan layanan akademik lainnya.
            </p>

            <div class="mt-9 flex flex-wrap gap-4">

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="px-7 py-4 rounded-2xl bg-emerald-500 text-white font-black hover:bg-emerald-400 transition shadow-xl shadow-emerald-500/25">
                        Masuk Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-7 py-4 rounded-2xl bg-amber-400 text-slate-950 font-black hover:bg-amber-300 transition shadow-xl shadow-amber-400/25">
                        Login SIAKAD
                    </a>
                @endauth

                <a href="{{ route('kampus.home') }}"
                   class="px-7 py-4 rounded-2xl bg-white/10 border border-white/10 text-white font-bold hover:bg-white/15 transition">
                    Kembali ke Website Kampus
                </a>

            </div>

            {{-- Mini Status --}}
            <div class="mt-10 grid sm:grid-cols-3 gap-4 max-w-2xl">

                <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                    <p class="text-xs text-emerald-200">Status Sistem</p>
                    <h4 class="mt-1 font-black text-emerald-300">Online</h4>
                </div>

                <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                    <p class="text-xs text-emerald-200">Akses Role</p>
                    <h4 class="mt-1 font-black text-white">4 Portal</h4>
                </div>

                <div class="rounded-2xl bg-white/5 border border-white/10 p-4">
                    <p class="text-xs text-emerald-200">Layanan</p>
                    <h4 class="mt-1 font-black text-amber-300">24/7</h4>
                </div>

            </div>

        </div>

        {{-- Right Visual --}}
        <div class="relative">

            {{-- Glow belakang card --}}
            <div class="absolute -inset-6 bg-gradient-to-br from-emerald-400/20 to-amber-400/20 rounded-[2.5rem] blur-2xl"></div>

            <div class="relative rounded-[2rem] bg-white/10 border border-white/10 backdrop-blur-xl p-6 shadow-2xl">

                {{-- Top bar mockup --}}
                <div class="flex items-center justify-between border-b border-white/10 pb-5">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-red-400"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                        <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                    </div>

                    <span class="text-xs text-emerald-200 font-bold">
                        SIAKAD CONTROL PANEL
                    </span>
                </div>

                {{-- Dashboard preview --}}
                <div class="mt-6 space-y-5">

                    <div class="rounded-3xl bg-emerald-400/10 border border-emerald-300/20 p-5">
                        <p class="text-sm text-emerald-200">Semester Aktif</p>
                        <h3 class="mt-2 text-2xl font-black text-white">
                            2026/2027 Ganjil
                        </h3>
                    </div>

                    <div class="grid grid-cols-2 gap-4">

                        <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                            <p class="text-xs text-slate-300">KRS</p>
                            <h4 class="mt-2 text-2xl font-black text-emerald-300">
                                Online
                            </h4>
                        </div>

                        <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                            <p class="text-xs text-slate-300">Nilai</p>
                            <h4 class="mt-2 text-2xl font-black text-amber-300">
                                Real-Time
                            </h4>
                        </div>

                        <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                            <p class="text-xs text-slate-300">Presensi</p>
                            <h4 class="mt-2 text-2xl font-black text-white">
                                Digital
                            </h4>
                        </div>

                        <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                            <p class="text-xs text-slate-300">KHS</p>
                            <h4 class="mt-2 text-2xl font-black text-emerald-300">
                                PDF
                            </h4>
                        </div>

                    </div>

                    {{-- Progress list --}}
                    <div class="rounded-3xl bg-slate-950/50 border border-white/10 p-5">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-bold text-white">Kesiapan Akademik</p>
                            <p class="text-sm font-black text-emerald-300">85%</p>
                        </div>

                        <div class="mt-4 h-3 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full w-[85%] rounded-full bg-gradient-to-r from-emerald-400 to-amber-300"></div>
                        </div>

                        <p class="mt-3 text-xs text-slate-400">
                            Placeholder indikator sistem. Nanti bisa diganti data real.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>
