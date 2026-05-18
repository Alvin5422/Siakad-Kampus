@extends('layouts.dosen')

@section('title', 'Input Nilai')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-emerald-700/30 bg-gradient-to-r from-emerald-950 via-green-800 to-amber-400 p-6 text-white shadow-xl">
        <p class="text-sm text-emerald-100">Input Nilai Mahasiswa</p>

        <h1 class="mt-1 text-2xl font-extrabold md:text-3xl">
            {{ $kelas->mataKuliah->nama_mk ?? '-' }}
        </h1>

        <p class="mt-2 text-sm text-emerald-100">
            {{ $kelas->nama_kelas }} &middot; {{ $kelas->programStudi->nama_prodi ?? '-' }}
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-100 p-4 text-sm font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-100 p-4 text-sm font-semibold text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="rounded-2xl border px-5 py-4 text-sm {{ $gradeInputOpen ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
        {{ $gradeInputMessage }}
    </div>

    <form method="POST" action="{{ route('dosen.kelas.nilai.store', $kelas->id) }}">
        @csrf

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-4 border-b border-slate-200 p-6 dark:border-slate-800">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Mahasiswa</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Input nilai tugas, UTS, dan UAS. Nilai akhir dihitung otomatis saat disimpan.
                    </p>
                </div>

                <a href="{{ route('dosen.kelas.index') }}"
                   class="rounded-xl border border-emerald-200 px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">
                    Kembali
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        <tr>
                            <th class="px-4 py-3 text-left">No</th>
                            <th class="px-4 py-3 text-left">NIM</th>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-center">Tugas</th>
                            <th class="px-4 py-3 text-center">UTS</th>
                            <th class="px-4 py-3 text-center">UAS</th>
                            <th class="px-4 py-3 text-center">Akhir</th>
                            <th class="px-4 py-3 text-center">Huruf</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @forelse($krsDetails as $detail)
                            @php
                                $mahasiswa = $detail->krs->mahasiswa ?? null;
                                $nilai = $detail->nilai;
                            @endphp

                            <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/60">
                                <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-700 dark:text-slate-200">{{ $mahasiswa->nim ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-700 dark:text-slate-200">{{ $mahasiswa->nama ?? '-' }}</td>

                                <td class="px-4 py-3">
                                    <input type="number"
                                           name="nilai[{{ $detail->id }}][nilai_tugas]"
                                           min="0"
                                           max="100"
                                           step="0.01"
                                           value="{{ old('nilai.'.$detail->id.'.nilai_tugas', $nilai->nilai_tugas ?? '') }}"
                                           class="w-24 rounded-xl border-slate-300 text-center dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                           @disabled(! $gradeInputOpen)>
                                </td>

                                <td class="px-4 py-3">
                                    <input type="number"
                                           name="nilai[{{ $detail->id }}][nilai_uts]"
                                           min="0"
                                           max="100"
                                           step="0.01"
                                           value="{{ old('nilai.'.$detail->id.'.nilai_uts', $nilai->nilai_uts ?? '') }}"
                                           class="w-24 rounded-xl border-slate-300 text-center dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                           @disabled(! $gradeInputOpen)>
                                </td>

                                <td class="px-4 py-3">
                                    <input type="number"
                                           name="nilai[{{ $detail->id }}][nilai_uas]"
                                           min="0"
                                           max="100"
                                           step="0.01"
                                           value="{{ old('nilai.'.$detail->id.'.nilai_uas', $nilai->nilai_uas ?? '') }}"
                                           class="w-24 rounded-xl border-slate-300 text-center dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                           @disabled(! $gradeInputOpen)>
                                </td>

                                <td class="px-4 py-3 text-center font-bold text-emerald-700 dark:text-emerald-400">
                                    {{ $nilai->nilai_akhir ?? '-' }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if($nilai?->nilai_huruf)
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                            {{ $nilai->nilai_huruf }}
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-500">
                                            -
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-slate-500 dark:text-slate-400">
                                    Belum ada mahasiswa pada kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 p-6 dark:border-slate-800">
                <button type="submit"
                        class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-60"
                        @disabled(! $gradeInputOpen)>
                    Simpan Nilai
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
