<section id="prodi" class="bg-white py-20">
    <div class="mx-auto max-w-7xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <p class="font-black tracking-wide text-amber-600">{{ data_get($programContent, 'badge') }}</p>
            <h2 class="mt-4 text-4xl font-black text-emerald-950 md:text-5xl">{{ data_get($programContent, 'title') }}</h2>
            <p class="mt-5 leading-relaxed text-slate-600">{{ data_get($programContent, 'description') }}</p>
        </div>

        <div class="mt-14 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($programStudis as $prodi)
                <div class="group overflow-hidden rounded-[2rem] border border-slate-200 bg-slate-50 shadow-sm transition hover:shadow-xl">
                    <div class="flex h-52 items-center justify-center bg-gradient-to-br from-emerald-100 via-white to-amber-100">
                        <div class="text-center">
                            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-emerald-950 font-black text-amber-300">
                                {{ strtoupper(substr($prodi->kode_prodi, 0, 3)) }}
                            </div>
                            <p class="mt-4 text-sm font-bold text-slate-500">Program Studi Aktif</p>
                        </div>
                    </div>

                    <div class="p-6">
                        <div class="flex items-center justify-between gap-3">
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">
                                {{ $prodi->kode_prodi }}
                            </span>
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-black text-emerald-700">
                                {{ $prodi->jenjang }}
                            </span>
                        </div>

                        <h3 class="mt-5 text-2xl font-black text-emerald-950">{{ $prodi->nama_prodi }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            {{ $prodi->fakultas ?: 'Program studi aktif yang dikelola langsung dari sistem akademik kampus.' }}
                        </p>

                        <div class="mt-6">
                            <a href="#kontak" class="inline-flex items-center text-sm font-black text-emerald-800 transition hover:text-amber-600">
                                {{ data_get($programContent, 'cta_label') }}
                                <span class="ml-2">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-[2rem] border border-dashed border-slate-300 bg-slate-50 px-8 py-12 text-center text-slate-500">
                    Belum ada program studi aktif yang ditampilkan.
                </div>
            @endforelse
        </div>
    </div>
</section>
