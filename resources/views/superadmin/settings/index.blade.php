@extends('layouts.superadmin')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="space-y-6">
    <section class="rounded-2xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-blue-700 p-6 text-white shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-emerald-100">Superadmin</p>
                <h1 class="mt-2 text-3xl font-bold">Pengaturan Sistem</h1>
                <p class="mt-2 text-emerald-100">
                    Atur identitas kampus, kebijakan akademik dasar, dan parameter operasional panel.
                </p>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            Ada pengaturan yang belum valid. Silakan periksa kembali form di bawah.
        </div>
    @endif

    <section class="grid gap-6 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Parameter</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $settings->flatten()->count() }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Kelompok Pengaturan</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $settings->count() }}</h2>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm dark:border-blue-900/60 dark:bg-blue-950/30">
            <p class="text-sm font-semibold text-blue-800 dark:text-blue-200">Saran Penggunaan</p>
            <p class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                Simpan perubahan periode KRS, role approval, dan input nilai hanya setelah kalender akademik kampus dipastikan final.
            </p>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Kesiapan Reset Password</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Panel ini menunjukkan apakah reset password via email dan fallback admin sudah benar-benar siap dipakai user.
                </p>
            </div>
            <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700 dark:border-blue-900/60 dark:bg-blue-950/30 dark:text-blue-200">
                Lengkapi konfigurasi `.env`, lalu jalankan `php artisan config:clear` atau `php artisan config:cache` di server.
            </div>
        </div>

        <div class="mt-6 grid gap-5 lg:grid-cols-2">
            @foreach($channelReadiness as $channel => $readiness)
                @php
                    $tone = $readiness['tone'] ?? 'slate';
                    $cardClasses = [
                        'emerald' => 'border-emerald-200 bg-emerald-50 dark:border-emerald-900/50 dark:bg-emerald-950/20',
                        'amber' => 'border-amber-200 bg-amber-50 dark:border-amber-900/50 dark:bg-amber-950/20',
                        'red' => 'border-red-200 bg-red-50 dark:border-red-900/50 dark:bg-red-950/20',
                        'blue' => 'border-blue-200 bg-blue-50 dark:border-blue-900/50 dark:bg-blue-950/20',
                    ][$tone] ?? 'border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-800/50';

                    $badgeClasses = [
                        'emerald' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200',
                        'amber' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-200',
                        'red' => 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-200',
                        'blue' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200',
                    ][$tone] ?? 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200';
                @endphp

                <article class="rounded-2xl border p-5 shadow-sm {{ $cardClasses }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                {{ $channel === 'mail' ? 'OTP Email' : 'Fallback Admin' }}
                            </p>
                            <h3 class="mt-2 text-xl font-bold text-slate-900 dark:text-white">{{ $readiness['label'] }}</h3>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badgeClasses }}">
                            {{ $readiness['status'] === 'ready' ? 'Ready' : ($readiness['status'] === 'simulated' ? 'Simulasi' : 'Perlu Aksi') }}
                        </span>
                    </div>

                    <p class="mt-3 text-sm text-slate-700 dark:text-slate-300">
                        {{ $readiness['summary'] }}
                    </p>

                    @if(! empty($readiness['details']))
                        <ul class="mt-4 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                            @foreach($readiness['details'] as $detail)
                                <li class="flex gap-2">
                                    <span class="mt-1 h-2 w-2 rounded-full bg-slate-400 dark:bg-slate-500"></span>
                                    <span>{{ $detail }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('superadmin.settings.update') }}" class="space-y-8">
            @csrf
            @method('PATCH')

            @foreach($settings as $group => $groupSettings)
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                        {{ ucfirst(str_replace('_', ' ', $group)) }}
                    </h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Perbarui pengaturan pada kelompok ini sesuai kebutuhan operasional kampus.
                    </p>

                    <div class="mt-4 grid gap-5 md:grid-cols-2">
                        @foreach($groupSettings as $setting)
                            <div class="{{ $setting->type === 'text' ? 'md:col-span-2' : '' }}">
                                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $setting->label }}
                                </label>

                                @if($setting->type === 'text')
                                    <textarea
                                        name="settings[{{ $setting->key }}]"
                                        rows="4"
                                        class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                    >{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                                @elseif($setting->type === 'boolean')
                                    <div class="mt-3 flex items-center gap-3">
                                        <input
                                            type="hidden"
                                            name="settings[{{ $setting->key }}]"
                                            value="0"
                                        >
                                        <input
                                            type="checkbox"
                                            name="settings[{{ $setting->key }}]"
                                            value="1"
                                            class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                            @checked((string) old('settings.' . $setting->key, $setting->value) === '1')
                                        >
                                        <span class="text-sm text-slate-600 dark:text-slate-300">Aktif</span>
                                    </div>
                                @else
                                    <input
                                        type="{{ in_array($setting->type, ['integer', 'date'], true) ? ($setting->type === 'integer' ? 'number' : 'date') : 'text' }}"
                                        name="settings[{{ $setting->key }}]"
                                        value="{{ old('settings.' . $setting->key, $setting->value) }}"
                                        class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                    >
                                @endif

                                @if($setting->description)
                                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                        {{ $setting->description }}
                                    </p>
                                @endif

                                @error('settings.' . $setting->key)
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white transition hover:bg-emerald-700">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </section>
</div>
@endsection
