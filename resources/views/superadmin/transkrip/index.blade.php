@extends('layouts.superadmin')

@section('title', 'Transkrip Nilai')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
            Transkrip Nilai
        </h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Rekap seluruh hasil studi mahasiswa untuk pemantauan akademik dan kebutuhan cetak resmi.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Mahasiswa</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $mahasiswas->count() }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">SKS Tercatat</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $totalSks }}</h2>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 shadow-sm dark:border-emerald-900/60 dark:bg-emerald-950/30">
            <p class="text-sm font-semibold text-emerald-800 dark:text-emerald-200">Ringkasan</p>
            <p class="mt-2 text-sm text-emerald-700 dark:text-emerald-300">
                Gunakan halaman ini untuk melihat IPK kumulatif dan menyiapkan transkrip resmi mahasiswa.
            </p>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" action="{{ route('superadmin.transkrip.index') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Mahasiswa</label>
                <select name="mahasiswa_id" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    <option value="">Pilih Mahasiswa</option>
                    @foreach($mahasiswas as $mahasiswa)
                        <option value="{{ $mahasiswa->id }}" @selected($selectedMahasiswa == $mahasiswa->id)>
                            {{ $mahasiswa->nim }} - {{ $mahasiswa->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                    Tampilkan
                </button>
            </div>

            @if($selectedMahasiswa)
                <div class="flex items-end">
                    <a
                        href="{{ route('superadmin.transkrip.print', ['mahasiswa_id' => $selectedMahasiswa]) }}"
                        target="_blank"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-600 px-4 py-2 font-semibold text-white transition hover:bg-emerald-700"
                    >
                        Cetak PDF
                    </a>
                </div>
            @endif
        </form>
    </div>

    @if($mahasiswaAktif)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-6 md:flex-row md:items-center">
                <div class="flex h-24 w-24 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-3xl font-bold text-white">
                    {{ strtoupper(substr($mahasiswaAktif->nama, 0, 1)) }}
                </div>

                <div class="flex-1">
                    <h2 class="text-xl font-bold text-slate-800 dark:text-white">{{ $mahasiswaAktif->nama }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">NIM: {{ $mahasiswaAktif->nim }}</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Program Studi: {{ $mahasiswaAktif->programStudi->nama_prodi ?? '-' }}</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <span class="rounded-xl bg-emerald-100 px-4 py-2 text-sm font-bold text-emerald-700">
                        IPK {{ number_format($ipk, 2) }}
                    </span>
                    <span class="rounded-xl bg-blue-100 px-4 py-2 text-sm font-bold text-blue-700">
                        {{ $totalSks }} SKS
                    </span>
                </div>
            </div>
        </div>
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-4">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">Rincian Transkrip</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Semua mata kuliah dari KRS yang sudah disetujui akan dirangkum di bawah ini.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 dark:border-slate-800">
                    <tr class="text-left text-slate-500 dark:text-slate-400">
                        <th class="py-3">Semester</th>
                        <th class="py-3">Kode</th>
                        <th class="py-3">Mata Kuliah</th>
                        <th class="py-3">SKS</th>
                        <th class="py-3">Nilai</th>
                        <th class="py-3">Huruf</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($details as $detail)
                        @php
                            $huruf = $detail->nilai->nilai_huruf ?? '-';
                            $badge = match ($huruf) {
                                'A' => 'bg-emerald-100 text-emerald-700',
                                'B' => 'bg-blue-100 text-blue-700',
                                'C' => 'bg-amber-100 text-amber-700',
                                'D' => 'bg-orange-100 text-orange-700',
                                'E' => 'bg-red-100 text-red-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp

                        <tr class="border-b border-slate-100 dark:border-slate-800">
                            <td class="py-3">{{ $detail->krs->tahunAkademik->nama ?? '-' }}</td>
                            <td class="py-3">{{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }}</td>
                            <td class="py-3 font-semibold text-slate-800 dark:text-white">{{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}</td>
                            <td class="py-3">{{ $detail->sks }}</td>
                            <td class="py-3">{{ $detail->nilai?->nilai_akhir ? number_format($detail->nilai->nilai_akhir, 2) : '-' }}</td>
                            <td class="py-3">
                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $badge }}">
                                    {{ $huruf }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17h6M9 13h6M9 9h2m6 10H7a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5.586a2 2 0 0 1 1.414.586l2.414 2.414A2 2 0 0 1 17 9.414V17a2 2 0 0 1-2 2Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5v3a1 1 0 0 0 1 1h3" />
                                        </svg>
                                    </div>
                                    <p class="font-semibold text-slate-700 dark:text-slate-200">Belum ada data transkrip</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                        Pilih mahasiswa terlebih dahulu, lalu pastikan nilai kumulatifnya sudah tersedia.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
