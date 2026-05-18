<header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-6 py-4 transition-colors duration-300">
    <div class="flex items-center justify-between gap-4">

        {{-- Kiri --}}
        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                Superadmin Panel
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
                    placeholder="Cari mahasiswa, dosen, prodi..."
                    class="w-full rounded-xl border border-slate-300 dark:border-slate-700
                    bg-white dark:bg-slate-800
                    text-slate-700 dark:text-white px-4 py-2 pl-10 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                >

                <span class="absolute left-3 top-2.5 text-slate-400">
                    🔍
                </span>
            </div>
        </div>

        {{-- Kanan --}}
        <div class="flex items-center gap-4">

            {{-- Semester --}}
            <div class="hidden md:block text-right">
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Semester Aktif
                </p>
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
                    Ganjil 2026/2027
                </p>
            </div>

            {{-- Notif --}}
            <button class="relative w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition">
                🔔
                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            <button
                id="theme-toggle"
                type="button"
                class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-200 flex items-center justify-center hover:bg-slate-200 dark:hover:bg-slate-700 transition"
            >
                <span id="theme-toggle-icon">🌙</span>
            </button>

            {{-- User --}}
            <div class="flex items-center gap-3">
                <a
                    href="{{ route('profile.edit') }}"
                    class="hidden md:inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-emerald-500 dark:hover:bg-slate-700 dark:hover:text-emerald-300"
                >
                    Profil Saya
                </a>

                <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>

                <div class="hidden md:block">
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Superadmin
                    </p>
                </div>

            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    class="px-4 py-2 rounded-xl bg-red-500 text-white text-sm hover:bg-red-600 transition">
                    Logout
                </button>
            </form>

        </div>

    </div>

</header>
