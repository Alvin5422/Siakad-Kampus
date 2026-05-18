@if(! empty($contactCards))
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Kontak Akademik</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                    Hubungi peran yang tepat saat butuh bantuan akademik, administrasi, atau akses sistem.
                </p>
            </div>

            <div class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                {{ count($contactCards) }} Kontak
            </div>
        </div>

        <div class="mt-5 space-y-4">
            @foreach($contactCards as $card)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/60">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-2xl bg-slate-200 text-sm font-bold text-slate-600 dark:bg-slate-700 dark:text-slate-100">
                            @if(! empty($card['photo']))
                                <img src="{{ asset('storage/' . $card['photo']) }}" alt="{{ $card['name'] }}" class="h-full w-full object-cover">
                            @else
                                {{ strtoupper(substr($card['name'] ?? $card['label'], 0, 1)) }}
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <p class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ $card['label'] }}</p>
                                    @if(! empty($card['url']))
                                        <a href="{{ $card['url'] }}" class="mt-1 inline-block font-semibold text-emerald-700 transition hover:text-emerald-800 dark:text-emerald-300 dark:hover:text-emerald-200">
                                            {{ $card['name'] }}
                                        </a>
                                    @else
                                        <p class="mt-1 font-semibold text-slate-800 dark:text-white">{{ $card['name'] }}</p>
                                    @endif
                                    @if(! empty($card['title']))
                                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $card['title'] }}</p>
                                    @endif
                                </div>

                                @if(! empty($card['badge']))
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {{ $card['badge'] }}
                                    </span>
                                @endif
                            </div>

                            <div class="mt-3 grid grid-cols-1 gap-2 text-sm text-slate-600 dark:text-slate-300 md:grid-cols-2">
                                <p><span class="font-semibold">Email:</span> {{ $card['email'] ?: '-' }}</p>
                                <p><span class="font-semibold">Telepon:</span> {{ $card['phone'] ?: '-' }}</p>
                            </div>

                            @if(! empty($card['note']))
                                <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">{{ $card['note'] }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
