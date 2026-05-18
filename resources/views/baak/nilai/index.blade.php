@extends('layouts.baak')

@section('title', 'Monitoring Nilai BAAK')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-sm">
        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-sm text-emerald-100">Panel Akademik</p>

                <h1 class="text-3xl font-bold mt-2">
                    Monitoring Nilai
                </h1>

                <p class="text-emerald-50 mt-2 max-w-2xl">
                    Pantau nilai tugas, UTS, UAS, nilai akhir, dan status kelengkapan nilai mahasiswa.
                </p>
            </div>

            <div class="rounded-2xl bg-white/10 border border-white/20 px-5 py-4 backdrop-blur-sm text-center">
                <p class="text-xs text-emerald-100 uppercase tracking-wider">
                    Total Data
                </p>

                <p class="text-3xl font-extrabold mt-1">
                    {{ $data->total() }}
                </p>
            </div>
        </div>
    </section>

    {{-- Alert --}}
    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                    Daftar Nilai Mahasiswa
                </h2>

                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Menampilkan rekap nilai yang sudah atau belum lengkap.
                </p>
            </div>

            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Monitoring
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-sm">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-left text-slate-500 dark:text-slate-400">
                        <th class="py-3 px-3">Mahasiswa</th>
                        <th class="py-3 px-3">NIM</th>
                        <th class="py-3 px-3">Mata Kuliah</th>
                        <th class="py-3 px-3 text-center">Tugas</th>
                        <th class="py-3 px-3 text-center">UTS</th>
                        <th class="py-3 px-3 text-center">UAS</th>
                        <th class="py-3 px-3 text-center">Akhir</th>
                        <th class="py-3 px-3 text-center">Huruf</th>
                        <th class="py-3 px-3 text-center">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($data as $item)
                        @php
                            $mahasiswa = $item->krsDetail->krs->mahasiswa ?? null;
                            $mataKuliah = $item->krsDetail->kelasKuliah->mataKuliah ?? null;

                            $isLengkap =
                                !is_null($item->nilai_tugas) &&
                                !is_null($item->nilai_uts) &&
                                !is_null($item->nilai_uas) &&
                                !is_null($item->nilai_akhir) &&
                                !empty($item->nilai_huruf);

                            $isBelumInput =
                                is_null($item->nilai_tugas) &&
                                is_null($item->nilai_uts) &&
                                is_null($item->nilai_uas) &&
                                is_null($item->nilai_akhir) &&
                                empty($item->nilai_huruf);
                        @endphp

                        <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">

                            <td class="py-4 px-3">
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $mahasiswa->nama ?? '-' }}
                                </p>
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $mahasiswa->nim ?? '-' }}
                            </td>

                            <td class="py-4 px-3">
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $mataKuliah->nama_mk ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $mataKuliah->kode_mk ?? '-' }}
                                </p>
                            </td>

                            <td class="py-4 px-3 text-center text-slate-600 dark:text-slate-300">
                                {{ $item->nilai_tugas ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-center text-slate-600 dark:text-slate-300">
                                {{ $item->nilai_uts ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-center text-slate-600 dark:text-slate-300">
                                {{ $item->nilai_uas ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-center font-bold text-slate-800 dark:text-white">
                                {{ $item->nilai_akhir ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-center">
                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                    {{ $item->nilai_huruf ?? '-' }}
                                </span>
                            </td>

                            <td class="py-4 px-3 text-center">
                                @if($isLengkap)
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                        Lengkap
                                    </span>
                                @elseif($isBelumInput)
                                    <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                        Belum Input
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                        Belum Lengkap
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-500 dark:text-slate-400">
                                Belum ada data nilai. Rupanya nilai juga sedang mengambil cuti administratif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $data->links() }}
        </div>

    </section>

</div>
@endsection