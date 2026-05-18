@extends('layouts.baak')

@section('title', 'Program Studi BAAK')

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
                    Data Program Studi
                </h1>

                <p class="text-emerald-50 mt-2 max-w-2xl">
                    Pantau dan kelola daftar program studi berdasarkan kode,
                    nama, dan jenjang pendidikan.
                </p>
            </div>

            <div class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-center">
                <p class="text-xs uppercase tracking-wider text-emerald-100">
                    Total Prodi
                </p>

                <p class="text-2xl font-bold mt-1">
                    {{ $programStudis->total() }}
                </p>
            </div>

        </div>

    </section>
        {{-- Filter --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

        <form method="GET" action="{{ route('baak.program-studi.index') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Cari Program Studi
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari kode atau nama prodi..."
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Jenjang
                </label>

                <select
                    name="jenjang"
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
                    <option value="">Semua Jenjang</option>
                    <option value="D3" {{ $jenjang === 'D3' ? 'selected' : '' }}>D3</option>
                    <option value="D4" {{ $jenjang === 'D4' ? 'selected' : '' }}>D4</option>
                    <option value="S1" {{ $jenjang === 'S1' ? 'selected' : '' }}>S1</option>
                    <option value="S2" {{ $jenjang === 'S2' ? 'selected' : '' }}>S2</option>
                    <option value="S3" {{ $jenjang === 'S3' ? 'selected' : '' }}>S3</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition">
                    Filter
                </button>

                <a href="{{ route('baak.program-studi.index') }}"
                   class="px-5 py-3 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold transition">
                    Reset
                </a>
            </div>

        </form>

    </section>
        {{-- Table --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-sm">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-left text-slate-500 dark:text-slate-400">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Kode Prodi</th>
                        <th class="py-3 px-3">Nama Program Studi</th>
                        <th class="py-3 px-3 text-center">Jenjang</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($programStudis as $item)
                        <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                            <td class="py-4 px-3 text-slate-500 dark:text-slate-400">
                                {{ $loop->iteration + ($programStudis->currentPage() - 1) * $programStudis->perPage() }}
                            </td>

                            <td class="py-4 px-3">
                                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                    {{ $item->kode_prodi }}
                                </span>
                            </td>

                            <td class="py-4 px-3">
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $item->nama_prodi }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    ID: {{ $item->id }}
                                </p>
                            </td>

                            <td class="py-4 px-3 text-center">
                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-semibold">
                                    {{ $item->jenjang }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-slate-500 dark:text-slate-400">
                                Data program studi tidak ditemukan. Bahkan struktur akademik ikut bengong.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $programStudis->links() }}
        </div>

    </section>

</div>
@endsection