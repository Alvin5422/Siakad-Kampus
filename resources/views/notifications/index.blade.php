<x-app-layout>
    <div class="px-6 py-8">
        <div class="mx-auto max-w-6xl space-y-6">
            <section class="rounded-3xl bg-gradient-to-r from-slate-950 via-emerald-900 to-blue-700 p-6 text-white shadow-xl">
                <p class="text-sm text-emerald-100">Pusat Notifikasi</p>
                <h1 class="mt-2 text-3xl font-extrabold">Notifikasi Sistem</h1>
                <p class="mt-2 text-sm text-emerald-100">
                    Pantau approval KRS, perubahan status akademik, dan informasi penting lain dari sistem kampus.
                </p>
            </section>

            @if(session('success'))
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">Riwayat Notifikasi</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            Notifikasi terbaru yang relevan dengan peran dan akun Anda.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('notifications.read-all') }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                            Tandai Semua Dibaca
                        </button>
                    </form>
                </div>

                <div class="space-y-4">
                    @forelse($notifications as $notification)
                        <div class="rounded-2xl border p-4 {{ $notification->read_at ? 'border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-800/50' : 'border-blue-200 bg-blue-50 dark:border-blue-900/60 dark:bg-blue-950/20' }}">
                            <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                                <div>
                                    <p class="font-semibold text-slate-800 dark:text-white">{{ $notification->title }}</p>
                                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">{{ $notification->message }}</p>
                                    <p class="mt-2 text-xs text-slate-400">
                                        {{ $notification->created_at->format('d M Y H:i') }}
                                        @if($notification->read_at)
                                            &middot; Dibaca {{ $notification->read_at->format('d M Y H:i') }}
                                        @endif
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    @if($notification->action_url)
                                        <a href="{{ $notification->action_url }}" class="rounded-xl bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-200">
                                            Buka
                                        </a>
                                    @endif

                                    @if(! $notification->read_at)
                                        <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200">
                                                Tandai Dibaca
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                            Belum ada notifikasi untuk akun ini.
                        </div>
                    @endforelse
                </div>

                <div class="mt-5">
                    {{ $notifications->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
