@extends('layouts.baak')

@section('title', 'Data Mahasiswa BAAK')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="rounded-2xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <p class="text-sm text-emerald-100">BAAK Panel</p>

                <h1 class="text-3xl font-bold mt-2">
                    Data Mahasiswa
                </h1>

                <p class="text-emerald-50 mt-2">
                    Lihat dan pantau data mahasiswa berdasarkan NIM, nama, program studi, angkatan, dan status.
                </p>
            </div>

            <div class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-center">
                <p class="text-xs uppercase tracking-wider text-emerald-100">
                    Total Data
                </p>

                <p class="text-2xl font-bold mt-1">
                    {{ $mahasiswas->total() }}
                </p>
            </div>
        </div>
    </section>
        {{-- Filter --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">
        <form method="GET" action="{{ route('baak.mahasiswa.index') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Cari Mahasiswa
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau NIM..."
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Status
                </label>

                <select
                    name="status"
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="cuti" {{ $status === 'cuti' ? 'selected' : '' }}>Cuti</option>
                    <option value="lulus" {{ $status === 'lulus' ? 'selected' : '' }}>Lulus</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition">
                    Filter
                </button>

                <a href="{{ route('baak.mahasiswa.index') }}"
                   class="px-5 py-3 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold transition">
                    Reset
                </a>
            </div>

        </form>
    </section>
        {{-- Table --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-sm">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-left text-slate-500 dark:text-slate-400">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Mahasiswa</th>
                        <th class="py-3 px-3">NIM</th>
                        <th class="py-3 px-3">Program Studi</th>
                        <th class="py-3 px-3">Angkatan</th>
                        <th class="py-3 px-3 text-center">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mahasiswas as $item)
                        <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                            <td class="py-4 px-3 text-slate-500 dark:text-slate-400">
                                {{ $loop->iteration + ($mahasiswas->currentPage() - 1) * $mahasiswas->perPage() }}
                            </td>

                            <td class="py-4 px-3">
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $item->nama }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    ID: {{ $item->id }}
                                </p>
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $item->nim }}
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $item->programStudi->nama_prodi ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $item->angkatan ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-center">
                                @if($item->status === 'aktif')
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                        Aktif
                                    </span>
                                @elseif($item->status === 'cuti')
                                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-semibold">
                                        Cuti
                                    </span>
                                @elseif($item->status === 'lulus')
                                    <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                        Lulus
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                                        {{ ucfirst($item->status ?? '-') }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-500 dark:text-slate-400">
                                Data mahasiswa tidak ditemukan. Bahkan database pun ikut diam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $mahasiswas->links() }}
        </div>

    </section>

</div>
@endsection