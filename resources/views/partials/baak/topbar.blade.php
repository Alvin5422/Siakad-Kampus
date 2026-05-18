<header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-6 py-4">
    <div class="flex items-center justify-between gap-4">

        {{-- Kiri --}}
        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                BAAK Panel
            </h2>

            <p class="text-sm text-slate-500 dark:text-slate-400">
                Sistem Informasi Akademik STIKS Tamalanrea Makassar
            </p>
        </div>

        {{-- Tengah --}}
        <div class="hidden lg:block w-full max-w-md">
            <div class="relative">
                <input
                    type="text"
                    placeholder="Cari mahasiswa, dosen, KRS..."
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700
                    bg-white dark:bg-slate-800
                    text-slate-700 dark:text-white px-4 py-2 pl-10
                    focus:ring-2 focus:ring-emerald-500 focus:outline-none"
                >

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 absolute left-3 top-2.5 text-slate-400"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/>
                </svg>
            </div>
        </div>

        {{-- Kanan --}}
        <div class="flex items-center gap-3">
            <a
                href="{{ route('profile.edit') }}"
                class="hidden md:inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-emerald-500 dark:hover:bg-slate-700 dark:hover:text-emerald-300"
            >
                Profil Saya
            </a>

            <div class="hidden xl:block text-right">
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Semester Aktif
                </p>

                <p class="text-sm font-bold text-slate-800 dark:text-white">
                    {{ $tahunAktif ? $tahunAktif->nama : 'Belum Aktif' }}
                </p>
            </div>

            <button class="relative w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5 text-slate-600 dark:text-slate-300"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M15 17h5l-1.4-1.4A2 2 0 0118 14.17V11a6 6 0 10-12 0v3.17c0 .53-.21 1.04-.59 1.43L4 17h5m6 0a3 3 0 11-6 0m6 0H9"/>
                </svg>

                <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            <div class="flex items-center gap-3 bg-slate-100 dark:bg-slate-800 px-3 py-2 rounded-2xl border border-slate-200 dark:border-slate-700">

                <div class="w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'B', 0, 1)) }}
                </div>

                <div class="hidden md:block">
                    <p class="text-sm font-semibold text-slate-700 dark:text-white">
                        {{ auth()->user()->name ?? 'BAAK User' }}
                    </p>

                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Bagian Akademik
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="ml-2 px-4 py-2 rounded-xl bg-red-500 text-white text-xs font-bold hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </div>
</header>
