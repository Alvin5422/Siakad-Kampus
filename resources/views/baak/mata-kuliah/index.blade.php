@extends('layouts.baak')

@section('title', 'Mata Kuliah BAAK')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="rounded-2xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-sm">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

            <div>
                <p class="text-sm text-emerald-100">
                    BAAK Panel
                </p>

                <h1 class="text-3xl font-bold mt-2">
                    Data Mata Kuliah
                </h1>

                <p class="text-emerald-50 mt-2 max-w-2xl">
                    Pantau daftar mata kuliah berdasarkan kode, nama,
                    program studi, dan jumlah SKS.
                </p>
            </div>

            <div class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-center">
                <p class="text-xs uppercase tracking-wider text-emerald-100">
                    Total Mata Kuliah
                </p>

                <p class="text-2xl font-bold mt-1">
                    {{ $mataKuliahs->total() }}
                </p>
            </div>

        </div>

    </section>
        {{-- Filter --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

        <form method="GET" action="{{ route('baak.mata-kuliah.index') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Cari Mata Kuliah
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari kode atau nama mata kuliah..."
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Program Studi
                </label>

                <select
                    name="program_studi_id"
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
                    <option value="">Semua Prodi</option>

                    @foreach($programStudis as $prodi)
                        <option value="{{ $prodi->id }}"
                            {{ (string) $programStudiId === (string) $prodi->id ? 'selected' : '' }}>
                            {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition">
                    Filter
                </button>

                <a href="{{ route('baak.mata-kuliah.index') }}"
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
                        <th class="py-3 px-3">Kode MK</th>
                        <th class="py-3 px-3">Mata Kuliah</th>
                        <th class="py-3 px-3">Program Studi</th>
                        <th class="py-3 px-3 text-center">SKS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mataKuliahs as $item)
                        <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                            <td class="py-4 px-3 text-slate-500 dark:text-slate-400">
                                {{ $loop->iteration + ($mataKuliahs->currentPage() - 1) * $mataKuliahs->perPage() }}
                            </td>

                            <td class="py-4 px-3">
                                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                    {{ $item->kode_mk }}
                                </span>
                            </td>

                            <td class="py-4 px-3">
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $item->nama_mk }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    ID: {{ $item->id }}
                                </p>
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $item->programStudi->nama_prodi ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-center">
                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                    {{ $item->sks }} SKS
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-500 dark:text-slate-400">
                                Data mata kuliah tidak ditemukan. Kurikulum ikut menghilang, luar biasa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $mataKuliahs->links() }}
        </div>

    </section>

</div>
@endsection