@php
    $notificationUser = auth()->user();
    $unreadNotifications = $notificationUser?->systemNotifications()->whereNull('read_at')->take(5)->get() ?? collect();
@endphp

@if($notificationUser && $unreadNotifications->isNotEmpty())
    <section class="mx-6 mt-6 rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm dark:border-blue-900/60 dark:bg-blue-950/30">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-blue-900 dark:text-blue-100">Notifikasi Terbaru</h2>
                <p class="mt-1 text-sm text-blue-700 dark:text-blue-300">
                    Ada {{ $unreadNotifications->count() }} notifikasi yang belum dibaca untuk akun Anda.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('notifications.index') }}" class="rounded-xl bg-white px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                    Buka Pusat Notifikasi
                </a>
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Tandai Semua Dibaca
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-4 space-y-3">
            @foreach($unreadNotifications as $notification)
                <div class="rounded-2xl border border-blue-200 bg-white p-4 dark:border-blue-900/60 dark:bg-slate-900">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <p class="font-semibold text-slate-800 dark:text-white">{{ $notification->title }}</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $notification->message }}</p>
                            <p class="mt-2 text-xs text-slate-400">{{ $notification->created_at->format('d M Y H:i') }}</p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            @if($notification->action_url)
                                <a href="{{ $notification->action_url }}" class="rounded-xl bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-200">
                                    Buka
                                </a>
                            @endif

                            <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200">
                                    Tandai Dibaca
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
