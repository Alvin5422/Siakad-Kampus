@extends('layouts.mahasiswa')

@section('title', 'KHS Mahasiswa')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-xl border border-emerald-700/30">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-emerald-100">Portal Mahasiswa</p>
                <h1 class="mt-2 text-3xl font-extrabold">Kartu Hasil Studi</h1>
                <p class="mt-2 text-sm text-emerald-100">
                    Lihat hasil studi per semester dan unduh PDF resmi untuk arsip pribadi.
                </p>
            </div>

            <div class="rounded-2xl border border-white/20 bg-white/10 px-5 py-4 text-center">
                <p class="text-xs uppercase tracking-wider text-emerald-100">IPS Semester</p>
                <p class="mt-1 text-3xl font-bold">{{ number_format($ips, 2) }}</p>
            </div>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 xl:col-span-2">
            <form method="GET" action="{{ route('mahasiswa.khs.index') }}" class="grid gap-4 md:grid-cols-[1fr_auto_auto]">
                <div>
                    <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">Semester</label>
                    <select
                        name="tahun_akademik_id"
                        class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                        <option value="">Pilih semester</option>
                        @foreach($tahunAkademiks as $tahun)
                            <option value="{{ $tahun->id }}" @selected($selectedTahun == $tahun->id)>
                                {{ $tahun->nama }} - {{ ucfirst($tahun->semester) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white transition hover:bg-emerald-700">
                        Tampilkan
                    </button>
                </div>

                <div class="flex items-end">
                    @if($selectedTahun)
                        <a
                            href="{{ route('mahasiswa.khs.print', ['tahun_akademik_id' => $selectedTahun]) }}"
                            target="_blank"
                            class="w-full rounded-xl bg-blue-600 px-5 py-3 text-center font-semibold text-white transition hover:bg-blue-700"
                        >
                            Unduh PDF
                        </a>
                    @endif
                </div>
            </form>

            <div class="mt-6 overflow-x-auto">
                <table class="min-w-[760px] w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                            <th class="py-3">No</th>
                            <th class="py-3">Kode</th>
                            <th class="py-3">Mata Kuliah</th>
                            <th class="py-3 text-center">SKS</th>
                            <th class="py-3 text-center">Nilai Akhir</th>
                            <th class="py-3 text-center">Huruf</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($details as $detail)
                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                <td class="py-3">{{ $loop->iteration }}</td>
                                <td class="py-3">{{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }}</td>
                                <td class="py-3">{{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}</td>
                                <td class="py-3 text-center">{{ $detail->sks }}</td>
                                <td class="py-3 text-center">{{ $detail->nilai->nilai_akhir ?? '-' }}</td>
                                <td class="py-3 text-center">
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        {{ $detail->nilai->nilai_huruf ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                    Belum ada data KHS untuk semester ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Ringkasan Semester</h2>
                <div class="mt-5 space-y-4 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Mahasiswa</span>
                        <span class="font-semibold text-slate-800 dark:text-white">{{ $mahasiswa->nama }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">NIM</span>
                        <span class="font-semibold text-slate-800 dark:text-white">{{ $mahasiswa->nim }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Semester</span>
                        <span class="font-semibold text-slate-800 dark:text-white">
                            {{ $tahunAktif ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : '-' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Total SKS</span>
                        <span class="font-semibold text-blue-600">{{ $totalSks }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">IPS</span>
                        <span class="font-semibold text-emerald-600">{{ number_format($ips, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
