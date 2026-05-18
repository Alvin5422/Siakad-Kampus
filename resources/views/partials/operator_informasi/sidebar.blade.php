@php
    $activeClass = 'flex items-center gap-3 rounded-2xl bg-white/10 px-4 py-3 text-white';
    $normalClass = 'flex items-center gap-3 rounded-2xl px-4 py-3 text-slate-300 transition hover:bg-white/10 hover:text-white';
@endphp

<aside class="sticky top-0 flex h-screen w-72 flex-col border-r border-sky-900/40 bg-gradient-to-b from-slate-950 via-sky-950 to-slate-900 text-white">
    <div class="border-b border-sky-900/40 p-6">
        <div class="rounded-2xl bg-white p-4 text-center shadow">
            <img src="{{ asset('assets/logo/logo-kampus.png') }}" alt="Logo Kampus" class="mx-auto h-20 w-20 object-contain">
        </div>
        <div class="mt-4 text-center">
            <h2 class="text-lg font-bold tracking-wide">OPERATOR INFORMASI</h2>
            <p class="mt-1 text-xs text-sky-300">Kelola informasi halaman utama kampus</p>
        </div>
    </div>

    <nav class="flex-1 space-y-2 overflow-y-auto p-4 text-sm custom-scrollbar">
        <a href="{{ route('operator-informasi.dashboard') }}" class="{{ request()->routeIs('operator-informasi.dashboard') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-9 9 9M5 10v10h14V10"/>
            </svg>
            <span>Dashboard</span>
        </a>
        <p class="px-4 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-[0.2em] text-sky-300/70">Konten Publik</p>
        <a href="{{ route('operator-informasi.homepage.edit') }}" class="{{ request()->routeIs('operator-informasi.homepage.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 21V5a1 1 0 011-1h14a1 1 0 011 1v16M8 21v-5h8v5"/>
            </svg>
            <span>Kelola Beranda Kampus</span>
        </a>
        <a href="{{ route('operator-informasi.banners.index') }}" class="{{ request()->routeIs('operator-informasi.banners.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16v14H4zM4 15l4-4 3 3 5-6 4 5"/>
            </svg>
            <span>Banner Kampus</span>
        </a>
        <a href="{{ route('operator-informasi.articles.index') }}" class="{{ request()->routeIs('operator-informasi.articles.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a2 2 0 012-2h12v18H6a2 2 0 01-2-2V5zm4 2h6m-6 4h8m-8 4h5"/>
            </svg>
            <span>Berita & Artikel</span>
        </a>
        <a href="{{ route('operator-informasi.article-categories.index') }}" class="{{ request()->routeIs('operator-informasi.article-categories.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h10M7 12h7M7 17h4M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
            </svg>
            <span>Kategori Artikel</span>
        </a>
        <a href="{{ route('operator-informasi.announcements.index') }}" class="{{ request()->routeIs('operator-informasi.announcements.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 20l9-5-9-5-9 5 9 5zm0-9v9"/>
            </svg>
            <span>Pengumuman</span>
        </a>
        <a href="{{ route('operator-informasi.galleries.index') }}" class="{{ request()->routeIs('operator-informasi.galleries.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5h16v14H4zM8 11h.01M4 15l4-4 3 3 5-6 4 5"/>
            </svg>
            <span>Galeri Kampus</span>
        </a>
        <p class="px-4 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-[0.2em] text-sky-300/70">Bantuan</p>
        <a href="{{ route('help-center.index') }}" class="{{ request()->routeIs('help-center.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6M7 5h10a2 2 0 012 2v10a2 2 0 01-2 2H9l-4 3V7a2 2 0 012-2z"/>
            </svg>
            <span>Panduan Penggunaan</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? $activeClass : $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0"/>
            </svg>
            <span>Profil Saya</span>
        </a>
        <a href="{{ route('kampus.home') }}" target="_blank" class="{{ $normalClass }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 3h7v7m0-7L10 14M5 5h5M5 10V5m0 14h14a2 2 0 002-2V9"/>
            </svg>
            <span>Lihat Website Publik</span>
        </a>
    </nav>

    <div class="border-t border-sky-900/40 bg-black/20 p-4">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
            <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
            <p class="text-xs text-sky-300">Operator Informasi</p>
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
    background: rgba(14,165,233,.30);
}

.custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,.10) transparent;
}
</style>
