@extends('layouts.baak')

@section('title', 'Transkrip BAAK')

@section('content')
<div class="space-y-6">

{{-- Hero --}}
<section class="rounded-2xl bg-gradient-to-r from-indigo-900 via-blue-800 to-cyan-600 p-6 text-white shadow-sm">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
            <p class="text-sm text-blue-100">BAAK Panel</p>

            <h1 class="text-3xl font-bold mt-2">
                Transkrip Nilai
            </h1>

            <p class="text-blue-100 mt-2">
                Rekap seluruh nilai akademik mahasiswa dan IPK kumulatif.
            </p>
        </div>

        <div class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-center">
            <p class="text-xs uppercase tracking-wider text-blue-100">
                Total Data
            </p>

            <p class="text-2xl font-bold mt-1">
                {{ $details->count() }}
            </p>
        </div>

    </div>
</section>
{{-- Filter --}}
<section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

    <form method="GET" action="{{ route('baak.transkrip.index') }}"
          class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="md:col-span-2">
            <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                Pilih Mahasiswa
            </label>

            <select name="mahasiswa_id"
                class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">-- Pilih Mahasiswa --</option>

                @foreach($mahasiswas as $mhs)
                    <option value="{{ $mhs->id }}"
                        {{ $selectedMahasiswa == $mhs->id ? 'selected' : '' }}>
                        {{ $mhs->nim }} - {{ $mhs->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end gap-2">
            <button type="submit"
                class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold transition">
                Tampilkan
            </button>

            @if($selectedMahasiswa)
                <a href="{{ route('baak.transkrip.print', [
                    'mahasiswa_id' => $selectedMahasiswa
                ]) }}"
                   target="_blank"
                   class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition">
                    PDF
                </a>
            @endif
        </div>

    </form>

</section>
{{-- Biodata + Ringkasan --}}
@if($mahasiswa)
<section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Biodata --}}
    <div class="xl:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-4">
            Biodata Mahasiswa
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-slate-500 dark:text-slate-400">Nama</p>
                <p class="font-semibold text-slate-800 dark:text-white">
                    {{ $mahasiswa->nama }}
                </p>
            </div>

            <div>
                <p class="text-slate-500 dark:text-slate-400">NIM</p>
                <p class="font-semibold text-slate-800 dark:text-white">
                    {{ $mahasiswa->nim }}
                </p>
            </div>

            <div>
                <p class="text-slate-500 dark:text-slate-400">Program Studi</p>
                <p class="font-semibold text-slate-800 dark:text-white">
                    {{ $mahasiswa->programStudi->nama_prodi ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-slate-500 dark:text-slate-400">Angkatan</p>
                <p class="font-semibold text-slate-800 dark:text-white">
                    {{ $mahasiswa->angkatan ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-4">
            Ringkasan Akademik
        </h2>

        <div class="space-y-4">
            <div class="flex justify-between">
                <span class="text-sm text-slate-500 dark:text-slate-400">Total SKS</span>
                <span class="font-bold text-slate-800 dark:text-white">
                    {{ $totalSks }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-sm text-slate-500 dark:text-slate-400">IPK</span>
                <span class="font-bold text-emerald-600">
                    {{ number_format($ipk, 2) }}
                </span>
            </div>

            <div class="flex justify-between">
                <span class="text-sm text-slate-500 dark:text-slate-400">Status</span>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                    {{ ucfirst($mahasiswa->status ?? 'Aktif') }}
                </span>
            </div>
        </div>
    </div>

</section>
@endif
{{-- Tabel Transkrip --}}
<section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-5">
        <div>
            <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                Daftar Nilai Transkrip
            </h2>

            <p class="text-sm text-slate-500 dark:text-slate-400">
                Menampilkan seluruh mata kuliah yang sudah memiliki nilai.
            </p>
        </div>

        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
            {{ $details->count() }} Mata Kuliah
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-sm">
            <thead>
                <tr class="border-b border-slate-200 dark:border-slate-800 text-left text-slate-500 dark:text-slate-400">
                    <th class="py-3 px-3">No</th>
                    <th class="py-3 px-3">Kode MK</th>
                    <th class="py-3 px-3">Mata Kuliah</th>
                    <th class="py-3 px-3 text-center">SKS</th>
                    <th class="py-3 px-3 text-center">Nilai Akhir</th>
                    <th class="py-3 px-3 text-center">Huruf</th>
                    <th class="py-3 px-3 text-center">Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($details as $detail)
                    @php
                        $huruf = $detail->nilai->nilai_huruf ?? '-';
                    @endphp

                    <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                        <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                            {{ $loop->iteration }}
                        </td>

                        <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                            {{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }}
                        </td>

                        <td class="py-4 px-3">
                            <p class="font-semibold text-slate-800 dark:text-white">
                                {{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                {{ $detail->krs->tahunAkademik->nama ?? '-' }}
                                @if($detail->krs->tahunAkademik)
                                    - {{ ucfirst($detail->krs->tahunAkademik->semester) }}
                                @endif
                            </p>
                        </td>

                        <td class="py-4 px-3 text-center text-slate-600 dark:text-slate-300">
                            {{ $detail->sks }}
                        </td>

                        <td class="py-4 px-3 text-center text-slate-600 dark:text-slate-300">
                            {{ $detail->nilai?->nilai_akhir !== null ? number_format($detail->nilai->nilai_akhir, 2) : '-' }}
                        </td>

                        <td class="py-4 px-3 text-center">
                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                {{ $huruf }}
                            </span>
                        </td>

                        <td class="py-4 px-3 text-center">
                            @if(in_array($huruf, ['A', 'B', 'C', 'D']))
                                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                    Lulus
                                </span>
                            @elseif($huruf === 'E')
                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">
                                    Tidak Lulus
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                                    -
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-slate-500 dark:text-slate-400">
                            Belum ada data nilai transkrip. Akademik masih sunyi, mencurigakan seperti grup kelas menjelang deadline.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</section>
</div>
@endsection