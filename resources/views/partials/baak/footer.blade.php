<footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 px-6 py-4">
    <div class="flex flex-col lg:flex-row items-center justify-between gap-4">

        {{-- Kiri --}}
        <div>
            <p class="text-sm font-bold text-slate-800 dark:text-white">
                SIAKAD STIKS Tamalanrea Makassar
            </p>

            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                Sistem Informasi Akademik Terpadu Kampus Digital
            </p>
        </div>

        {{-- Tengah --}}
        <div class="text-center">
            <p class="text-xs text-slate-500 dark:text-slate-400">
                © {{ date('Y') }} STIKS Tamalanrea Makassar. Semua hak dilindungi.
            </p>

            <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-1">
                Built with Laravel • TailwindCSS • Sedikit kesabaran
            </p>
        </div>

        {{-- Kanan --}}
        <div class="text-right">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 text-xs font-semibold border border-emerald-100 dark:border-emerald-500/20">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                System Online
            </span>

            <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-2">
                Version 1.0.0
            </p>
        </div>

    </div>
</footer>