<header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-6 py-4">
    <div class="flex items-center justify-between gap-4">

        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">
                Portal Mahasiswa
            </h2>

            <p class="text-sm text-slate-500 dark:text-slate-400">
                Sistem Informasi Akademik STIKS Tamalanrea Makassar
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a
                href="{{ route('profile.edit') }}"
                class="hidden md:inline-flex items-center rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:border-emerald-300 hover:bg-emerald-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-emerald-500 dark:hover:bg-slate-700 dark:hover:text-emerald-300"
            >
                Profil Saya
            </a>
            <button
                onclick="toggleTheme()"
                class="w-10 h-10 rounded-xl border border-emerald-100 dark:border-slate-700 bg-emerald-50 dark:bg-slate-800 flex items-center justify-center hover:bg-emerald-100 dark:hover:bg-slate-700 transition"
                title="Ganti Tema"
            >
                🌙
            </button>

            <div class="flex items-center gap-3 bg-emerald-50 dark:bg-slate-800 rounded-2xl px-3 py-2 border border-emerald-100 dark:border-slate-700">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold shadow-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="hidden md:block">
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-emerald-700 dark:text-emerald-300">
                        Mahasiswa
                    </p>
                </div>
            </div>
        </div>

    </div>
</header>
