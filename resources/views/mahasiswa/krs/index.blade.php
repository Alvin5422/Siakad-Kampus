@extends('layouts.mahasiswa')

@section('title', 'KRS Online')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-gradient-to-r from-slate-950 via-emerald-900 to-amber-500 p-6 text-white shadow-xl">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-emerald-100">Portal Mahasiswa</p>
                <h1 class="mt-2 text-3xl font-extrabold">KRS Online</h1>
                <p class="mt-2 text-sm text-emerald-100">
                    Susun mata kuliah semester aktif, simpan sebagai draft, lalu ajukan ke BAAK untuk validasi.
                </p>
            </div>

            <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-4 text-center">
                <p class="text-xs uppercase tracking-wider text-emerald-100">Batas SKS</p>
                <p class="mt-1 text-3xl font-bold">{{ $maxSks }}</p>
            </div>
        </div>
    </section>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <section class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            @include('partials.global.contact-hub', ['contactCards' => $contactCards])

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            @if(! $krsEnabled)
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-700">
                    KRS online sedang dinonaktifkan oleh admin kampus.
                </div>
            @elseif(! $krsWindowOpen)
                <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-700">
                    Periode KRS saat ini belum tersedia.
                    @if($krsStartDate || $krsEndDate)
                        Jadwal aktif:
                        <span class="font-semibold">
                            {{ $krsStartDate ? \Illuminate\Support\Carbon::parse($krsStartDate)->format('d M Y') : '-' }}
                            sampai
                            {{ $krsEndDate ? \Illuminate\Support\Carbon::parse($krsEndDate)->format('d M Y') : '-' }}
                        </span>
                    @endif
                </div>
            @elseif(! $tahunAktif)
                <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    Belum ada tahun akademik aktif. Mahasiswa belum bisa menyusun KRS.
                </div>
            @else
                <form id="krs-form" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <h2 class="text-lg font-bold text-slate-800 dark:text-white">Pilih Kelas Semester Aktif</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ $tahunAktif->nama }} - {{ ucfirst($tahunAktif->semester) }}
                        </p>
                    </div>

                    <div class="space-y-3">
                        @forelse($kelasKuliahs as $kelas)
                            @php
                                $selected = collect(old('kelas_kuliah_ids', $krsAktif?->details?->pluck('kelas_kuliah_id')->all() ?? []))->contains($kelas->id);
                                $isFull = $kelas->details_count >= $kelas->kuota && ! $selected;
                            @endphp
                            <label class="block rounded-2xl border p-4 transition {{ $isFull ? 'border-red-200 bg-red-50/50 opacity-70' : 'border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/50 dark:border-slate-800 dark:hover:bg-slate-800/70' }}">
                                <div class="flex items-start gap-4">
                                    <input
                                        type="checkbox"
                                        name="kelas_kuliah_ids[]"
                                        value="{{ $kelas->id }}"
                                        class="mt-1 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                        @checked($selected)
                                        @disabled($isFull || ($krsAktif && $krsAktif->status === 'disetujui'))
                                    >

                                    <div class="flex-1">
                                        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                                            <div>
                                                <p class="font-semibold text-slate-800 dark:text-white">
                                                    {{ $kelas->mataKuliah->kode_mk ?? '-' }} - {{ $kelas->mataKuliah->nama_mk ?? '-' }}
                                                </p>
                                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                                    Kelas {{ $kelas->nama_kelas }} &middot; {{ $kelas->hari }} &middot; {{ $kelas->jam_mulai }} - {{ $kelas->jam_selesai }}
                                                </p>
                                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                                    Dosen
                                                    @if($kelas->dosen)
                                                        <a href="{{ route('directory.dosen.show', $kelas->dosen) }}" class="font-semibold text-emerald-700 hover:text-emerald-800 dark:text-emerald-300">
                                                            {{ $kelas->dosen->nama_lengkap_dengan_gelar ?: $kelas->dosen->nama }}
                                                        </a>
                                                    @else
                                                        -
                                                    @endif
                                                    &middot; Ruang {{ $kelas->ruangan ?: '-' }}
                                                </p>
                                            </div>

                                            <div class="flex flex-wrap gap-2">
                                                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                                    {{ $kelas->mataKuliah->sks ?? 0 }} SKS
                                                </span>
                                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $isFull ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                                    {{ $isFull ? 'Kuota Penuh' : 'Kuota ' . $kelas->details_count . '/' . $kelas->kuota }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:text-slate-400">
                                Belum ada kelas aktif yang tersedia untuk program studi Anda.
                            </div>
                        @endforelse
                    </div>

                    @error('kelas_kuliah_ids')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <div class="flex flex-col gap-3 md:flex-row">
                        <button
                            type="submit"
                            formaction="{{ route('mahasiswa.krs.save-draft') }}"
                            class="rounded-xl bg-slate-800 px-5 py-3 font-semibold text-white transition hover:bg-slate-900 disabled:cursor-not-allowed disabled:opacity-60"
                            @disabled($krsAktif && $krsAktif->status === 'disetujui')
                        >
                            Simpan Draft
                        </button>

                        <button
                            type="submit"
                            formaction="{{ route('mahasiswa.krs.submit') }}"
                            class="rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60"
                            @disabled($krsAktif && $krsAktif->status === 'disetujui')
                        >
                            Ajukan KRS
                        </button>
                    </div>
                </form>
            @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Status KRS</h2>
                <div class="mt-5 space-y-4 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Mahasiswa</span>
                        <span class="font-semibold text-slate-800 dark:text-white">{{ $mahasiswa->nama }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Semester Aktif</span>
                        <span class="font-semibold text-slate-800 dark:text-white">
                            {{ $tahunAktif ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : '-' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Periode KRS</span>
                        <span class="font-semibold text-slate-800 dark:text-white">
                            {{ $krsStartDate ? \Illuminate\Support\Carbon::parse($krsStartDate)->format('d M Y') : '-' }}
                            s/d
                            {{ $krsEndDate ? \Illuminate\Support\Carbon::parse($krsEndDate)->format('d M Y') : '-' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Status Saat Ini</span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold
                            {{ $krsAktif?->status === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : ($krsAktif?->status === 'diajukan' ? 'bg-amber-100 text-amber-700' : ($krsAktif?->status === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-slate-100 text-slate-700')) }}">
                            {{ $krsAktif ? ucfirst($krsAktif->status) : 'Belum Ada' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Total SKS</span>
                        <span class="font-semibold text-blue-600">{{ $krsAktif?->details?->sum('sks') ?? 0 }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Akses KRS</span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $krsWindowOpen ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $krsWindowOpen ? 'Terbuka' : 'Ditutup' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Catatan</h2>
                <ul class="mt-4 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                    <li>Mahasiswa hanya bisa memilih kelas sesuai program studi dan semester aktif.</li>
                    <li>KRS yang sudah disetujui tidak dapat diubah langsung oleh mahasiswa.</li>
                    <li>Pastikan total SKS tidak melewati batas default {{ $maxSks }} SKS.</li>
                    <li>Jika ada masalah validasi KRS, gunakan kartu kontak di atas untuk mengetahui dosen wali, kaprodi, BAAK, dan kontak sistem.</li>
                </ul>
            </div>
        </div>
    </section>
</div>
@endsection
