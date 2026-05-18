@extends('layouts.baak')

@section('title', 'KHS BAAK')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="rounded-2xl bg-gradient-to-r from-blue-900 via-indigo-800 to-cyan-600 p-6 text-white shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-sm text-blue-100">BAAK Panel</p>
                <h1 class="text-3xl font-bold mt-2">Kartu Hasil Studi</h1>
                <p class="text-blue-100 mt-2">
                    Lihat rekap nilai mahasiswa per semester dan cetak PDF resmi.
                </p>
            </div>

            <div class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-center">
                <p class="text-xs uppercase tracking-wider text-blue-100">Data Semester</p>
                <p class="text-2xl font-bold mt-1">{{ $details->count() }}</p>
            </div>
        </div>
    </section>

    {{-- Filter --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <form method="GET" action="{{ route('baak.khs.index') }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Mahasiswa
                </label>

                <select name="mahasiswa_id"
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    <option value="">-- Pilih Mahasiswa --</option>

                    @foreach($mahasiswas as $mhs)
                        <option value="{{ $mhs->id }}"
                            {{ $selectedMahasiswa == $mhs->id ? 'selected' : '' }}>
                            {{ $mhs->nim }} - {{ $mhs->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Tahun Akademik
                </label>

                <select name="tahun_akademik_id"
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                    <option value="">-- Pilih Semester --</option>

                    @foreach($tahunAkademiks as $ta)
                        <option value="{{ $ta->id }}"
                            {{ $selectedTahun == $ta->id ? 'selected' : '' }}>
                            {{ $ta->nama }} - {{ ucfirst($ta->semester) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                    Tampilkan
                </button>

                @if($selectedMahasiswa && $selectedTahun)
                <a href="{{ route('baak.khs.print', [
                    'mahasiswa_id' => $selectedMahasiswa,
                    'tahun_akademik_id' => $selectedTahun
                ]) }}"
                   target="_blank"
                   class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">
                    PDF
                </a>
                @endif
            </div>

        </form>
    </section>

    {{-- Identitas --}}
    @if($mahasiswa)
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div>
                <p><span class="font-semibold">Nama:</span> {{ $mahasiswa->nama }}</p>
                <p><span class="font-semibold">NIM:</span> {{ $mahasiswa->nim }}</p>
            </div>

            <div>
                <p><span class="font-semibold">Program Studi:</span> {{ $mahasiswa->programStudi->nama_prodi ?? '-' }}</p>
                <p><span class="font-semibold">Semester:</span> {{ $tahunAkademik->nama ?? '-' }} - {{ ucfirst($tahunAkademik->semester ?? '-') }}</p>
            </div>
        </div>
    </section>
    @endif

    {{-- Tabel Nilai --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[800px]">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-left">
                        <th class="py-3">No</th>
                        <th class="py-3">Kode</th>
                        <th class="py-3">Mata Kuliah</th>
                        <th class="py-3 text-center">SKS</th>
                        <th class="py-3 text-center">Akhir</th>
                        <th class="py-3 text-center">Huruf</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($details as $i => $row)
                    <tr class="border-b border-slate-100 dark:border-slate-800">
                        <td class="py-3">{{ $i + 1 }}</td>
                        <td class="py-3">
                            {{ $row->kelasKuliah->mataKuliah->kode_mk ?? '-' }}
                        </td>
                        <td class="py-3">
                            {{ $row->kelasKuliah->mataKuliah->nama_mk ?? '-' }}
                        </td>
                        <td class="py-3 text-center">{{ $row->sks }}</td>
                        <td class="py-3 text-center">{{ $row->nilai->nilai_akhir ?? '-' }}</td>
                        <td class="py-3 text-center">
                            <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                {{ $row->nilai->nilai_huruf ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500">
                            Belum ada data KHS. Akademik kadang menunggu nilai, nilai kadang menunggu takdir.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection