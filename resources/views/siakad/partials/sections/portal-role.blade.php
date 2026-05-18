<section id="portal" class="relative py-20 bg-slate-950 text-white overflow-hidden">

    {{-- Background --}}
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-slate-950 via-emerald-950/40 to-slate-950"></div>
    <div class="pointer-events-none absolute -top-32 right-0 w-96 h-96 rounded-full bg-emerald-400/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 left-0 w-96 h-96 rounded-full bg-amber-400/10 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-6">

        {{-- Header --}}
        <div class="text-center max-w-3xl mx-auto">
            <p class="text-emerald-300 font-black tracking-widest">
                PORTAL ROLE
            </p>

            <h2 class="mt-4 text-4xl md:text-5xl font-black leading-tight">
                Akses Sistem Berdasarkan Peran
            </h2>

            <p class="mt-5 text-slate-300 leading-relaxed">
                Setiap pengguna memiliki akses sesuai perannya. Mahasiswa, dosen,
                BAAK, dan superadmin masuk ke dashboard masing-masing. Tidak semua
                orang perlu memegang tombol nuklir, mengejutkan memang.
            </p>
        </div>

        {{-- Role Cards --}}
        <div class="mt-14 grid md:grid-cols-2 xl:grid-cols-4 gap-6">

            @foreach([
                [
                    'role' => 'Mahasiswa',
                    'kode' => 'MHS',
                    'desc' => 'Akses KRS, jadwal kuliah, presensi, tugas, KHS, dan transkrip akademik.',
                    'items' => ['KRS Online', 'KHS', 'Presensi', 'Tugas']
                ],
                [
                    'role' => 'Dosen',
                    'kode' => 'DSN',
                    'desc' => 'Kelola kelas, presensi, materi kuliah, tugas, dan input nilai mahasiswa.',
                    'items' => ['Kelas', 'Materi', 'Presensi', 'Nilai']
                ],
                [
                    'role' => 'BAAK',
                    'kode' => 'BAK',
                    'desc' => 'Monitoring data akademik, KRS, KHS, transkrip, mahasiswa, dan dosen.',
                    'items' => ['KRS', 'KHS', 'Transkrip', 'Data Akademik']
                ],
                [
                    'role' => 'Superadmin',
                    'kode' => 'ADM',
                    'desc' => 'Kelola master data, user, sistem, role, dan kontrol penuh aplikasi.',
                    'items' => ['User', 'Master Data', 'Log', 'Sistem']
                ],
            ] as $portal)

            <div class="group relative rounded-[2rem] bg-white/5 border border-white/10 backdrop-blur-xl p-6 hover:-translate-y-2 hover:bg-emerald-400/10 hover:border-emerald-300/30 transition duration-300 overflow-hidden">

                {{-- Glow kecil --}}
                <div class="pointer-events-none absolute -top-20 -right-20 w-40 h-40 rounded-full bg-emerald-400/10 blur-2xl group-hover:bg-amber-400/20 transition"></div>

                <div class="relative">

                    <div class="w-16 h-16 rounded-2xl bg-emerald-400/10 border border-emerald-300/20 flex items-center justify-center text-emerald-300 font-black group-hover:bg-amber-400 group-hover:text-slate-950 transition">
                        {{ $portal['kode'] }}
                    </div>

                    <h3 class="mt-6 text-2xl font-black text-white">
                        Portal {{ $portal['role'] }}
                    </h3>

                    <p class="mt-4 text-sm text-slate-300 leading-relaxed">
                        {{ $portal['desc'] }}
                    </p>

                    <div class="mt-6 space-y-3">
                        @foreach($portal['items'] as $item)
                            <div class="flex items-center gap-3 text-sm text-emerald-100">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                {{ $item }}
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-7">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex w-full justify-center px-5 py-3 rounded-2xl bg-emerald-500 text-white font-black hover:bg-emerald-400 transition">
                                Masuk Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex w-full justify-center px-5 py-3 rounded-2xl bg-white/10 border border-white/10 text-white font-black hover:bg-amber-400 hover:text-slate-950 transition">
                                Login sebagai {{ $portal['role'] }}
                            </a>
                        @endauth
                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>
