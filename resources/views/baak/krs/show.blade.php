@extends('layouts.baak')

@section('title', 'Detail Validasi KRS')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-sm">
        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-sm text-emerald-100">Detail Pengajuan</p>

                <h1 class="text-3xl font-bold mt-2">
                    Validasi KRS Mahasiswa
                </h1>

                <p class="text-emerald-50 mt-2">
                    Periksa mata kuliah yang diajukan sebelum menyetujui atau menolak.
                </p>
            </div>

            <a href="{{ route('baak.krs.index') }}"
               class="inline-flex justify-center px-4 py-2 rounded-xl bg-white/15 border border-white/20 text-white text-sm font-semibold hover:bg-white/20 transition">
                Kembali
            </a>
        </div>
    </section>

    {{-- Biodata --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Nama Mahasiswa</p>
                <p class="text-sm font-bold text-slate-800 dark:text-white mt-1">
                    {{ $krs->mahasiswa->nama ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">NIM</p>
                <p class="text-sm font-bold text-slate-800 dark:text-white mt-1">
                    {{ $krs->mahasiswa->nim ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Program Studi</p>
                <p class="text-sm font-bold text-slate-800 dark:text-white mt-1">
                    {{ $krs->mahasiswa->programStudi->nama_prodi ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Tahun Akademik</p>
                <p class="text-sm font-bold text-slate-800 dark:text-white mt-1">
                    {{ $krs->tahunAkademik->nama ?? '-' }}
                    @if($krs->tahunAkademik)
                        - {{ ucfirst($krs->tahunAkademik->semester) }}
                    @endif
                </p>
            </div>
        </div>

        @if($krs->reviewer || $krs->approval_note)
            <div class="mt-5 rounded-2xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800 dark:border-blue-900/60 dark:bg-blue-950/30 dark:text-blue-200">
                <p class="font-semibold">Riwayat Approval</p>
                <p class="mt-1">
                    Reviewer: {{ $krs->reviewer?->name ?? '-' }} |
                    Waktu: {{ $krs->reviewed_at?->format('d M Y H:i') ?? '-' }}
                </p>
                @if($krs->approval_note)
                    <p class="mt-1">Catatan: {{ $krs->approval_note }}</p>
                @endif
            </div>
        @endif
    </section>

    {{-- Mata Kuliah --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                    Daftar Mata Kuliah
                </h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Total SKS: {{ $krs->details->sum('sks') }}
                </p>
            </div>

            <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-semibold">
                {{ ucfirst($krs->status) }}
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-left text-slate-500 dark:text-slate-400">
                        <th class="py-3 px-3">Kode MK</th>
                        <th class="py-3 px-3">Mata Kuliah</th>
                        <th class="py-3 px-3">SKS</th>
                        <th class="py-3 px-3">Kelas</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($krs->details as $detail)
                        <tr class="border-b border-slate-100 dark:border-slate-800">
                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }}
                            </td>

                            <td class="py-4 px-3 font-semibold text-slate-800 dark:text-white">
                                {{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $detail->sks }}
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $detail->kelasKuliah->nama_kelas ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-500 dark:text-slate-400">
                                Belum ada mata kuliah dalam KRS ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Aksi Validasi --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800 dark:text-white">
            Aksi Validasi
        </h2>

        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 mb-5">
            Pilih keputusan validasi untuk pengajuan KRS ini.
        </p>

        <div class="flex flex-col md:flex-row gap-3">
            <form method="POST" action="{{ route('baak.krs.update-status', $krs->id) }}">
                @csrf
                @method('PATCH')

                <input type="hidden" name="status" value="disetujui">
                <input type="hidden" name="approval_note" value="Disetujui melalui panel BAAK.">

                <button type="submit"
                    class="w-full md:w-auto px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">
                    Setujui KRS
                </button>
            </form>

            <form method="POST" action="{{ route('baak.krs.update-status', $krs->id) }}">
                @csrf
                @method('PATCH')

                <input type="hidden" name="status" value="ditolak">
                <input type="hidden" name="approval_note" value="Ditolak melalui panel BAAK.">

                <button type="submit"
                    class="w-full md:w-auto px-5 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold transition"
                    onclick="return confirm('Yakin ingin menolak KRS ini?')">
                    Tolak KRS
                </button>
            </form>
        </div>
    </section>

</div>
@endsection
