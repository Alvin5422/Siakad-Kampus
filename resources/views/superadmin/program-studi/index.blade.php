@extends('layouts.superadmin')

@section('title', 'Program Studi')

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

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Data Program Studi</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Kelola master program studi kampus dengan aman tanpa merusak data akademik yang sudah terhubung.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Total Program Studi</p>
                    <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $totalProdi }}</h2>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.75 12 5l9 5.75M5 9.5V19h14V9.5M9 19v-5h6v5"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Jenjang Terbanyak</p>
                    <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $jenjangTerbanyak->jenjang ?? '-' }}</h2>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-100 text-amber-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v10m0 0 4-4m-4 4-4-4M5 19h14"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Ditambahkan Hari Ini</p>
                    <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $prodiHariIni }}</h2>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-100 text-blue-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.9 5.6L19.5 10l-5.6 1.9L12 17.5l-1.9-5.6L4.5 10l5.6-1.4L12 3Z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="mb-4 text-lg font-bold text-slate-800 dark:text-white">Tambah Program Studi</h2>

            <form method="POST" action="{{ route('superadmin.program-studi.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Kode Prodi</label>
                    <input
                        type="text"
                        name="kode_prodi"
                        value="{{ old('kode_prodi') }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                    @error('kode_prodi')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Prodi</label>
                    <input
                        type="text"
                        name="nama_prodi"
                        value="{{ old('nama_prodi') }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                    @error('nama_prodi')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jenjang</label>
                    <select
                        name="jenjang"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                        <option value="">Pilih Jenjang</option>
                        @foreach(['D3', 'D4', 'S1', 'S2', 'S3'] as $jenjang)
                            <option value="{{ $jenjang }}" @selected(old('jenjang') === $jenjang)>{{ $jenjang }}</option>
                        @endforeach
                    </select>
                    @error('jenjang')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full rounded-xl bg-blue-600 py-3 font-semibold text-white transition hover:bg-blue-700">
                    Simpan Program Studi
                </button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 xl:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Program Studi</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Cari dan kelola data program studi.</p>
                </div>

                <form method="GET" action="{{ route('superadmin.program-studi.index') }}" class="flex flex-col gap-3 sm:flex-row">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari program studi..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 sm:w-56 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >

                    <select
                        name="jenjang"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 sm:w-40 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                        <option value="">Semua Jenjang</option>
                        @foreach(['D3', 'D4', 'S1', 'S2', 'S3'] as $jenjang)
                            <option value="{{ $jenjang }}" @selected(request('jenjang') === $jenjang)>{{ $jenjang }}</option>
                        @endforeach
                    </select>

                    <select
                        name="archived"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 sm:w-44 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                        <option value="0" @selected(!request()->boolean('archived'))>Data Aktif</option>
                        <option value="1" @selected(request()->boolean('archived'))>Data Terarsip</option>
                    </select>

                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                        Filter
                    </button>

                    @if(request('search') || request('jenjang') || request()->boolean('archived'))
                        <a
                            href="{{ route('superadmin.program-studi.index') }}"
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
                            <th class="py-3">No</th>
                            <th class="py-3">Kode</th>
                            <th class="py-3">Nama</th>
                            <th class="py-3">Jenjang</th>
                            <th class="py-3">Status Data</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($programStudis as $item)
                            <tr class="border-b border-slate-100 dark:border-slate-800">
                                <td class="py-3">{{ $programStudis->firstItem() + $loop->index }}</td>
                                <td class="py-3">{{ $item->kode_prodi }}</td>
                                <td class="py-3 text-slate-700 dark:text-slate-200">{{ $item->nama_prodi }}</td>
                                <td class="py-3">{{ $item->jenjang }}</td>
                                <td class="py-3">
                                    @if($item->trashed())
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Terarsip
                                        </span>
                                    @elseif($item->is_active)
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div class="flex justify-end gap-2">
                                        @if($item->trashed())
                                            <form method="POST" action="{{ route('superadmin.program-studi.restore', $item->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-200"
                                                >
                                                    Pulihkan
                                                </button>
                                            </form>
                                        @else
                                            <button
                                                type="button"
                                                onclick="document.getElementById('edit-modal-{{ $item->id }}').classList.remove('hidden')"
                                                class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-200"
                                            >
                                                Edit
                                            </button>

                                            <form
                                                method="POST"
                                                action="{{ route('superadmin.program-studi.destroy', $item) }}"
                                                onsubmit="return confirm('Program studi yang sudah terhubung akan dinonaktifkan, bukan dihapus. Lanjutkan aksi ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-200"
                                                >
                                                    Nonaktifkan / Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            @unless($item->trashed())
                            <tr>
                                <td colspan="6" class="p-0">
                                    <div
                                        id="edit-modal-{{ $item->id }}"
                                        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                                    >
                                        <div class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                                            <div class="mb-4 flex items-center justify-between">
                                                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Edit Program Studi</h3>

                                                <button
                                                    type="button"
                                                    onclick="document.getElementById('edit-modal-{{ $item->id }}').classList.add('hidden')"
                                                    class="text-slate-400 transition hover:text-red-500"
                                                >
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            <form method="POST" action="{{ route('superadmin.program-studi.update', $item) }}" class="space-y-4">
                                                @csrf
                                                @method('PUT')

                                                <input
                                                    type="text"
                                                    name="kode_prodi"
                                                    value="{{ $item->kode_prodi }}"
                                                    class="w-full rounded-xl border border-slate-300 bg-white dark:border-slate-700 dark:bg-slate-800"
                                                >

                                                <input
                                                    type="text"
                                                    name="nama_prodi"
                                                    value="{{ $item->nama_prodi }}"
                                                    class="w-full rounded-xl border border-slate-300 bg-white dark:border-slate-700 dark:bg-slate-800"
                                                >

                                                <select
                                                    name="jenjang"
                                                    class="w-full rounded-xl border border-slate-300 bg-white dark:border-slate-700 dark:bg-slate-800"
                                                >
                                                    @foreach(['D3', 'D4', 'S1', 'S2', 'S3'] as $jenjang)
                                                        <option value="{{ $jenjang }}" @selected($item->jenjang === $jenjang)>{{ $jenjang }}</option>
                                                    @endforeach
                                                </select>

                                                <div class="flex justify-end gap-2">
                                                    <button
                                                        type="button"
                                                        onclick="document.getElementById('edit-modal-{{ $item->id }}').classList.add('hidden')"
                                                        class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                                    >
                                                        Batal
                                                    </button>

                                                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-white">
                                                        Simpan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endunless
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-500 dark:text-slate-400">
                                    {{ $archived ? 'Belum ada program studi terarsip.' : 'Belum ada data program studi.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $programStudis->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
