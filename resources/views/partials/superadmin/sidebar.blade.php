@php
    $activeClass = 'menu-link bg-white/10 text-white border border-white/10 shadow-sm';
    $normalClass = 'menu-link text-slate-300 hover:bg-white/10 hover:text-white';
@endphp

<aside class="w-72 h-screen sticky top-0 text-white flex flex-col border-r border-emerald-800/40 bg-gradient-to-b from-emerald-950 via-emerald-900 to-slate-950">

    {{-- Logo Area --}}
    <div class="p-6 border-b border-emerald-900/40">
        <div class="bg-white rounded-2xl p-4 flex items-center justify-center shadow">
            <img 
                src="{{ asset('assets/logo/logo-kampus.png') }}" 
                alt="Logo Kampus"
                class="w-24 h-24 object-contain"
            >
        </div>

        <div class="mt-4 text-center">
            <h2 class="text-white font-bold text-lg tracking-wide">
                SIAKAD STIKS
            </h2>

            <p class="text-emerald-300 text-xs mt-1">
                STIKS Tamalanrea Makassar
            </p>
        </div>
    </div>

    {{-- Menu --}}
    <nav class="sidebar-scroll flex-1 overflow-y-auto p-4 space-y-2 text-sm">

        {{-- Dashboard --}}
        <a href="{{ route('superadmin.dashboard') }}"
             class="{{ request()->routeIs('superadmin.dashboard') ? $activeClass : $normalClass }}">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1V10.5z"/>
            </svg>

            <span>Dashboard</span>
        </a>

        <a href="{{ route('superadmin.executive-report.index') }}"
             class="{{ request()->routeIs('superadmin.executive-report.*') ? $activeClass : $normalClass }}">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M4 19h16M7 16V9m5 7V5m5 11v-4"/>
            </svg>

            <span>Laporan Eksekutif</span>
        </a>

        {{-- Master Data --}}
        <div class="pt-4">
            <p class="px-4 mb-2 text-xs uppercase tracking-wider text-emerald-300">
                Master Data
            </p>

            <a href="{{ route('superadmin.users.index') }}"
                class="{{ request()->routeIs('superadmin.users.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M17 20h5v-1a4 4 0 00-4-4h-1M9 20H4v-1a4 4 0 014-4h1m4-5a4 4 0 110-8 4 4 0 010 8z"/>
                </svg>
                <span>Manajemen User</span>
            </a>

            <a href="{{ route('superadmin.roles.index') }}"
                class="{{ request()->routeIs('superadmin.roles.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M15 7a3 3 0 11-6 0 3 3 0 016 0Zm6 13v-1a4 4 0 00-4-4h-1m-8 5v-1a4 4 0 014-4h1m-6-5a3 3 0 110-6 3 3 0 010 6Zm12 0a3 3 0 110-6 3 3 0 010 6Z"/>
                </svg>
                <span>Role & Permission</span>
            </a>

            <a href="{{ route('superadmin.program-studi.index') }}"
                class="{{ request()->routeIs('superadmin.program-studi.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M4 21V5a1 1 0 011-1h14a1 1 0 011 1v16M8 21v-5h8v5M8 8h.01M12 8h.01M16 8h.01M8 12h.01M12 12h.01M16 12h.01"/>
                </svg>
                <span>Program Studi</span>
            </a>

            <a href="{{ route('superadmin.mahasiswa.index') }}"
                class="{{ request()->routeIs('superadmin.mahasiswa.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m-6-4.5V12m12 4.5V12"/>
                </svg>
                <span>Mahasiswa</span>
            </a>

            <a href="{{ route('superadmin.dosen.index') }}"
                class="{{ request()->routeIs('superadmin.dosen.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0M16 11l2 2 4-4"/>
                </svg>
                <span>Dosen</span>
            </a>
        </div>

        {{-- Akademik --}}
        <div class="pt-4">
            <p class="px-4 mb-2 text-xs uppercase tracking-wider text-emerald-300">
                Akademik
            </p>

            <a href="{{ route('superadmin.tahun-akademik.index') }}"
                 class="{{ request()->routeIs('superadmin.tahun-akademik.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>
                <span>Tahun Akademik</span>
            </a>

            <a href="{{ route('superadmin.mata-kuliah.index') }}"
                class="{{ request()->routeIs('superadmin.mata-kuliah.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M4 5a2 2 0 012-2h12v18H6a2 2 0 01-2-2V5zm4 2h6m-6 4h6"/>
                </svg>

                <span>Mata Kuliah</span>
            </a>

            <a href="{{ route('superadmin.kelas-kuliah.index') }}"
                 class="{{ request()->routeIs('superadmin.kelas-kuliah.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1zM8 15h3m2 0h3"/>
                </svg>
                <span>Jadwal Kuliah</span>
            </a>

            {{-- KRS --}}
            <a href="{{ route('superadmin.krs.index') }}"
                class="{{ request()->routeIs('superadmin.krs.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M7 4h10a2 2 0 012 2v14l-4-2-3 2-3-2-4 2V6a2 2 0 012-2zM9 12h6m-6 4h6"/>
                </svg>

                <span>KRS</span>
            </a>

            <a href="{{ route('superadmin.khs.index') }}"
                class="{{ request()->routeIs('superadmin.khs.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-3 2-3-2-4 2V6a2 2 0 012-2z"/>
                </svg>
                <span>KHS</span>
            </a>

            {{-- Nilai --}}
            <a href="{{ route('superadmin.nilai.index') }}"
                 class="{{ request()->routeIs('superadmin.nilai.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 17l3-3 2 2 5-6M5 5h14a1 1 0 011 1v12a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>

                <span>Nilai</span>
            </a>
        </div>

        <a href="{{ route('superadmin.transkrip.index') }}"
            class="{{ request()->routeIs('superadmin.transkrip.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14l-4-2-3 2-3-2-4 2V6a2 2 0 012-2z"/>
            </svg>
            <span>Transkrip</span>
        </a>

        <a href="{{ route('superadmin.yudisium.index') }}"
            class="{{ request()->routeIs('superadmin.yudisium.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M7 12l3 3 7-7M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
            </svg>
            <span>Yudisium & Wisuda</span>
        </a>

        {{-- Sistem --}}
        <div class="pt-4">
            <p class="px-4 mb-2 text-xs uppercase tracking-wider text-emerald-300">
                Sistem
            </p>

            <a href="{{ route('superadmin.activity-log.index') }}"
                class="{{ request()->routeIs('superadmin.activity-log.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M9 17v-6h13M9 11l4-4m-4 4l4 4M5 5h4v14H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                </svg>
                <span>Activity Log</span>
            </a>

            <a href="{{ route('superadmin.settings.index') }}"
                class="{{ request()->routeIs('superadmin.settings.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M11.983 5.25c.448-1.319 2.586-1.319 3.034 0l.214.63a1.5 1.5 0 001.417 1.024h.663c1.388 0 1.998 1.777.873 2.64l-.537.411a1.5 1.5 0 00-.547 1.674l.205.641c.422 1.323-1.309 2.418-2.43 1.57l-.554-.419a1.5 1.5 0 00-1.809 0l-.554.419c-1.121.848-2.852-.247-2.43-1.57l.205-.641a1.5 1.5 0 00-.547-1.674l-.537-.41c-1.125-.864-.515-2.64.873-2.64h.663A1.5 1.5 0 0011.77 5.88l.214-.63ZM15 12a3 3 0 11-6 0 3 3 0 016 0Z"/>
                </svg>
                <span>Pengaturan</span>
            </a>

            <a href="{{ route('superadmin.api-docs.index') }}"
                class="{{ request()->routeIs('superadmin.api-docs.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M7 8h10M7 12h10M7 16h6M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                </svg>
                <span>API Docs</span>
            </a>

            <a href="{{ route('help-center.index') }}"
                class="{{ request()->routeIs('help-center.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M8 10h.01M12 10h.01M16 10h.01M9 16h6M7 5h10a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 3V7a2 2 0 012-2z"/>
                </svg>
                <span>Panduan Penggunaan</span>
            </a>

            <a href="{{ route('profile.edit') }}"
                class="{{ request()->routeIs('profile.*') ? $activeClass : $normalClass }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="menu-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0"/>
                </svg>
                <span>Profil Saya</span>
            </a>
        </div>

    </nav>

    {{-- User Info --}}
    <div class="p-4 border-t border-emerald-900/40 bg-slate-950/40 backdrop-blur">
        <div class="flex items-center gap-3 rounded-2xl bg-white/5 p-3">
            <div class="w-10 h-10 rounded-full bg-emerald-600 flex items-center justify-center text-sm font-bold">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div>
                <p class="text-sm font-semibold">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs text-emerald-300">
                    Superadmin
                </p>
            </div>
        </div>
    </div>

</aside>

<style>
.menu-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border-radius: 0.75rem;
    color: rgb(203 213 225);
    transition: all 0.2s ease;
}

.menu-link:hover {
    background: linear-gradient(90deg, rgba(16,185,129,.18), rgba(245,158,11,.10));
    color: rgb(253 230 138);
    transform: translateX(2px);
}

.menu-icon {
    width: 1.25rem;
    height: 1.25rem;
    flex-shrink: 0;
}

/* Scrollbar elegant */
.sidebar-scroll::-webkit-scrollbar {
    width: 4px;
}

.sidebar-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-scroll::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,.10);
    border-radius: 999px;
}

.sidebar-scroll::-webkit-scrollbar-thumb:hover {
    background: rgba(16,185,129,.28);
}

/* Firefox */
.sidebar-scroll {
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,.10) transparent;
}
</style>
