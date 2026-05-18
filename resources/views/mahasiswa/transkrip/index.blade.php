@extends('layouts.mahasiswa')

@section('title', 'Transkrip Mahasiswa')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl border border-blue-700/20 bg-gradient-to-r from-slate-950 via-blue-900 to-cyan-600 p-6 text-white shadow-xl">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-blue-100">Portal Mahasiswa</p>
                <h1 class="mt-2 text-3xl font-extrabold">Transkrip Nilai</h1>
                <p class="mt-2 text-sm text-blue-100">
                    Rekap seluruh mata kuliah yang sudah memiliki nilai beserta IPK kumulatif.
                </p>
            </div>

            <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-4 text-center">
                <p class="text-xs uppercase tracking-wider text-blue-100">IPK Kumulatif</p>
                <p class="mt-1 text-3xl font-bold">{{ number_format($ipk, 2) }}</p>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-2">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Nilai</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Menampilkan seluruh mata kuliah dengan nilai final.
                    </p>
                </div>

                <a
                    href="{{ route('mahasiswa.transkrip.print') }}"
                    target="_blank"
                    class="rounded-xl bg-blue-600 px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Unduh PDF
                </a>
            </div>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-[860px] w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                            <th class="py-3">No</th>
                            <th class="py-3">Kode MK</th>
                            <th class="py-3">Mata Kuliah</th>
                            <th class="py-3 text-center">SKS</th>
                            <th class="py-3 text-center">Nilai</th>
                            <th class="py-3 text-center">Huruf</th>
                            <th class="py-3 text-center">Semester</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($details as $detail)
                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                <td class="py-3">{{ $loop->iteration }}</td>
                                <td class="py-3">{{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }}</td>
                                <td class="py-3">{{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}</td>
                                <td class="py-3 text-center">{{ $detail->sks }}</td>
                                <td class="py-3 text-center">
                                    {{ $detail->nilai?->nilai_akhir !== null ? number_format($detail->nilai->nilai_akhir, 2) : '-' }}
                                </td>
                                <td class="py-3 text-center">
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {{ $detail->nilai->nilai_huruf ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 text-center">{{ $detail->krs->tahunAkademik->nama ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                    Belum ada data transkrip.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Ringkasan Akademik</h2>
                <div class="mt-5 space-y-4 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Nama</span>
                        <span class="font-semibold text-slate-800 dark:text-white">{{ $mahasiswa->nama }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">NIM</span>
                        <span class="font-semibold text-slate-800 dark:text-white">{{ $mahasiswa->nim }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Program Studi</span>
                        <span class="font-semibold text-slate-800 dark:text-white">{{ $mahasiswa->programStudi->nama_prodi ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Total SKS</span>
                        <span class="font-semibold text-blue-600">{{ $totalSks }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">IPK</span>
                        <span class="font-semibold text-emerald-600">{{ number_format($ipk, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
