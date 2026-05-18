@extends('layouts.superadmin')

@section('title', 'KHS Mahasiswa')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
            Kartu Hasil Studi
        </h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Tinjau hasil studi mahasiswa per semester, termasuk IPS, total SKS, dan rincian nilai.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Mahasiswa</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $mahasiswas->count() }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Periode Akademik</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $tahunAkademiks->count() }}</h2>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm dark:border-blue-900/60 dark:bg-blue-950/30">
            <p class="text-sm font-semibold text-blue-800 dark:text-blue-200">Catatan</p>
            <p class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                Data KHS hanya mengambil mata kuliah dari KRS yang sudah disetujui dan memiliki komponen nilai.
            </p>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" action="{{ route('superadmin.khs.index') }}" class="grid grid-cols-1 gap-4 lg:grid-cols-4">
            <div>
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

            <div>
                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tahun Akademik</label>
                <select name="tahun_akademik_id" class="mt-1 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    <option value="">Pilih Tahun Akademik</option>
                    @foreach($tahunAkademiks as $tahun)
                        <option value="{{ $tahun->id }}" @selected($selectedTahun == $tahun->id)>
                            {{ $tahun->nama }} - {{ ucfirst($tahun->semester) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                    Tampilkan KHS
                </button>
            </div>

            @if($selectedMahasiswa && $selectedTahun)
                <div class="flex items-end">
                    <a
                        href="{{ route('superadmin.khs.print', ['mahasiswa_id' => $selectedMahasiswa, 'tahun_akademik_id' => $selectedTahun]) }}"
                        target="_blank"
                        class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-600 px-4 py-2 font-semibold text-white transition hover:bg-emerald-700"
                    >
                        Cetak PDF
                    </a>
                </div>
            @endif
        </form>
    </div>

    @if($mahasiswaAktif && $tahunAktif)
        <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center">
                <div class="flex justify-center lg:justify-start">
                    <div class="flex h-28 w-28 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-700 to-amber-500 text-4xl font-extrabold text-white shadow">
                        {{ strtoupper(substr($mahasiswaAktif->nama, 0, 1)) }}
                    </div>
                </div>

                <div class="flex-1">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Ringkasan Mahasiswa</p>
                            <h2 class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">{{ $mahasiswaAktif->nama }}</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">NIM: {{ $mahasiswaAktif->nim }}</p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                IPS {{ number_format($ips ?? 0, 2) }}
                            </span>
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                {{ $totalSks }} SKS
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800/70">
                            <p class="text-xs text-slate-500 dark:text-slate-400">Program Studi</p>
                            <p class="mt-1 text-sm font-bold text-slate-800 dark:text-white">{{ $mahasiswaAktif->programStudi->nama_prodi ?? '-' }}</p>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800/70">
                            <p class="text-xs text-slate-500 dark:text-slate-400">Tahun Akademik</p>
                            <p class="mt-1 text-sm font-bold text-slate-800 dark:text-white">{{ $tahunAktif->nama }}</p>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800/70">
                            <p class="text-xs text-slate-500 dark:text-slate-400">Semester</p>
                            <p class="mt-1 text-sm font-bold text-slate-800 dark:text-white">{{ ucfirst($tahunAktif->semester) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Detail Nilai</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Rincian mata kuliah dan komponen hasil studi untuk periode yang dipilih.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 dark:border-slate-800">
                    <tr class="text-left text-slate-500 dark:text-slate-400">
                        <th class="py-3">Kode</th>
                        <th class="py-3">Mata Kuliah</th>
                        <th class="py-3">SKS</th>
                        <th class="py-3">Tugas</th>
                        <th class="py-3">UTS</th>
                        <th class="py-3">UAS</th>
                        <th class="py-3">Akhir</th>
                        <th class="py-3">Huruf</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($details as $detail)
                        <tr class="border-b border-slate-100 dark:border-slate-800">
                            <td class="py-3">{{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }}</td>
                            <td class="py-3 font-semibold text-slate-800 dark:text-white">{{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}</td>
                            <td class="py-3">{{ $detail->sks }}</td>
                            <td class="py-3">{{ $detail->nilai->nilai_tugas ?? '-' }}</td>
                            <td class="py-3">{{ $detail->nilai->nilai_uts ?? '-' }}</td>
                            <td class="py-3">{{ $detail->nilai->nilai_uas ?? '-' }}</td>
                            <td class="py-3">{{ $detail->nilai?->nilai_akhir ? number_format($detail->nilai->nilai_akhir, 2) : '-' }}</td>
                            <td class="py-3">
                                @php
                                    $huruf = $detail->nilai->nilai_huruf ?? '-';
                                    $badgeClass = match ($huruf) {
                                        'A' => 'bg-emerald-100 text-emerald-700',
                                        'B' => 'bg-blue-100 text-blue-700',
                                        'C' => 'bg-amber-100 text-amber-700',
                                        'D' => 'bg-orange-100 text-orange-700',
                                        'E' => 'bg-red-100 text-red-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="rounded-full px-3 py-1 text-xs font-bold {{ $badgeClass }}">
                                    {{ $huruf }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17h6M9 13h6M9 9h2m6 10H7a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5.586a2 2 0 0 1 1.414.586l2.414 2.414A2 2 0 0 1 17 9.414V17a2 2 0 0 1-2 2Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5v3a1 1 0 0 0 1 1h3" />
                                        </svg>
                                    </div>
                                    <p class="font-semibold text-slate-700 dark:text-slate-200">Belum ada data KHS</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                        Pilih mahasiswa dan tahun akademik, atau pastikan nilai semester tersebut sudah tersedia.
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
