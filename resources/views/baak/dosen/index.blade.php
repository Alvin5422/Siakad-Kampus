@extends('layouts.baak')

@section('title', 'Data Dosen BAAK')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="rounded-2xl bg-gradient-to-r from-emerald-950 via-emerald-800 to-amber-500 p-6 text-white shadow-sm">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

        <div>
            <p class="text-sm text-emerald-100">BAAK Panel</p>

            <h1 class="text-3xl font-bold mt-2">
                DATA DOSEN
            </h1>

            <p class="text-emerald-50 mt-2">
                Lihat dan pantau data dosen berdasarkan NIDN, nama, program studi, email, dan status.
            </p>
        </div>

        <div class="bg-white/10 border border-white/20 rounded-2xl px-5 py-4 text-center">
            <p class="text-xs uppercase tracking-wider text-emerald-100">
                TOTAL DATA
            </p>

            <p class="text-2xl font-bold mt-1">
                {{ $dosens->total() }}
            </p>
        </div>

    </div>
</section>
        {{-- Filter --}}
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-sm">

        <form method="GET" action="{{ route('baak.dosen.index') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Cari Dosen
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau NIDN..."
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
            </div>

            <div>
                <label class="text-sm font-semibold text-slate-700 dark:text-slate-300">
                    Status Akun
                </label>

                <select
                    name="status"
                    class="mt-2 w-full rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                >
                    <option value="">Semua Status</option>
                    <option value="1" {{ $status === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $status === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold transition">
                    Filter
                </button>

                <a href="{{ route('baak.dosen.index') }}"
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
                        <th class="py-3 px-3">Dosen</th>
                        <th class="py-3 px-3">NIDN</th>
                        <th class="py-3 px-3">Program Studi</th>
                        <th class="py-3 px-3">Email</th>
                        <th class="py-3 px-3 text-center">Status Akun</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($dosens as $item)
                        <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition">
                            <td class="py-4 px-3 text-slate-500 dark:text-slate-400">
                                {{ $loop->iteration + ($dosens->currentPage() - 1) * $dosens->perPage() }}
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
                                {{ $item->nidn ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $item->programStudi->nama_prodi ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-slate-600 dark:text-slate-300">
                                {{ $item->user->email ?? '-' }}
                            </td>

                            <td class="py-4 px-3 text-center">
                                @if(optional($item->user)->is_active)
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-500 dark:text-slate-400">
                                Data dosen tidak ditemukan. Bahkan tabel ikut menunduk kecewa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $dosens->links() }}
        </div>

    </section>

</div>
@endsection