@php
    $activeClass = 'bg-emerald-500 text-white shadow-lg shadow-emerald-950/40';
    $normalClass = 'text-emerald-100 hover:bg-white/10 hover:text-white';
@endphp

<aside class="flex min-h-screen w-72 flex-col border-r border-emerald-800/40 bg-gradient-to-b from-emerald-950 via-emerald-900 to-slate-950 text-white">
    <div class="border-b border-white/10 p-6">
        <div class="flex items-center justify-center rounded-2xl bg-white p-4 shadow-sm">
            <img
                src="{{ asset('assets/logo/logo-kampus.png') }}"
                alt="Logo Kampus"
                class="max-h-20 object-contain"
            >
        </div>

        <div class="mt-4 text-center">
            <h1 class="text-lg font-extrabold tracking-wide">SIAKAD STIKS</h1>
            <p class="mt-1 text-xs text-emerald-200">Portal Mahasiswa</p>
        </div>
    </div>

    <div class="border-b border-white/10 p-4">
        <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
            <p class="text-sm font-bold">{{ auth()->user()->name }}</p>
            <p class="mt-1 text-xs text-emerald-200">{{ auth()->user()->mahasiswa->nim ?? 'NIM belum tersedia' }}</p>
            <div class="mt-3 inline-flex rounded-full border border-amber-300/20 bg-amber-400/15 px-3 py-1 text-xs font-semibold text-amber-200">
                {{ strtoupper(auth()->user()->mahasiswa->jenis_mahasiswa ?? 'reguler') }}
            </div>
        </div>
    </div>

    <nav class="flex-1 space-y-2 overflow-y-auto p-4 text-sm">
        <a href="{{ route('mahasiswa.dashboard') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('mahasiswa.dashboard') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-9 9 9M5 10v10h14V10"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <div class="px-4 pb-1 pt-4 text-xs uppercase tracking-wider text-emerald-300/70">Pembelajaran</div>

        <a href="{{ route('mahasiswa.kelas.index') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('mahasiswa.kelas.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 21V5a1 1 0 011-1h14a1 1 0 011 1v16M8 21v-5h8v5M8 8h.01M12 8h.01M16 8h.01"/>
            </svg>
            <span>Ruang Kelas</span>
        </a>

        <a href="{{ route('mahasiswa.krs.index') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('mahasiswa.krs.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 4h10a2 2 0 012 2v14l-4-2-3 2-3-2-4 2V6a2 2 0 012-2zM9 12h6m-6 4h6"/>
            </svg>
            <span>KRS Online</span>
        </a>

        <a href="{{ route('mahasiswa.kelas.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a2 2 0 012-2h12v18H6a2 2 0 01-2-2V5zm4 2h6m-6 4h6"/>
            </svg>
            <span>Materi</span>
        </a>

        <a href="{{ route('mahasiswa.kelas.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m-9 4h8a2 2 0 002-2V8a2 2 0 00-2-2H6a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
            <span>Video Pembelajaran</span>
        </a>

        <a href="{{ route('mahasiswa.kelas.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Presensi</span>
        </a>

        <a href="{{ route('mahasiswa.kelas.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5h6m-7 4h8m-8 4h5m-7 7h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Tugas</span>
        </a>
        <div class="px-4 pb-1 pt-4 text-xs uppercase tracking-wider text-emerald-300/70">Akademik</div>

        <a href="{{ route('mahasiswa.khs.index') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('mahasiswa.khs.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 4h10a2 2 0 012 2v14l-4-2-3 2-3-2-4 2V6a2 2 0 012-2zM9 12h6m-6 4h6"/>
            </svg>
            <span>KHS</span>
        </a>

        <a href="{{ route('mahasiswa.transkrip.index') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('mahasiswa.transkrip.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-3 2-3-2-4 2V6a2 2 0 012-2z"/>
            </svg>
            <span>Transkrip</span>
        </a>

        <div class="px-4 pb-1 pt-4 text-xs uppercase tracking-wider text-emerald-300/70">Bantuan</div>

        <a href="{{ route('help-center.index') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('help-center.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6M7 5h10a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 3V7a2 2 0 012-2z"/>
            </svg>
            <span>Panduan Penggunaan</span>
        </a>

        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('profile.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0"/>
            </svg>
            <span>Profil Saya</span>
        </a>
    </nav>

    <div class="border-t border-white/10 p-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-500/10 px-4 py-3 font-semibold text-red-200 transition hover:bg-red-500 hover:text-white"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m-8.25-3h12m0 0-3-3m3 3-3 3"/>
                </svg>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
