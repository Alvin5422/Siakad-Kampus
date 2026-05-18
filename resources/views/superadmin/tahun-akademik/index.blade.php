@extends('layouts.superadmin')

@section('title', 'Tahun Akademik')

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

    @if($errors->has('tahun_akademik'))
        <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            {{ $errors->first('tahun_akademik') }}
        </div>
    @endif

    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Tahun Akademik</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">
            Kelola periode akademik aktif untuk KRS, jadwal, dan proses perkuliahan.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Tahun Akademik</p>
            <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-white">{{ $total }}</h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Periode Aktif</p>
            <h2 class="mt-2 text-2xl font-extrabold text-emerald-600">
                {{ $aktif ? $aktif->nama . ' - ' . ucfirst($aktif->semester) : 'Belum Ada' }}
            </h2>
            @if($aktif?->tanggal_mulai && $aktif?->tanggal_selesai)
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    {{ \Illuminate\Support\Carbon::parse($aktif->tanggal_mulai)->format('d M Y') }} sampai
                    {{ \Illuminate\Support\Carbon::parse($aktif->tanggal_selesai)->format('d M Y') }}
                </p>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
            <h2 class="mb-4 text-lg font-bold text-slate-800 dark:text-white">Tambah Tahun Akademik</h2>

            <form method="POST" action="{{ route('superadmin.tahun-akademik.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Tahun Akademik</label>
                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Contoh: 2025/2026"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                    @error('nama')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Semester</label>
                    <select
                        name="semester"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                        <option value="">Pilih Semester</option>
                        <option value="ganjil" @selected(old('semester') == 'ganjil')>Ganjil</option>
                        <option value="genap" @selected(old('semester') == 'genap')>Genap</option>
                        <option value="pendek" @selected(old('semester') == 'pendek')>Pendek</option>
                    </select>
                    @error('semester')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Mulai</label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        value="{{ old('tanggal_mulai') }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                    @error('tanggal_mulai')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Selesai</label>
                    <input
                        type="date"
                        name="tanggal_selesai"
                        value="{{ old('tanggal_selesai') }}"
                        class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                    >
                    @error('tanggal_selesai')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl border border-blue-100 bg-blue-50 p-4 dark:border-blue-900 dark:bg-blue-950/30">
                    <p class="text-sm text-blue-700 dark:text-blue-300">
                        Data baru tidak langsung aktif. Gunakan tombol <strong>Aktifkan</strong> pada tabel setelah data dibuat.
                    </p>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-600 py-3 font-semibold text-white transition hover:bg-blue-700"
                >
                    Simpan Tahun Akademik
                </button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 xl:col-span-2 dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Tahun Akademik</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Atur periode akademik dan semester aktif.</p>
                </div>

                <form method="GET" action="{{ route('superadmin.tahun-akademik.index') }}" class="flex flex-col gap-3 sm:flex-row">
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

                    @if(request()->boolean('archived'))
                        <a
                            href="{{ route('superadmin.tahun-akademik.index') }}"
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
                            <th class="py-3">Tahun Akademik</th>
                            <th class="py-3">Semester</th>
                            <th class="py-3">Periode</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Status Data</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tahunAkademiks as $tahunAkademik)
                            <tr class="border-b border-slate-100 transition hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/60">
                                <td class="py-3">{{ $tahunAkademiks->firstItem() + $loop->index }}</td>
                                <td class="py-3">
                                    <div class="font-semibold text-slate-800 dark:text-white">{{ $tahunAkademik->nama }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        Dibuat {{ $tahunAkademik->created_at->format('d M Y') }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                        @if($tahunAkademik->semester === 'ganjil')
                                            bg-blue-100 text-blue-700
                                        @elseif($tahunAkademik->semester === 'genap')
                                            bg-emerald-100 text-emerald-700
                                        @else
                                            bg-amber-100 text-amber-700
                                        @endif">
                                        {{ ucfirst($tahunAkademik->semester) }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="text-sm text-slate-700 dark:text-slate-200">
                                        {{ $tahunAkademik->tanggal_mulai ? \Illuminate\Support\Carbon::parse($tahunAkademik->tanggal_mulai)->format('d M Y') : '-' }}
                                    </div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        s/d {{ $tahunAkademik->tanggal_selesai ? \Illuminate\Support\Carbon::parse($tahunAkademik->tanggal_selesai)->format('d M Y') : '-' }}
                                    </div>
                                </td>
                                <td class="py-3">
                                    @if($tahunAkademik->is_active)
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
                                    @if($tahunAkademik->trashed())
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
                                    <div class="flex flex-wrap justify-end gap-2">
                                        @if($tahunAkademik->trashed())
                                            <form
                                                method="POST"
                                                action="{{ route('superadmin.tahun-akademik.restore', $tahunAkademik->id) }}"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-200"
                                                >
                                                    Pulihkan
                                                </button>
                                            </form>
                                        @elseif(! $tahunAkademik->is_active)
                                            <form
                                                method="POST"
                                                action="{{ route('superadmin.tahun-akademik.activate', $tahunAkademik) }}"
                                            >
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-200"
                                                >
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @endif

                                        <button
                                            type="button"
                                            onclick="document.getElementById('edit-modal-{{ $tahunAkademik->id }}').classList.remove('hidden')"
                                            class="rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-200"
                                        >
                                            Edit
                                        </button>

                                        <button
                                            type="button"
                                            onclick="document.getElementById('delete-modal-{{ $tahunAkademik->id }}').classList.remove('hidden')"
                                            class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-200"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            @unless($tahunAkademik->trashed())
                            <div
                                id="edit-modal-{{ $tahunAkademik->id }}"
                                class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                            >
                                <div class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-2xl dark:border-slate-800 dark:bg-slate-900">
                                    <div class="mb-5 flex items-center justify-between">
                                        <div>
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Edit Tahun Akademik</h3>
                                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                                Perbarui nama tahun akademik dan semester.
                                            </p>
                                        </div>

                                        <button
                                            type="button"
                                            onclick="document.getElementById('edit-modal-{{ $tahunAkademik->id }}').classList.add('hidden')"
                                            class="text-slate-400 transition hover:text-red-500"
                                        >
                                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <form method="POST" action="{{ route('superadmin.tahun-akademik.update', $tahunAkademik) }}" class="space-y-4">
                                        @csrf
                                        @method('PUT')

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Nama Tahun Akademik</label>
                                            <input
                                                type="text"
                                                name="nama"
                                                value="{{ $tahunAkademik->nama }}"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                        </div>

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Semester</label>
                                            <select
                                                name="semester"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                                <option value="ganjil" @selected($tahunAkademik->semester == 'ganjil')>Ganjil</option>
                                                <option value="genap" @selected($tahunAkademik->semester == 'genap')>Genap</option>
                                                <option value="pendek" @selected($tahunAkademik->semester == 'pendek')>Pendek</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Mulai</label>
                                            <input
                                                type="date"
                                                name="tanggal_mulai"
                                                value="{{ $tahunAkademik->tanggal_mulai ? \Illuminate\Support\Carbon::parse($tahunAkademik->tanggal_mulai)->format('Y-m-d') : '' }}"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                        </div>

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Selesai</label>
                                            <input
                                                type="date"
                                                name="tanggal_selesai"
                                                value="{{ $tahunAkademik->tanggal_selesai ? \Illuminate\Support\Carbon::parse($tahunAkademik->tanggal_selesai)->format('Y-m-d') : '' }}"
                                                class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                                            >
                                        </div>

                                        <div class="flex justify-end gap-2 pt-3">
                                            <button
                                                type="button"
                                                onclick="document.getElementById('edit-modal-{{ $tahunAkademik->id }}').classList.add('hidden')"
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
                                id="delete-modal-{{ $tahunAkademik->id }}"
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
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Hapus Tahun Akademik?</h3>
                                            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                                                Data
                                                <span class="font-semibold text-slate-800 dark:text-white">
                                                    {{ $tahunAkademik->nama }} - {{ ucfirst($tahunAkademik->semester) }}
                                                </span>
                                                hanya bisa dihapus permanen jika belum aktif dan belum dipakai pada KRS atau kelas kuliah.
                                            </p>

                                            <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-200">
                                                Jika periode ini sudah dipakai, sistem akan menolak penghapusan untuk menjaga integritas data akademik.
                                            </div>
                                        </div>
                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('superadmin.tahun-akademik.destroy', $tahunAkademik) }}"
                                        class="mt-6 flex justify-end gap-2"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            onclick="document.getElementById('delete-modal-{{ $tahunAkademik->id }}').classList.add('hidden')"
                                            class="rounded-xl bg-slate-100 px-4 py-2 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                        >
                                            Batal
                                        </button>
                                        <button
                                            type="submit"
                                            class="rounded-xl bg-red-600 px-4 py-2 font-semibold text-white transition hover:bg-red-700"
                                        >
                                            Ya, Coba Hapus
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
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 4.75A2.75 2.75 0 0 1 9.5 2h7.75v16.5H9.5a2.75 2.75 0 0 0-2.75 2.75V4.75Zm0 0A2.75 2.75 0 0 0 4 7.5v11A3.5 3.5 0 0 0 7.5 22H17"/>
                                            </svg>
                                        </div>
                                        <p class="font-semibold text-slate-700 dark:text-slate-200">{{ $archived ? 'Belum ada tahun akademik terarsip' : 'Belum ada tahun akademik' }}</p>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            {{ $archived ? 'Data periode yang dihapus lunak akan tampil di sini.' : 'Tambahkan periode akademik pertama melalui form di sebelah kiri.' }}
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $tahunAkademiks->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
