<x-app-layout>
    @php
        $initial = strtoupper(substr($profile['name'] ?? 'P', 0, 1));
    @endphp

    <div class="px-6 py-8">
        <div class="mx-auto max-w-5xl space-y-6">
            <section class="rounded-3xl bg-gradient-to-r from-slate-950 via-emerald-900 to-amber-500 p-6 text-white shadow-xl">
                <p class="text-sm text-emerald-100">{{ $title }}</p>
                <h1 class="mt-2 text-3xl font-extrabold">{{ $profile['name'] }}</h1>
                <p class="mt-2 text-sm text-emerald-100">{{ $profile['description'] }}</p>
            </section>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex flex-col items-center text-center">
                        <div class="flex h-32 w-32 items-center justify-center overflow-hidden rounded-3xl bg-slate-100 text-3xl font-extrabold text-slate-500 dark:bg-slate-800 dark:text-slate-100">
                            @if(! empty($profile['photo']))
                                <img src="{{ asset('storage/' . $profile['photo']) }}" alt="{{ $profile['name'] }}" class="h-full w-full object-cover">
                            @else
                                {{ $initial }}
                            @endif
                        </div>

                        <h2 class="mt-4 text-xl font-bold text-slate-800 dark:text-white">{{ $profile['name'] }}</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $profile['subtitle'] }}</p>
                    </div>

                    <div class="mt-6 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-500 dark:text-slate-400">Email</span>
                            <span class="text-right font-medium text-slate-700 dark:text-slate-200">{{ $profile['email'] ?: '-' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-slate-500 dark:text-slate-400">Telepon</span>
                            <span class="text-right font-medium text-slate-700 dark:text-slate-200">{{ $profile['phone'] ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 lg:col-span-2">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">Informasi Ringkas</h3>

                    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                        @foreach($profile['meta'] as $label => $value)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/60">
                                <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ $label }}</p>
                                <p class="mt-2 font-semibold text-slate-800 dark:text-white">{{ $value ?: '-' }}</p>
                            </div>
                        @endforeach
                    </div>

                    @if(collect($profile['links'])->filter()->isNotEmpty())
                        <div class="mt-6">
                            <h4 class="text-sm font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400">Tautan Tambahan</h4>
                            <div class="mt-3 flex flex-wrap gap-3">
                                @foreach($profile['links'] as $label => $url)
                                    @if($url)
                                        <a href="{{ $url }}" target="_blank" class="rounded-xl bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-200">
                                            {{ $label }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
