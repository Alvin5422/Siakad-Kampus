@php
    $helpCenter = auth()->check() ? app(\App\Support\RoleHelpCenter::class)->buildForCurrentUser() : null;
@endphp

@if($helpCenter)
    <div
        x-data="{
            aiOpen: false,
            contactOpen: false,
            posX: 16,
            posY: 220,
            dragging: false,
            dragOffsetX: 0,
            dragOffsetY: 0,
            helperWidth: 48,
            helperHeight: 168,
            popupWidth: 384,
            popupGap: 16,
            storageKey: 'siakad-role-helper-position-v1',
            initPosition() {
                const saved = window.localStorage.getItem(this.storageKey);

                if (saved) {
                    try {
                        const parsed = JSON.parse(saved);
                        this.posX = parsed.x ?? this.posX;
                        this.posY = parsed.y ?? this.posY;
                    } catch (error) {
                        this.setDefaultPosition();
                    }
                } else {
                    this.setDefaultPosition();
                }

                this.clampPosition();
            },
            setDefaultPosition() {
                this.posX = window.innerWidth >= 640 ? 16 : 10;
                this.posY = Math.max(120, Math.round((window.innerHeight - 120) / 2));
            },
            getPoint(event) {
                if (event.touches && event.touches[0]) {
                    return { x: event.touches[0].clientX, y: event.touches[0].clientY };
                }

                return { x: event.clientX, y: event.clientY };
            },
            startDrag(event) {
                const point = this.getPoint(event);
                this.dragging = true;
                this.dragOffsetX = point.x - this.posX;
                this.dragOffsetY = point.y - this.posY;
                this.aiOpen = false;
                this.contactOpen = false;
            },
            onMove(event) {
                if (!this.dragging) {
                    return;
                }

                const point = this.getPoint(event);
                this.posX = point.x - this.dragOffsetX;
                this.posY = point.y - this.dragOffsetY;
                this.clampPosition();
            },
            stopDrag() {
                if (!this.dragging) {
                    return;
                }

                this.dragging = false;
                this.snapToNearestEdge();
                this.persistPosition();
            },
            clampPosition() {
                const maxX = Math.max(8, window.innerWidth - this.helperWidth - 8);
                const maxY = Math.max(12, window.innerHeight - this.helperHeight - 12);

                this.posX = Math.min(Math.max(8, this.posX), maxX);
                this.posY = Math.min(Math.max(80, this.posY), maxY);
            },
            persistPosition() {
                window.localStorage.setItem(this.storageKey, JSON.stringify({
                    x: this.posX,
                    y: this.posY,
                }));
            },
            snapToNearestEdge() {
                const leftSnap = 8;
                const rightSnap = Math.max(8, window.innerWidth - this.helperWidth - 8);
                const helperCenter = this.posX + (this.helperWidth / 2);
                const screenCenter = window.innerWidth / 2;

                this.posX = helperCenter < screenCenter ? leftSnap : rightSnap;
                this.clampPosition();
            },
            resetPosition() {
                this.setDefaultPosition();
                this.clampPosition();
                this.persistPosition();
            },
            popupLeft() {
                const preferredRight = this.posX + this.helperWidth + this.popupGap;
                const enoughRight = preferredRight + this.popupWidth <= window.innerWidth - 12;

                if (enoughRight) {
                    return preferredRight;
                }

                return Math.max(12, this.posX - this.popupWidth - this.popupGap);
            },
            popupDirection() {
                const preferredRight = this.posX + this.helperWidth + this.popupGap;

                return preferredRight + this.popupWidth <= window.innerWidth - 12 ? 'right' : 'left';
            },
            popupTop() {
                const desiredTop = this.posY - 10;
                const maxTop = Math.max(12, window.innerHeight - 640);

                return Math.min(Math.max(12, desiredTop), maxTop);
            }
        }"
        x-init="initPosition(); window.addEventListener('resize', () => clampPosition())"
        @keydown.escape.window="aiOpen = false; contactOpen = false"
        @mousemove.window="onMove($event)"
        @mouseup.window="stopDrag()"
        @touchmove.window.passive="onMove($event)"
        @touchend.window="stopDrag()"
        class="pointer-events-none fixed z-40"
        :style="`left: ${posX}px; top: ${posY}px;`"
    >
        <div class="pointer-events-auto flex flex-col gap-3">
            <button
                type="button"
                @mousedown.prevent="startDrag($event)"
                @touchstart.prevent="startDrag($event)"
                class="flex h-9 w-12 cursor-move items-center justify-center rounded-2xl border border-slate-200 bg-white/95 text-slate-500 shadow-lg backdrop-blur transition hover:border-slate-300 hover:text-slate-700 dark:border-slate-700 dark:bg-slate-900/95 dark:text-slate-300 dark:hover:text-white"
                title="Geser posisi bantuan"
                aria-label="Geser posisi bantuan"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 6h.01M12 6h.01M16 6h.01M8 12h.01M12 12h.01M16 12h.01M8 18h.01M12 18h.01M16 18h.01"/>
                </svg>
            </button>

            <button
                type="button"
                @click="aiOpen = !aiOpen; contactOpen = false"
                class="group flex h-12 w-12 items-center justify-center rounded-2xl border border-emerald-200 bg-white text-emerald-700 shadow-lg transition hover:-translate-y-0.5 hover:border-emerald-300 hover:bg-emerald-50 dark:border-emerald-500/20 dark:bg-slate-900 dark:text-emerald-200 dark:hover:bg-slate-800"
                title="Asisten AI SIAKAD Beta"
                aria-label="Buka bantuan Asisten AI SIAKAD Beta"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3l1.9 3.9L18 8.8l-3 2.9.7 4.2L12 13.8 8.3 15.9 9 11.7 6 8.8l4.1-.9L12 3z"/>
                    <path d="M5 18.5c1.6-.5 3.3-.8 5-.8h4c1.7 0 3.4.3 5 .8"/>
                </svg>
                <span class="sr-only">Asisten AI SIAKAD Beta</span>
            </button>

            <button
                type="button"
                @click="contactOpen = !contactOpen; aiOpen = false"
                class="group flex h-12 w-12 items-center justify-center rounded-2xl border border-sky-200 bg-white text-sky-700 shadow-lg transition hover:-translate-y-0.5 hover:border-sky-300 hover:bg-sky-50 dark:border-sky-500/20 dark:bg-slate-900 dark:text-sky-200 dark:hover:bg-slate-800"
                title="Kontak Bantuan"
                aria-label="Buka kontak bantuan"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    <path d="M8 9h8"/>
                    <path d="M8 13h5"/>
                </svg>
                <span class="sr-only">Kontak Bantuan</span>
            </button>
        </div>

        <div
            x-cloak
            x-show="aiOpen"
            x-transition.opacity
            @click.outside="aiOpen = false"
                class="pointer-events-auto fixed z-50 w-[min(24rem,calc(100vw-1.5rem))] rounded-3xl border border-emerald-200 bg-white/95 p-5 shadow-2xl backdrop-blur dark:border-emerald-500/20 dark:bg-slate-950/95"
            :style="`left: ${popupLeft()}px; top: ${popupTop()}px;`"
        >
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-emerald-600 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-white">
                            Asisten AI SIAKAD Beta
                        </span>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-200">
                            {{ $helpCenter['role_label'] }}
                        </span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            <span x-text="popupDirection() === 'right' ? 'Popup ke kanan' : 'Popup ke kiri'"></span>
                        </span>
                    </div>
                    <h3 class="mt-3 text-base font-bold text-slate-900 dark:text-white">
                        {{ $helpCenter['title'] }}
                    </h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                        {{ $helpCenter['description'] }}
                    </p>
                </div>

                <button
                    type="button"
                    @click="aiOpen = false"
                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                >
                    Tutup
                </button>
            </div>

            <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-500/20 dark:bg-emerald-500/10">
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-700 dark:text-emerald-200">
                    Fokus Role Anda
                </p>
                <p class="mt-2 text-sm leading-6 text-emerald-900 dark:text-emerald-100">
                    {{ $helpCenter['role_summary']['summary'] }}
                </p>
            </div>

            <div class="mt-4 grid gap-4 lg:grid-cols-2">
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500 dark:text-slate-400">
                        Langkah Cepat
                    </h4>
                    <ul class="mt-3 space-y-2 text-sm text-slate-700 dark:text-slate-200">
                        @foreach($helpCenter['quick_steps'] as $step)
                            <li class="flex gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                                <span>{{ $step }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500 dark:text-slate-400">
                        Saran AI
                    </h4>
                    <ul class="mt-3 space-y-2 text-sm text-slate-700 dark:text-slate-200">
                        @foreach($helpCenter['ai_suggestions'] as $tip)
                            <li class="flex gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span>
                                <span>{{ $tip }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            @if(!empty($helpCenter['login_help']['steps']))
                <div class="mt-4 rounded-2xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-500/20 dark:bg-amber-500/10">
                    <h4 class="text-sm font-bold text-amber-900 dark:text-amber-100">
                        {{ $helpCenter['login_help']['title'] ?? 'Masalah Login?' }}
                    </h4>
                    <ul class="mt-3 space-y-2 text-xs text-amber-900 dark:text-amber-100/90">
                        @foreach($helpCenter['login_help']['steps'] as $step)
                            <li class="flex gap-2">
                                <span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span>
                                <span>{{ $step }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mt-5 flex flex-wrap gap-3">
                <a href="{{ route('help-center.index') }}" class="inline-flex items-center rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Buka Panduan Role Lengkap
                </a>
                <a href="{{ route('profile.edit') }}" class="inline-flex items-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-emerald-400 hover:text-emerald-700 dark:border-slate-700 dark:text-slate-200 dark:hover:border-emerald-500 dark:hover:text-emerald-300">
                    Perbarui Profil Saya
                </a>
                <button
                    type="button"
                    @click="resetPosition()"
                    class="inline-flex items-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"
                >
                    Reset Posisi
                </button>
            </div>
        </div>

        <div
            x-cloak
            x-show="contactOpen"
            x-transition.opacity
            @click.outside="contactOpen = false"
                class="pointer-events-auto fixed z-50 w-[min(24rem,calc(100vw-1.5rem))] rounded-3xl border border-sky-200 bg-white/95 p-5 shadow-2xl backdrop-blur dark:border-sky-500/20 dark:bg-slate-950/95"
            :style="`left: ${popupLeft()}px; top: ${popupTop()}px;`"
        >
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span class="rounded-full bg-sky-600 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-white">
                        Kontak Bantuan
                    </span>
                    <span class="ml-2 inline-flex rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                        <span x-text="popupDirection() === 'right' ? 'Popup ke kanan' : 'Popup ke kiri'"></span>
                    </span>
                    <h3 class="mt-3 text-base font-bold text-slate-900 dark:text-white">
                        Kontak Bantuan Role Ini
                    </h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                        Kontak di bawah ini mengikuti profil nyata yang sudah diisi di sistem, sehingga nama, jabatan, email, dan nomor bantuan akan ikut berubah sesuai data kampus.
                    </p>
                </div>

                <button
                    type="button"
                    @click="contactOpen = false"
                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800"
                >
                    Tutup
                </button>
            </div>

            <div class="mt-4 rounded-2xl border border-sky-200 bg-sky-50 p-4 dark:border-sky-500/20 dark:bg-sky-500/10">
                <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-sky-700 dark:text-sky-200">
                    Fokus Role Anda
                </p>
                <p class="mt-2 text-sm leading-6 text-sky-900 dark:text-sky-100">
                    {{ $helpCenter['role_summary']['summary'] }}
                </p>
            </div>

            <div class="mt-4 max-h-[55vh] space-y-3 overflow-y-auto pr-1">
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
                        Belum ada kontak publik yang tersedia. Lengkapi profil superadmin, BAAK, atau pimpinan kampus terlebih dahulu.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endif
