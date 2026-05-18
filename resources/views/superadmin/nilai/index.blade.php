@extends('layouts.superadmin')

@section('title', 'Input Nilai')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 3500)"
            x-show="show"
            x-transition
            class="fixed top-6 right-6 z-50 w-full max-w-sm"
        >
            <div class="rounded-2xl border border-emerald-200 bg-white p-4 shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-8 8a1 1 0 0 1-1.415 0l-4-4a1 1 0 1 1 1.414-1.414l3.293 3.293 7.294-7.294a1 1 0 0 1 1.408.001Z" clip-rule="evenodd"/>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h4 class="font-bold text-slate-800 dark:text-white">Berhasil</h4>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ session('success') }}</p>
                    </div>

                    <button
                        type="button"
                        @click="show = false"
                        class="text-slate-400 transition hover:text-red-500"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Input Nilai</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Kelola nilai tugas, UTS, UAS, nilai akhir, dan nilai huruf mahasiswa.
        </p>
    </div>

    <div class="rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4 text-sm text-blue-800 dark:border-blue-900/60 dark:bg-blue-950/30 dark:text-blue-200">
        Nilai hanya muncul untuk KRS yang sudah disetujui. Setelah disimpan, nilai akhir dan huruf akan dihitung otomatis oleh sistem.
    </div>

    <div class="rounded-2xl px-5 py-4 text-sm {{ $gradeInputOpen ? 'border border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900/60 dark:bg-emerald-950/30 dark:text-emerald-200' : 'border border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-200' }}">
        {{ $gradeInputMessage }}
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Data KRS Disetujui</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $totalData }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Sudah Dinilai</p>
            <h2 class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $sudahDinilai }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Belum Dinilai</p>
            <h2 class="mt-2 text-3xl font-extrabold text-amber-600">{{ $belumDinilai }}</h2>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Nilai Mahasiswa</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Hanya KRS dengan status disetujui yang muncul di halaman ini.
                </p>
            </div>

            <form method="GET" action="{{ route('superadmin.nilai.index') }}" class="flex flex-col gap-3 sm:flex-row">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari mahasiswa / MK / dosen..."
                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 sm:w-72 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700"
                >
                    Filter
                </button>

                @if($search)
                    <a
                        href="{{ route('superadmin.nilai.index') }}"
                        class="rounded-xl bg-slate-100 px-4 py-2 text-center font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 dark:border-slate-800">
                    <tr class="text-left text-slate-500 dark:text-slate-400">
                        <th class="py-3">Mahasiswa</th>
                        <th class="py-3">Mata Kuliah</th>
                        <th class="py-3">Dosen</th>
                        <th class="py-3">Nilai</th>
                        <th class="py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($krsDetails as $detail)
                        <tr class="border-b border-slate-100 align-top transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/60">
                            <td class="py-4 pr-4">
                                <div class="font-semibold text-slate-800 dark:text-white">
                                    {{ $detail->krs->mahasiswa->nama ?? '-' }}
                                </div>
                                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    NIM: {{ $detail->krs->mahasiswa->nim ?? '-' }}
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    Prodi: {{ $detail->krs->mahasiswa->programStudi->nama_prodi ?? '-' }}
                                </div>
                            </td>

                            <td class="py-4 pr-4">
                                <div class="font-semibold text-slate-800 dark:text-white">
                                    {{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}
                                </div>
                                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }} &middot; {{ $detail->sks }} SKS
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    Kelas {{ $detail->kelasKuliah->nama_kelas ?? '-' }} &middot; {{ $detail->kelasKuliah->hari ?? '-' }}
                                </div>
                            </td>

                            <td class="py-4 pr-4">
                                <div class="font-semibold text-slate-800 dark:text-white">
                                    {{ $detail->kelasKuliah->dosen->nama ?? '-' }}
                                </div>
                                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    NIDN: {{ $detail->kelasKuliah->dosen->nidn ?? '-' }}
                                </div>
                            </td>

                            <td class="py-4 pr-4">
                                @if($detail->nilai)
                                    <div class="flex flex-wrap gap-2">
                                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                            Tugas: {{ $detail->nilai->nilai_tugas }}
                                        </span>
                                        <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-700">
                                            UTS: {{ $detail->nilai->nilai_uts }}
                                        </span>
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                            UAS: {{ $detail->nilai->nilai_uas }}
                                        </span>
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Akhir: {{ number_format($detail->nilai->nilai_akhir, 2) }}
                                        </span>
                                        <span class="rounded-full px-3 py-1 text-xs font-bold
                                            @if($detail->nilai->nilai_huruf === 'A')
                                                bg-emerald-100 text-emerald-700
                                            @elseif($detail->nilai->nilai_huruf === 'B')
                                                bg-blue-100 text-blue-700
                                            @elseif($detail->nilai->nilai_huruf === 'C')
                                                bg-amber-100 text-amber-700
                                            @else
                                                bg-red-100 text-red-700
                                            @endif">
                                            {{ $detail->nilai->nilai_huruf }}
                                        </span>
                                    </div>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        Belum dinilai
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 text-right">
                                <button
                                    type="button"
                                    onclick="document.getElementById('nilai-modal-{{ $detail->id }}').classList.remove('hidden')"
                                    class="rounded-lg bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-200"
                                    @disabled(! $gradeInputOpen)
                                >
                                    {{ $detail->nilai ? 'Edit Nilai' : 'Input Nilai' }}
                                </button>
                            </td>
                        </tr>

                        <div
                            id="nilai-modal-{{ $detail->id }}"
                            class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                        >
                            <div class="w-full max-w-xl rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-slate-900">
                                <div class="mb-5 flex items-center justify-between">
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Input Nilai Mahasiswa</h3>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">
                                            {{ $detail->krs->mahasiswa->nama ?? '-' }} - {{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        onclick="document.getElementById('nilai-modal-{{ $detail->id }}').classList.add('hidden')"
                                        class="text-slate-400 transition hover:text-red-500"
                                    >
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                                        </svg>
                                    </button>
                                </div>

                                <form
                                    method="POST"
                                    action="{{ route('superadmin.nilai.store-or-update', $detail) }}"
                                    class="space-y-4"
                                >
                                    @csrf

                                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nilai Tugas</label>
                                            <input
                                                type="number"
                                                name="nilai_tugas"
                                                value="{{ old('nilai_tugas', $detail->nilai->nilai_tugas ?? '') }}"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                        </div>

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nilai UTS</label>
                                            <input
                                                type="number"
                                                name="nilai_uts"
                                                value="{{ old('nilai_uts', $detail->nilai->nilai_uts ?? '') }}"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                        </div>

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nilai UAS</label>
                                            <input
                                                type="number"
                                                name="nilai_uas"
                                                value="{{ old('nilai_uas', $detail->nilai->nilai_uas ?? '') }}"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                        </div>
                                    </div>

                                    <div class="rounded-xl border border-blue-100 bg-blue-50 p-4 dark:border-blue-900 dark:bg-blue-950/30">
                                        <p class="text-sm text-blue-700 dark:text-blue-300">
                                            Nilai akhir dihitung otomatis: <strong>Tugas 30%</strong>, <strong>UTS 30%</strong>, <strong>UAS 40%</strong>.
                                        </p>
                                    </div>

                                    <div class="rounded-xl border border-amber-100 bg-amber-50 p-4 dark:border-amber-900/60 dark:bg-amber-950/30">
                                        <p class="text-sm text-amber-700 dark:text-amber-300">
                                            Pastikan komponen nilai sudah final sebelum disimpan, karena data ini akan dipakai pada KHS dan transkrip mahasiswa.
                                        </p>
                                    </div>

                                    <div class="flex justify-end gap-2 pt-3">
                                        <button
                                            type="button"
                                            onclick="document.getElementById('nilai-modal-{{ $detail->id }}').classList.add('hidden')"
                                            class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                        >
                                            Batal
                                        </button>
                                        <button
                                            type="submit"
                                            class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700"
                                            @disabled(! $gradeInputOpen)
                                        >
                                            Simpan Nilai
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17h6M9 13h6M9 9h2m6 10H7a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5.586a2 2 0 0 1 1.414.586l2.414 2.414A2 2 0 0 1 17 9.414V17a2 2 0 0 1-2 2Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5v3a1 1 0 0 0 1 1h3"/>
                                        </svg>
                                    </div>
                                    <p class="font-semibold text-slate-700 dark:text-slate-200">Belum ada data nilai</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                        Data akan muncul setelah KRS mahasiswa berstatus disetujui.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $krsDetails->links() }}
        </div>
    </div>
</div>
@endsection
