@php
    $activeClass = 'flex items-center gap-3 rounded-xl border border-white/10 bg-white/15 px-4 py-3 text-sm font-semibold text-white transition';
    $normalClass = 'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold text-emerald-100 transition hover:bg-white/10 hover:text-white';
@endphp

<aside class="flex min-h-screen w-72 flex-col bg-gradient-to-b from-emerald-950 via-slate-950 to-slate-900 text-white">
    <div class="border-b border-white/10 p-6">
        <div class="flex items-center justify-center rounded-2xl bg-white p-4 shadow-sm">
            <img
                src="{{ asset('assets/logo/logo-kampus.png') }}"
                alt="Logo Kampus"
                class="max-h-20 object-contain"
            >
        </div>

        <h1 class="mt-5 text-xl font-black">DOSEN PANEL</h1>
        <p class="mt-1 text-xs text-emerald-200">SIAKAD STIKS Tamalanrea</p>
    </div>

    <nav class="flex-1 space-y-2 overflow-y-auto p-4">
        <a href="{{ route('dosen.dashboard') }}"
           class="{{ request()->routeIs('dosen.dashboard') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-9 9 9M5 10v10h14V10"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <p class="px-4 pb-2 pt-5 text-[11px] font-bold uppercase tracking-wider text-emerald-300">Perkuliahan</p>

        <a href="{{ route('dosen.kelas.index') }}"
           class="{{ request()->routeIs('dosen.kelas.index') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a2 2 0 012-2h12v18H6a2 2 0 01-2-2V5zm4 2h6m-6 4h6"/>
            </svg>
            <span>Ruang Kelas</span>
        </a>

        <a href="{{ route('dosen.kelas.index') }}"
           class="{{ request()->routeIs('dosen.kelas.presensi*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Presensi</span>
        </a>

        <a href="{{ route('dosen.kelas.index') }}"
           class="{{ request()->routeIs('dosen.kelas.tugas*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5h6m-7 4h8m-8 4h5m-7 7h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Tugas</span>
        </a>

        <p class="px-4 pb-2 pt-5 text-[11px] font-bold uppercase tracking-wider text-emerald-300">Akademik</p>

        <a href="{{ route('dosen.nilai.index') }}"
           class="{{ request()->routeIs('dosen.nilai.*') || request()->routeIs('dosen.kelas.nilai*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 17l3-3 2 2 5-6M5 5h14a1 1 0 011 1v12a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
            </svg>
            <span>Input Nilai</span>
        </a>

        <p class="px-4 pb-2 pt-5 text-[11px] font-bold uppercase tracking-wider text-emerald-300">Bantuan</p>

        <a href="{{ route('help-center.index') }}"
           class="{{ request()->routeIs('help-center.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6M7 5h10a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 3V7a2 2 0 012-2z"/>
            </svg>
            <span>Panduan Penggunaan</span>
        </a>

        <a href="{{ route('profile.edit') }}"
           class="{{ request()->routeIs('profile.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0"/>
            </svg>
            <span>Profil Saya</span>
        </a>
    </nav>

    <div class="border-t border-white/10 p-4">
        <div class="rounded-2xl bg-white/10 p-4">
            <p class="text-xs text-emerald-200">Login sebagai</p>
            <p class="mt-1 text-sm font-bold">{{ auth()->user()->dosen->nama ?? auth()->user()->name }}</p>
            <p class="mt-1 text-xs text-emerald-300">Dosen</p>
        </div>
    </div>
</aside>
