@extends('layouts.superadmin')

@section('title', 'Data Mata Kuliah')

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
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Data Mata Kuliah</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Kelola mata kuliah berdasarkan program studi, kode MK, nama MK, dan jumlah SKS.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Mata Kuliah</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $mataKuliahs->total() }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Program Studi Tersedia</p>
            <h2 class="mt-2 text-3xl font-extrabold text-blue-600">{{ $programStudis->count() }}</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="mb-4 text-lg font-bold text-slate-800 dark:text-white">Tambah Mata Kuliah</h2>

            <form method="POST" action="{{ route('superadmin.mata-kuliah.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Program Studi</label>
                    <select
                        name="program_studi_id"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                        <option value="">Pilih Program Studi</option>
                        @foreach($programStudis as $prodi)
                            <option value="{{ $prodi->id }}" @selected(old('program_studi_id') == $prodi->id)>
                                {{ $prodi->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                    @error('program_studi_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Kode Mata Kuliah</label>
                    <input
                        type="text"
                        name="kode_mk"
                        value="{{ old('kode_mk') }}"
                        placeholder="Contoh: MK001"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                    @error('kode_mk')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Mata Kuliah</label>
                    <input
                        type="text"
                        name="nama_mk"
                        value="{{ old('nama_mk') }}"
                        placeholder="Contoh: Pemrograman Web"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                    @error('nama_mk')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jumlah SKS</label>
                    <input
                        type="number"
                        name="sks"
                        value="{{ old('sks') }}"
                        min="1"
                        max="6"
                        placeholder="Contoh: 3"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                    @error('sks')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-600 py-3 font-semibold text-white transition hover:bg-blue-700"
                >
                    Simpan Mata Kuliah
                </button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 xl:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Mata Kuliah</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Cari dan kelola data mata kuliah.</p>
                </div>

                <form method="GET" action="{{ route('superadmin.mata-kuliah.index') }}" class="flex flex-col gap-3 sm:flex-row">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari kode / nama MK..."
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 sm:w-56 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >

                    <select
                        name="archived"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-800 sm:w-44 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                        <option value="0" @selected(!request()->boolean('archived'))>Data Aktif</option>
                        <option value="1" @selected(request()->boolean('archived'))>Data Terarsip</option>
                    </select>

                    <button
                        type="submit"
                        class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700"
                    >
                        Filter
                    </button>

                    @if(request('search') || request()->boolean('archived'))
                        <a
                            href="{{ route('superadmin.mata-kuliah.index') }}"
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
                            <th class="py-3">Mata Kuliah</th>
                            <th class="py-3">Kode MK</th>
                            <th class="py-3">Program Studi</th>
                            <th class="py-3">SKS</th>
                            <th class="py-3">Status Data</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mataKuliahs as $mataKuliah)
                            <tr class="border-b border-slate-100 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/60">
                                <td class="py-3">{{ $mataKuliahs->firstItem() + $loop->index }}</td>
                                <td class="py-3">
                                    <div class="font-semibold text-slate-800 dark:text-white">{{ $mataKuliah->nama_mk }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        Dibuat {{ $mataKuliah->created_at->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {{ $mataKuliah->kode_mk }}
                                    </span>
                                </td>
                                <td class="py-3">{{ $mataKuliah->programStudi->nama_prodi ?? '-' }}</td>
                                <td class="py-3">
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        {{ $mataKuliah->sks }} SKS
                                    </span>
                                </td>
                                <td class="py-3">
                                    @if($mataKuliah->trashed())
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Terarsip
                                        </span>
                                    @else
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div class="flex justify-end gap-2">
                                        @if($mataKuliah->trashed())
                                            <form method="POST" action="{{ route('superadmin.mata-kuliah.restore', $mataKuliah->id) }}">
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
                                                onclick="document.getElementById('edit-modal-{{ $mataKuliah->id }}').classList.remove('hidden')"
                                                class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-200"
                                            >
                                                Edit
                                            </button>

                                            <button
                                                type="button"
                                                onclick="document.getElementById('delete-modal-{{ $mataKuliah->id }}').classList.remove('hidden')"
                                                class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-200"
                                            >
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            @unless($mataKuliah->trashed())
                            <div
                                id="edit-modal-{{ $mataKuliah->id }}"
                                class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                            >
                                <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-slate-900">
                                    <div class="mb-5 flex items-center justify-between">
                                        <div>
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Edit Mata Kuliah</h3>
                                            <p class="text-sm text-slate-500 dark:text-slate-400">Perbarui data mata kuliah.</p>
                                        </div>

                                        <button
                                            type="button"
                                            onclick="document.getElementById('edit-modal-{{ $mataKuliah->id }}').classList.add('hidden')"
                                            class="text-slate-400 transition hover:text-red-500"
                                        >
                                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <form method="POST" action="{{ route('superadmin.mata-kuliah.update', $mataKuliah) }}" class="space-y-4">
                                        @csrf
                                        @method('PUT')

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Program Studi</label>
                                            <select
                                                name="program_studi_id"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                                @foreach($programStudis as $prodi)
                                                    <option value="{{ $prodi->id }}" @selected($mataKuliah->program_studi_id == $prodi->id)>
                                                        {{ $prodi->nama_prodi }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Kode Mata Kuliah</label>
                                            <input
                                                type="text"
                                                name="kode_mk"
                                                value="{{ $mataKuliah->kode_mk }}"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                        </div>

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Mata Kuliah</label>
                                            <input
                                                type="text"
                                                name="nama_mk"
                                                value="{{ $mataKuliah->nama_mk }}"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                        </div>

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Jumlah SKS</label>
                                            <input
                                                type="number"
                                                name="sks"
                                                value="{{ $mataKuliah->sks }}"
                                                min="1"
                                                max="6"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                        </div>

                                        <div class="flex justify-end gap-2 pt-3">
                                            <button
                                                type="button"
                                                onclick="document.getElementById('edit-modal-{{ $mataKuliah->id }}').classList.add('hidden')"
                                                class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                            >
                                                Batal
                                            </button>
                                            <button
                                                type="submit"
                                                class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700"
                                            >
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div
                                id="delete-modal-{{ $mataKuliah->id }}"
                                class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                            >
                                <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-slate-900">
                                    <div class="flex items-start gap-4">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-100 text-red-700">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v6m4-6v6M4 7h16m-4 0-.35-1.403A2 2 0 0 0 13.71 4h-3.42a2 2 0 0 0-1.94 1.597L8 7m1 0v11a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V7"/>
                                            </svg>
                                        </div>

                                        <div class="flex-1">
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Hapus Mata Kuliah?</h3>
                                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                                                Data mata kuliah
                                                <span class="font-semibold text-slate-800 dark:text-white">{{ $mataKuliah->nama_mk }}</span>
                                                hanya akan dihapus jika belum pernah dipakai pada kelas kuliah. Jika sudah terhubung, sistem akan menolak penghapusan untuk menjaga riwayat akademik.
                                            </p>
                                        </div>
                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('superadmin.mata-kuliah.destroy', $mataKuliah) }}"
                                        class="mt-6 flex justify-end gap-2"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            onclick="document.getElementById('delete-modal-{{ $mataKuliah->id }}').classList.add('hidden')"
                                            class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                        >
                                            Batal
                                        </button>
                                        <button
                                            type="submit"
                                            class="rounded-xl bg-red-600 px-4 py-2 font-semibold text-white transition hover:bg-red-700"
                                        >
                                            Ya, Lanjutkan
                                        </button>
                                    </form>
                                </div>
                            </div>
                            @endunless
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-300">
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.75 5.75A2.75 2.75 0 0 1 7.5 3h10.75v15.25A2.75 2.75 0 0 0 15.5 21H7.75A2.75 2.75 0 0 1 5 18.25V5.75m0 0A2.75 2.75 0 0 0 2.25 8.5v8.75A3.75 3.75 0 0 0 6 21"/>
                                            </svg>
                                        </div>
                                        <p class="font-semibold text-slate-700 dark:text-slate-200">{{ $archived ? 'Belum ada mata kuliah terarsip' : 'Belum ada mata kuliah' }}</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            {{ $archived ? 'Data yang pernah diarsipkan akan tampil di sini.' : 'Tambahkan mata kuliah pertama melalui form di sebelah kiri.' }}
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $mataKuliahs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
