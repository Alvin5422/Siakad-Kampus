@extends('layouts.superadmin')

@section('title', 'Data Dosen')

@section('content')
<div class="space-y-6">

    {{-- Toast --}}
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 3500)"
            x-show="show"
            x-transition
            class="fixed top-6 right-6 z-50 w-full max-w-sm"
        >
            <div class="rounded-2xl bg-white dark:bg-slate-900 border border-emerald-200 dark:border-slate-700 shadow-2xl p-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.312a1 1 0 0 1-1.42-.008l-3.25-3.375a1 1 0 1 1 1.44-1.388l2.54 2.637 6.548-6.598a1 1 0 0 1 1.386.006Z" clip-rule="evenodd" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <h4 class="font-bold text-slate-800 dark:text-white">
                            Berhasil
                        </h4>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            {{ session('success') }}
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="show = false"
                        class="text-slate-400 hover:text-red-500 text-lg"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
            Data Dosen
        </h1>

        <p class="text-sm text-slate-500 dark:text-slate-400">
            Kelola data dosen, akun login, NIDN, dan program studi
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Total Dosen
            </p>

            <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-2">
                {{ $totalDosen }}
            </h2>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Ditambahkan Hari Ini
            </p>

            <h2 class="text-3xl font-extrabold text-blue-600 mt-2">
                {{ $dosenHariIni }}
            </h2>
        </div>

    </div>

    <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm dark:border-blue-900/60 dark:bg-blue-950/30">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-blue-900 dark:text-blue-100">Import Dosen dari Spreadsheet</h2>
                <p class="mt-1 text-sm text-blue-700 dark:text-blue-300">
                    Gunakan header: <code>nama</code>, <code>program_studi_kode</code>, lalu isi <code>nidn</code> atau <code>kode_dosen</code>. Kolom <code>email</code> dan <code>password</code> bersifat opsional.
                </p>
                <div class="mt-3 flex flex-wrap gap-2">
                    <a
                        href="{{ route('superadmin.dosen.template', 'csv') }}"
                        class="rounded-xl bg-white px-3 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100"
                    >
                        Download Template CSV
                    </a>
                    <a
                        href="{{ route('superadmin.dosen.template', 'xlsx') }}"
                        class="rounded-xl bg-white px-3 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100"
                    >
                        Download Template XLSX
                    </a>
                </div>
            </div>

            <form method="POST" action="{{ route('superadmin.dosen.import') }}" enctype="multipart/form-data" class="w-full max-w-2xl space-y-3">
                @csrf

                <div class="grid grid-cols-1 gap-3 md:grid-cols-[1fr_auto]">
                    <input
                        type="file"
                        name="file"
                        accept=".csv,.txt,.xlsx"
                        class="w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white"
                        required
                    >

                    <button
                        type="submit"
                        class="rounded-xl bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700"
                    >
                        Import Dosen
                    </button>
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-blue-800 dark:text-blue-200">
                    <input type="checkbox" name="create_login" value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span>Buat akun login otomatis untuk profil yang belum punya akun</span>
                </label>
            </form>
        </div>
    </div>

    {{-- Content Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Form Tambah --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-4">
                Tambah Profil Dosen
            </h2>

            <form method="POST" action="{{ route('superadmin.dosen.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Nama Dosen
                    </label>

                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >

                    @error('nama')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        NIDN <span class="text-slate-400">(opsional)</span>
                    </label>

                    <input
                        type="text"
                        name="nidn"
                        value="{{ old('nidn') }}"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >

                    @error('nidn')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Kode Dosen Internal <span class="text-slate-400">(isi jika belum punya NIDN)</span>
                    </label>

                    <input
                        type="text"
                        name="kode_dosen"
                        value="{{ old('kode_dosen') }}"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >

                    @error('kode_dosen')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Program Studi
                    </label>

                    <select
                        name="program_studi_id"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >
                        <option value="">Pilih Program Studi</option>

                        @foreach($programStudis as $prodi)
                            <option
                                value="{{ $prodi->id }}"
                                @selected(old('program_studi_id') == $prodi->id)
                            >
                                {{ $prodi->nama_prodi }}
                            </option>
                        @endforeach
                    </select>

                    @error('program_studi_id')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/60">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 dark:text-slate-300">
                        <input type="checkbox" name="create_login" value="1" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500" @checked(old('create_login'))>
                        <span>Sekaligus buat akun login dosen</span>
                    </label>
                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                        Jika tidak dicentang, sistem hanya membuat profil dosen. Akun login bisa dibuat nanti dari daftar dosen.
                    </p>
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Email Login <span class="text-slate-400">(opsional)</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >

                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Password <span class="text-slate-400">(opsional)</span>
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >

                    @error('password')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/60">
                    <h3 class="text-sm font-bold text-slate-800 dark:text-white">Dokumen Pendukung Dosen</h3>
                    <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">Scan KTP</label>
                            <input type="file" name="documents[ktp_scan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">Scan NPWP</label>
                            <input type="file" name="documents[npwp_scan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">Ijazah Terakhir</label>
                            <input type="file" name="documents[ijazah_terakhir]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                        <div>
                            <label class="text-xs font-medium text-slate-600 dark:text-slate-300">Sertifikat Dosen</label>
                            <input type="file" name="documents[sertifikat_dosen]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                        </div>
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                >
                    Simpan Profil Dosen
                </button>

            </form>
        </div>
                {{-- Table --}}
        <div class="xl:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                        Daftar Dosen
                    </h2>

                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Cari dan filter data dosen
                    </p>
                </div>

                <form method="GET" action="{{ route('superadmin.dosen.index') }}" class="flex flex-col sm:flex-row gap-3">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama / NIDN..."
                        class="w-full sm:w-52 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2"
                    >

                    <select
                        name="program_studi_id"
                        class="w-full sm:w-44 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2"
                    >
                        <option value="">Semua Prodi</option>

                        @foreach($programStudis as $prodi)
                            <option
                                value="{{ $prodi->id }}"
                                @selected(request('program_studi_id') == $prodi->id)
                            >
                                {{ $prodi->nama_prodi }}
                            </option>
                        @endforeach
                    </select>

                    <select
                        name="archived"
                        class="w-full sm:w-44 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2"
                    >
                        <option value="0" @selected(!request()->boolean('archived'))>Data Aktif</option>
                        <option value="1" @selected(request()->boolean('archived'))>Data Terarsip</option>
                    </select>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                    >
                        Filter
                    </button>

                    @if(request('search') || request('program_studi_id') || request()->boolean('archived'))
                        <a
                            href="{{ route('superadmin.dosen.index') }}"
                            class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold hover:bg-slate-200 dark:hover:bg-slate-700 transition text-center"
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
                            <th class="py-3">Dosen</th>
                            <th class="py-3">Kode</th>
                            <th class="py-3">NIDN</th>
                            <th class="py-3">Program Studi</th>
                            <th class="py-3">Akun Login</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dosens as $dosen)

                            <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">

                                <td class="py-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="py-3">
                                    <a href="{{ route('directory.dosen.show', $dosen) }}" class="font-semibold text-emerald-700 hover:text-emerald-800 dark:text-emerald-300">
                                        {{ $dosen->nama }}
                                    </a>

                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ $dosen->user->email ?? '-' }}
                                    </div>
                                </td>

                                <td class="py-3">
                                    {{ $dosen->kode_dosen ?? '-' }}
                                </td>

                                <td class="py-3">
                                    {{ $dosen->nidn ?? '-' }}
                                </td>

                                <td class="py-3">
                                    {{ $dosen->programStudi->nama_prodi ?? '-' }}
                                </td>

                                <td class="py-3">
                                    @if($dosen->user)
                                        <div class="font-medium text-slate-700 dark:text-slate-200">
                                            {{ $dosen->user->email }}
                                        </div>
                                        <div class="text-xs text-emerald-600 dark:text-emerald-300">Sudah terhubung</div>
                                    @else
                                        <div class="text-sm text-amber-600 dark:text-amber-300">Belum punya akun</div>
                                    @endif
                                </td>

                                <td class="py-3">
                                    <div class="flex justify-end gap-2">
                                        @if(request()->boolean('archived'))
                                            <form method="POST" action="{{ route('superadmin.dosen.restore', $dosen) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="px-3 py-2 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-semibold hover:bg-emerald-200 transition"
                                                >
                                                    Pulihkan
                                                </button>
                                            </form>
                                        @elseif(! $dosen->user)
                                            <form method="POST" action="{{ route('superadmin.dosen.generate-account', $dosen) }}">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="px-3 py-2 rounded-lg bg-blue-100 text-blue-700 text-xs font-semibold hover:bg-blue-200 transition"
                                                >
                                                    Buat Akun
                                                </button>
                                            </form>
                                        @endif

                                        @unless(request()->boolean('archived'))
                                            <button
                                                type="button"
                                                onclick="document.getElementById('edit-modal-{{ $dosen->id }}').classList.remove('hidden')"
                                                class="px-3 py-2 rounded-lg bg-amber-100 text-amber-700 text-xs font-semibold hover:bg-amber-200 transition"
                                            >
                                                Edit
                                            </button>

                                            <button
                                                type="button"
                                                onclick="document.getElementById('delete-modal-{{ $dosen->id }}').classList.remove('hidden')"
                                                class="px-3 py-2 rounded-lg bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200 transition"
                                            >
                                                Arsipkan
                                            </button>
                                        @endunless

                                    </div>
                                </td>

                            </tr>
                            @unless(request()->boolean('archived'))
                                                        {{-- Modal Edit --}}
                            <div
                                id="edit-modal-{{ $dosen->id }}"
                                class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
                            >
                                <div class="w-full max-w-2xl bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 max-h-[90vh] overflow-y-auto shadow-2xl">

                                    <div class="flex items-center justify-between mb-5">
                                        <div>
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                                                Edit Dosen
                                            </h3>

                                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                                Perbarui data dosen dan akun login
                                            </p>
                                        </div>

                                        <button
                                            type="button"
                                            onclick="document.getElementById('edit-modal-{{ $dosen->id }}').classList.add('hidden')"
                                            class="text-slate-400 hover:text-red-500 text-xl"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                                            </svg>
                                        </button>
                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('superadmin.dosen.update', $dosen) }}"
                                        enctype="multipart/form-data"
                                        class="space-y-4"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Nama Dosen
                                                </label>

                                                <input
                                                    type="text"
                                                    name="nama"
                                                    value="{{ $dosen->nama }}"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    NIDN <span class="text-slate-400">(opsional)</span>
                                                </label>

                                                <input
                                                    type="text"
                                                    name="nidn"
                                                    value="{{ $dosen->nidn }}"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Kode Dosen Internal
                                                </label>

                                                <input
                                                    type="text"
                                                    name="kode_dosen"
                                                    value="{{ $dosen->kode_dosen }}"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Program Studi
                                                </label>

                                                <select
                                                    name="program_studi_id"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                                    @foreach($programStudis as $prodi)
                                                        <option
                                                            value="{{ $prodi->id }}"
                                                            @selected($dosen->program_studi_id == $prodi->id)
                                                        >
                                                            {{ $prodi->nama_prodi }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Email Login
                                                </label>

                                                <input
                                                    type="email"
                                                    name="email"
                                                    value="{{ $dosen->user->email ?? '' }}"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                        </div>

                                        <div>
                                            <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                Password Baru <span class="text-slate-400">(opsional)</span>
                                            </label>

                                            <input
                                                type="password"
                                                name="password"
                                                class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                            >
                                        </div>

                                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/60">
                                            <h4 class="text-sm font-bold text-slate-800 dark:text-white">Dokumen Pendukung</h4>
                                            <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                                                <div>
                                                    <label class="text-xs font-medium text-slate-600 dark:text-slate-300">Scan KTP</label>
                                                    <input type="file" name="documents[ktp_scan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                                </div>
                                                <div>
                                                    <label class="text-xs font-medium text-slate-600 dark:text-slate-300">Scan NPWP</label>
                                                    <input type="file" name="documents[npwp_scan]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                                </div>
                                                <div>
                                                    <label class="text-xs font-medium text-slate-600 dark:text-slate-300">Ijazah Terakhir</label>
                                                    <input type="file" name="documents[ijazah_terakhir]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                                </div>
                                                <div>
                                                    <label class="text-xs font-medium text-slate-600 dark:text-slate-300">Sertifikat Dosen</label>
                                                    <input type="file" name="documents[sertifikat_dosen]" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 w-full rounded-xl border border-slate-300 bg-white text-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex justify-end gap-2 pt-3">
                                            <button
                                                type="button"
                                                onclick="document.getElementById('edit-modal-{{ $dosen->id }}').classList.add('hidden')"
                                                class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold hover:bg-slate-200 dark:hover:bg-slate-700 transition"
                                            >
                                                Batal
                                            </button>

                                            <button
                                                type="submit"
                                                class="px-4 py-2 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                                            >
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>

                                </div>
                            </div>

                            {{-- Modal Arsip --}}
                            <div
                                id="delete-modal-{{ $dosen->id }}"
                                class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
                            >
                                <div class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-2xl">

                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v6m4-6v6M4 7h16m-2 0-.68 10.2A2 2 0 0 1 15.33 19H8.67a2 2 0 0 1-1.99-1.8L6 7m3-2h6a1 1 0 0 1 1 1v1H8V6a1 1 0 0 1 1-1Z" />
                                            </svg>
                                        </div>

                                        <div class="flex-1">
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                                                Arsipkan Dosen?
                                            </h3>

                                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                                                Data dosen
                                                <span class="font-semibold text-slate-800 dark:text-white">
                                                    {{ $dosen->nama }}
                                                </span>
                                                tidak akan dihapus. Akun login terkait akan dinonaktifkan dan status user diarsipkan agar riwayat pengajaran tetap aman.
                                            </p>
                                        </div>
                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('superadmin.dosen.destroy', $dosen) }}"
                                        class="mt-6 flex justify-end gap-2"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            onclick="document.getElementById('delete-modal-{{ $dosen->id }}').classList.add('hidden')"
                                            class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold hover:bg-slate-200 dark:hover:bg-slate-700 transition"
                                        >
                                            Batal
                                        </button>

                                        <button
                                            type="submit"
                                            class="px-4 py-2 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 transition"
                                        >
                                            Ya, Arsipkan
                                        </button>
                                    </form>

                                </div>
                            </div>
                            @endunless

                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-3 text-slate-700 dark:text-slate-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14c2.761 0 5 2.015 5 4.5V20H7v-1.5c0-2.485 2.239-4.5 5-4.5Zm0-10a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7Zm7 2v6m-3-3h6" />
                                            </svg>
                                        </div>

                                        <p class="font-semibold text-slate-700 dark:text-slate-200">
                                            {{ $archived ? 'Belum ada dosen terarsip' : 'Belum ada data dosen' }}
                                        </p>

                                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                            {{ $archived ? 'Dosen yang diarsipkan akan tampil di sini.' : 'Tambahkan dosen pertama melalui form di sebelah kiri.' }}
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $dosens->links() }}
            </div>
        </div>

    </div>
</div>
@endsection
