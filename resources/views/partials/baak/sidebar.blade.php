@php
    $activeClass = 'flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 text-white border border-white/10 shadow-sm';
    $normalClass = 'flex items-center gap-3 px-4 py-3 rounded-xl text-emerald-100/80 hover:bg-white/10 hover:text-white transition duration-200';
    $menuTitle = 'text-[11px] uppercase tracking-widest text-emerald-200/70 font-semibold px-4 pt-4 pb-2';
@endphp

<aside class="sticky top-0 w-72 h-screen bg-gradient-to-b from-emerald-950 via-emerald-950 to-slate-950 text-white flex flex-col border-r border-emerald-900/40">

    {{-- Logo --}}
    <div class="p-6 border-b border-white/10">
        <div class="bg-white rounded-2xl p-4 flex items-center justify-center shadow-sm">
            <img
                src="{{ asset('assets/logo/logo-kampus.png') }}"
                alt="Logo Kampus"
                class="max-h-20 object-contain"
            >
        </div>

        <div class="text-center mt-4">
            <h1 class="text-lg font-extrabold tracking-wide">
                SIAKAD STIKS
            </h1>
            <p class="text-xs text-emerald-200 mt-1">
                Panel BAAK
            </p>
        </div>
    </div>

    {{-- Menu --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 custom-scrollbar">

        <p class="{{ $menuTitle }}">Utama</p>

        <a href="{{ route('baak.dashboard') }}"
           class="{{ request()->routeIs('baak.dashboard') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M3 12l9-9 9 9M5 10v10h14V10"/>
            </svg>
            <span>Dashboard</span>
        </a>

        <p class="{{ $menuTitle }}">Akademik</p>

        <a href="{{ route('baak.mahasiswa.index') }}" class="{{ request()->routeIs('baak.mahasiswa.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m-6-4.5V12m12 4.5V12"/>
            </svg>
            <span>Mahasiswa</span>
        </a>

        <a href="{{ route('baak.dosen.index') }}" class="{{ request()->routeIs('baak.dosen.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0"/>
            </svg>
            <span>Dosen</span>
        </a>

        <a href="{{ route('baak.program-studi.index') }}" class="{{ request()->routeIs('baak.program-studi.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 21V5a1 1 0 011-1h14a1 1 0 011 1v16M8 21v-5h8v5M8 8h.01M12 8h.01M16 8h.01M8 12h.01M12 12h.01M16 12h.01"/>
            </svg>
            <span>Program Studi</span>
        </a>

        <a href="{{ route('baak.mata-kuliah.index') }}" class="{{ request()->routeIs('baak.mata-kuliah.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a2 2 0 012-2h12v18H6a2 2 0 01-2-2V5zm4 2h6m-6 4h6"/>
            </svg>
            <span>Mata Kuliah</span>
        </a>

        <a href="{{ route('baak.kelas-kuliah.index') }}" class="{{ request()->routeIs('baak.kelas-kuliah.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
            </svg>
            <span>Kelas Kuliah</span>
        </a>

        <p class="{{ $menuTitle }}">Proses</p>

        <a href="{{ route('baak.krs.index') }}" class="{{ request()->routeIs('baak.krs.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 4h10a2 2 0 012 2v14l-4-2-3 2-3-2-4 2V6a2 2 0 012-2zM9 12h6m-6 4h6"/>
            </svg>
            <span>KRS</span>
        </a>

        <a href="{{ route('baak.nilai.index') }}" class="{{ request()->routeIs('baak.nilai.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 17l3-3 2 2 5-6M5 5h14a1 1 0 011 1v12a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
            </svg>
            <span>Nilai</span>
        </a>

        <a href="{{ route('baak.khs.index') }}" class="{{ request()->routeIs('baak.khs.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-3 2-3-2-4 2V6a2 2 0 012-2z"/>
            </svg>
            <span>KHS</span>
        </a>

        <a href="{{ route('baak.transkrip.index') }}" class="{{ request()->routeIs('baak.transkrip.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-3 2-3-2-4 2V6a2 2 0 012-2z"/>
            </svg>
            <span>Transkrip</span>
        </a>

        <a href="{{ route('baak.laporan.index') }}" class="{{ request()->routeIs('baak.laporan.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 19h16M7 16V9m5 7V5m5 11v-4"/>
            </svg>
            <span>Laporan</span>
        </a>

        <p class="{{ $menuTitle }}">Bantuan</p>

        <a href="{{ route('help-center.index') }}" class="{{ request()->routeIs('help-center.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6M7 5h10a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 3V7a2 2 0 012-2z"/>
            </svg>
            <span>Panduan Penggunaan</span>
        </a>

        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 opacity-90" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0"/>
            </svg>
            <span>Profil Saya</span>
        </a>

    </nav>

    {{-- User Box --}}
    <div class="p-4 border-t border-white/10">
        <div class="rounded-2xl bg-slate-950/60 border border-white/10 p-4 flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold">
                {{ strtoupper(substr(auth()->user()->name ?? 'B', 0, 1)) }}
            </div>

            <div>
                <p class="font-semibold text-sm">
                    {{ auth()->user()->name ?? 'BAAK User' }}
                </p>
                <p class="text-xs text-emerald-200">
                    Bagian Akademik
                </p>
            </div>
        </div>
    </div>

</aside>

<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,.10);
    border-radius: 999px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(16,185,129,.28);
}

.custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,.10) transparent;
}
</style>
