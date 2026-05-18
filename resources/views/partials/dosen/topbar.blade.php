<header class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-6 py-4">

    <div class="flex items-center justify-between gap-6">

        {{-- Kiri --}}
        <div>
            <h2 class="text-2xl font-black text-slate-800 dark:text-white">
                @yield('title', 'Dashboard Dosen')
            </h2>

            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Kelola kelas, materi, tugas, presensi, dan nilai mahasiswa.
            </p>
        </div>

        {{-- Kanan --}}
        <div class="flex items-center gap-3">
            <a
                href="{{ route('profile.edit') }}"
                class="hidden md:inline-flex items-center rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:border-emerald-500 dark:hover:bg-slate-700 dark:hover:text-emerald-300"
            >
                Profil Saya
            </a>

            {{-- Tombol Dark Mode --}}
            <button
                onclick="
                    document.documentElement.classList.toggle('dark');
                    localStorage.setItem(
                        'theme',
                        document.documentElement.classList.contains('dark') ? 'dark' : 'light'
                    );
                "
                class="w-11 h-11 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-white flex items-center justify-center hover:scale-105 transition"
                title="Toggle Theme"
            >
                🌙
            </button>

            {{-- User Info --}}
            <div class="hidden md:block text-right">
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Dosen
                </p>

                <p class="text-sm font-bold text-slate-800 dark:text-white">
                    {{ auth()->user()->dosen->nama ?? auth()->user()->name }}
                </p>
            </div>

            {{-- Avatar --}}
            <div class="w-11 h-11 rounded-full bg-gradient-to-br from-emerald-600 to-emerald-500 text-white flex items-center justify-center font-black shadow">
                D
            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="px-4 py-2 rounded-xl bg-red-500 text-white text-sm font-bold hover:bg-red-600 transition shadow-sm">
                    Logout
                </button>
            </form>

        </div>

    </div>

</header>
