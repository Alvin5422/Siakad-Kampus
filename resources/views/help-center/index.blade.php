@php
    $layout = match ($helpCenter['role']) {
        'mahasiswa' => 'layouts.mahasiswa',
        'dosen' => 'layouts.dosen',
        'baak' => 'layouts.baak',
        'superadmin' => 'layouts.superadmin',
        'operator_informasi' => 'layouts.operator-informasi',
        default => 'layouts.app',
    };

    $dashboardRoute = match ($helpCenter['role']) {
        'mahasiswa' => route('mahasiswa.dashboard'),
        'dosen' => route('dosen.dashboard'),
        'baak' => route('baak.dashboard'),
        'superadmin' => route('superadmin.dashboard'),
        'operator_informasi' => route('operator-informasi.dashboard'),
        default => url('/dashboard'),
    };
@endphp

@extends($layout)

@section('title', 'Pusat Bantuan Role')

@section('content')
    <div class="space-y-6">
        <section class="overflow-hidden rounded-[2rem] border border-emerald-200/70 bg-white shadow-sm dark:border-emerald-500/20 dark:bg-slate-900">
            <div class="grid gap-0 xl:grid-cols-[1.35fr,0.95fr]">
                <div class="bg-gradient-to-br from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white md:p-8">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-50">
                            Pusat Bantuan Role
                        </span>
                        <span class="rounded-full bg-white/80 px-3 py-1 text-[11px] font-semibold text-emerald-800">
                            {{ $helpCenter['role_label'] }}
                        </span>
                    </div>

                    <h1 class="mt-4 text-2xl font-extrabold md:text-3xl">
                        Panduan {{ $helpCenter['role_label'] }}
                    </h1>
                    <p class="mt-3 max-w-3xl text-sm leading-6 text-emerald-50/90">
                        Halaman ini merangkum cara menggunakan portal sesuai role Anda, langkah kerja yang aman, kontak yang harus dihubungi saat ada masalah, dan manual menu yang bisa dipakai sebagai buku panduan internal kampus.
                    </p>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-100/80">
                                Fokus Role Anda
                            </p>
                            <p class="mt-2 text-sm leading-6 text-white/90">
                                {{ $helpCenter['role_summary']['summary'] }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-100/80">
                                Jalur Eskalasi
                            </p>
                            <p class="mt-2 text-sm leading-6 text-white/90">
                                {{ $helpCenter['role_summary']['escalation'] }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ $dashboardRoute }}" class="inline-flex items-center rounded-xl bg-white px-4 py-2 text-sm font-semibold text-emerald-800 transition hover:bg-emerald-50">
                            Kembali ke Dashboard
                        </a>
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center rounded-xl border border-white/30 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/10">
                            Perbarui Profil Saya
                        </a>
                    </div>
                </div>

                <div class="bg-slate-50/80 p-6 dark:bg-slate-950/40 md:p-8">
                    <div class="rounded-3xl border border-amber-200 bg-amber-50 p-5 shadow-sm dark:border-amber-500/20 dark:bg-amber-500/10">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-amber-700 dark:text-amber-200">
                                    Bantuan Akses
                                </p>
                                <h2 class="mt-2 text-lg font-bold text-amber-950 dark:text-amber-100">
                                    {{ $helpCenter['login_help']['title'] ?? 'Masalah Login?' }}
                                </h2>
                            </div>
                            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-white text-amber-600 shadow-sm dark:bg-amber-950/60 dark:text-amber-100">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M9.09 9a3 3 0 1 1 5.82 1c0 2-3 3-3 3"></path>
                                    <path d="M12 17h.01"></path>
                                </svg>
                            </div>
                        </div>

                        <ol class="mt-4 space-y-3 text-sm text-amber-900 dark:text-amber-100/90">
                            @foreach($helpCenter['login_help']['steps'] as $index => $step)
                                <li class="flex gap-3">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-xs font-bold text-amber-700 shadow-sm dark:bg-amber-950/70 dark:text-amber-100">
                                        {{ $index + 1 }}
                                    </span>
                                    <span class="pt-1">{{ $step }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <div class="mt-5 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-500 dark:text-slate-400">
                            Tanggung Jawab Utama
                        </p>
                        <ul class="mt-4 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                            @foreach($helpCenter['role_summary']['responsibilities'] as $responsibility)
                                <li class="flex gap-3">
                                    <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                                    <span>{{ $responsibility }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.15fr,0.85fr]">
            <div class="space-y-5">
                @foreach($helpCenter['guide_sections'] as $section)
                    <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-200">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 11l3 3L22 4"></path>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                                    {{ $section['title'] }}
                                </h2>
                                <ol class="mt-4 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                                    @foreach($section['steps'] as $index => $step)
                                        <li class="flex gap-3">
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-700 dark:bg-slate-800 dark:text-slate-100">
                                                {{ $index + 1 }}
                                            </span>
                                            <span class="pt-1">{{ $step }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="space-y-5">
                <article class="rounded-3xl border border-emerald-200 bg-white p-6 shadow-sm dark:border-emerald-500/20 dark:bg-slate-900">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-600 dark:text-emerald-300">
                                Asisten AI SIAKAD
                            </p>
                            <h2 class="mt-2 text-lg font-bold text-slate-900 dark:text-white">Saran Cepat Untuk Role Ini</h2>
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                                Gunakan saran ini sebagai pengingat operasional singkat sebelum melakukan aksi penting.
                            </p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-200">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3l1.9 3.9L18 8.8l-3 2.9.7 4.2L12 13.8 8.3 15.9 9 11.7 6 8.8l4.1-.9L12 3z"/>
                            </svg>
                        </div>
                    </div>

                    <ul class="mt-4 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                        @foreach($helpCenter['ai_suggestions'] as $tip)
                            <li class="flex gap-3 rounded-2xl border border-slate-100 bg-slate-50 px-4 py-3 dark:border-slate-800 dark:bg-slate-950/60">
                                <span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span>
                                <span>{{ $tip }}</span>
                            </li>
                        @endforeach
                    </ul>
                </article>

                <article class="rounded-3xl border border-sky-200 bg-white p-6 shadow-sm dark:border-sky-500/20 dark:bg-slate-900">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-sky-600 dark:text-sky-300">
                                Kontak Bantuan
                            </p>
                            <h2 class="mt-2 text-lg font-bold text-slate-900 dark:text-white">Kontak Admin dan Penanggung Jawab</h2>
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                                Daftar ini mengikuti profil publik yang sudah diisi di sistem, jadi nama dan jabatan akan tetap sinkron dengan data kampus yang aktif.
                            </p>
                        </div>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse($helpCenter['contacts'] as $contact)
                            <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-slate-400">
                                            {{ $contact['label'] }}
                                        </p>
                                        <p class="mt-1 text-sm font-bold text-slate-900 dark:text-white">
                                            {{ $contact['name'] }}
                                        </p>
                                        @if(filled($contact['title'] ?? null))
                                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                                {{ $contact['title'] }}
                                            </p>
                                        @endif
                                    </div>

                                    @if(filled($contact['url'] ?? null))
                                        <a href="{{ $contact['url'] }}" class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                            Lihat Profil
                                        </a>
                                    @endif
                                </div>

                                <div class="mt-3 space-y-1 text-xs text-slate-600 dark:text-slate-300">
                                    @if(filled($contact['email'] ?? null))
                                        <p>Email: {{ $contact['email'] }}</p>
                                    @endif
                                    @if(filled($contact['phone'] ?? null))
                                        <p>Kontak: {{ $contact['phone'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 p-4 text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                                Belum ada kontak publik yang tersedia untuk role ini. Lengkapi profil publik terlebih dahulu.
                            </div>
                        @endforelse
                    </div>
                </article>
            </div>
        </section>

        <section class="space-y-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-600 dark:text-emerald-300">
                            Buku Manual Internal
                        </p>
                        <h2 class="mt-2 text-xl font-bold text-slate-900 dark:text-white">Manual Per Menu dan Per Tombol</h2>
                        <p class="mt-2 max-w-3xl text-sm text-slate-600 dark:text-slate-400">
                            Bagian ini dibuat untuk membantu operator kampus memahami fungsi tiap menu, isi halaman, urutan kerja yang aman, dan apa yang wajib dicek setelah menekan tombol tertentu.
                        </p>
                    </div>
                </div>
            </div>

            @foreach($helpCenter['menu_manuals'] as $manual)
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-600 dark:text-emerald-300">
                                Menu
                            </p>
                            <h3 class="mt-2 text-xl font-bold text-slate-900 dark:text-white">
                                {{ $manual['menu'] }}
                            </h3>
                            <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                                {{ $manual['purpose'] }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-6 xl:grid-cols-[0.92fr,1.08fr]">
                        <div class="space-y-5">
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950/60">
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Apa yang ada di menu ini</h4>
                                <ul class="mt-3 space-y-2 text-sm text-slate-700 dark:text-slate-300">
                                    @foreach($manual['contains'] as $item)
                                        <li class="flex gap-2">
                                            <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-800 dark:bg-slate-950/60">
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Urutan kerja yang disarankan</h4>
                                <ol class="mt-3 space-y-3 text-sm text-slate-700 dark:text-slate-300">
                                    @foreach($manual['flow'] as $index => $step)
                                        <li class="flex gap-3">
                                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white text-xs font-bold text-slate-700 shadow-sm dark:bg-slate-800 dark:text-slate-100">
                                                {{ $index + 1 }}
                                            </span>
                                            <span class="pt-1">{{ $step }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-slate-900 dark:text-white">Fungsi tombol di menu ini</h4>
                            <div class="mt-3 space-y-4">
                                @foreach($manual['buttons'] as $button)
                                    <div class="rounded-2xl border border-slate-200 p-5 dark:border-slate-800">
                                        <p class="text-sm font-bold text-slate-900 dark:text-white">
                                            {{ $button['name'] }}
                                        </p>
                                        <div class="mt-3 grid gap-3 text-sm text-slate-700 dark:text-slate-300">
                                            <div class="rounded-2xl bg-slate-50 px-4 py-3 dark:bg-slate-950/60">
                                                <p><span class="font-semibold">Fungsi:</span> {{ $button['function'] }}</p>
                                            </div>
                                            <div class="rounded-2xl bg-slate-50 px-4 py-3 dark:bg-slate-950/60">
                                                <p><span class="font-semibold">Cara pakai:</span> {{ $button['how_to_use'] }}</p>
                                            </div>
                                            <div class="rounded-2xl bg-slate-50 px-4 py-3 dark:bg-slate-950/60">
                                                <p><span class="font-semibold">Yang harus dicek:</span> {{ $button['what_to_check'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    </div>
@endsection
