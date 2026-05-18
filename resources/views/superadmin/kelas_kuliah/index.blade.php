@extends('layouts.superadmin')

@section('title', 'Jadwal Kuliah')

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
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-lg">
                        ✔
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
                        ✕
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
            Jadwal Kuliah
        </h1>

        <p class="text-sm text-slate-500 dark:text-slate-400">
            Kelola kelas kuliah, dosen pengampu, mata kuliah, ruangan, hari, dan jam perkuliahan
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Total Kelas Kuliah
            </p>

            <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white mt-2">
                {{ $totalKelas }}
            </h2>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Kelas Aktif
            </p>

            <h2 class="text-3xl font-extrabold text-emerald-600 mt-2">
                {{ $kelasAktif }}
            </h2>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Tahun Akademik Aktif
            </p>

            <h2 class="text-xl font-extrabold text-blue-600 mt-2">
                {{ $tahunAktif ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : 'Belum Ada' }}
            </h2>
        </div>

    </div>

    {{-- Content Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Form Tambah --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-4">
                Tambah Kelas Kuliah
            </h2>

            <form method="POST" action="{{ route('superadmin.kelas-kuliah.store') }}" class="space-y-4">
                @csrf
                                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Tahun Akademik
                    </label>

                    <select
                        name="tahun_akademik_id"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >
                        <option value="">Pilih Tahun Akademik</option>

                        @foreach($tahunAkademiks as $tahun)
                            <option
                                value="{{ $tahun->id }}"
                                @selected(old('tahun_akademik_id', $tahunAktif?->id) == $tahun->id)
                            >
                                {{ $tahun->nama }} - {{ ucfirst($tahun->semester) }}
                                {{ $tahun->is_active ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>

                    @error('tahun_akademik_id')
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
                            <option value="{{ $prodi->id }}" @selected(old('program_studi_id') == $prodi->id)>
                                {{ $prodi->nama_prodi }}
                            </option>
                        @endforeach
                    </select>

                    @error('program_studi_id')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Mata Kuliah
                    </label>

                    <select
                        name="mata_kuliah_id"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >
                        <option value="">Pilih Mata Kuliah</option>

                        @foreach($mataKuliahs as $mk)
                            <option value="{{ $mk->id }}" @selected(old('mata_kuliah_id') == $mk->id)>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                            </option>
                        @endforeach
                    </select>

                    @error('mata_kuliah_id')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Dosen Pengampu
                    </label>

                    <select
                        name="dosen_id"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >
                        <option value="">Pilih Dosen</option>

                        @foreach($dosens as $dosen)
                            <option value="{{ $dosen->id }}" @selected(old('dosen_id') == $dosen->id)>
                                {{ $dosen->nama }} - {{ $dosen->nidn }}
                            </option>
                        @endforeach
                    </select>

                    @error('dosen_id')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Nama Kelas
                        </label>

                        <input
                            type="text"
                            name="nama_kelas"
                            value="{{ old('nama_kelas') }}"
                            placeholder="Contoh: A / Reguler A"
                            class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                        >

                        @error('nama_kelas')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Hari
                        </label>

                        <select
                            name="hari"
                            class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                        >
                            <option value="">Pilih Hari</option>
                            <option value="Senin" @selected(old('hari') == 'Senin')>Senin</option>
                            <option value="Selasa" @selected(old('hari') == 'Selasa')>Selasa</option>
                            <option value="Rabu" @selected(old('hari') == 'Rabu')>Rabu</option>
                            <option value="Kamis" @selected(old('hari') == 'Kamis')>Kamis</option>
                            <option value="Jumat" @selected(old('hari') == 'Jumat')>Jumat</option>
                            <option value="Sabtu" @selected(old('hari') == 'Sabtu')>Sabtu</option>
                        </select>

                        @error('hari')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Jam Mulai
                        </label>

                        <input
                            type="time"
                            name="jam_mulai"
                            value="{{ old('jam_mulai') }}"
                            class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                        >

                        @error('jam_mulai')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Jam Selesai
                        </label>

                        <input
                            type="time"
                            name="jam_selesai"
                            value="{{ old('jam_selesai') }}"
                            class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                        >

                        @error('jam_selesai')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Ruangan
                        </label>

                        <input
                            type="text"
                            name="ruangan"
                            value="{{ old('ruangan') }}"
                            placeholder="Contoh: R-201"
                            class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                        >

                        @error('ruangan')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Kuota
                        </label>

                        <input
                            type="number"
                            name="kuota"
                            value="{{ old('kuota', 40) }}"
                            min="1"
                            max="200"
                            class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                        >

                        @error('kuota')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div
                    x-data="{ mode: '{{ old('mode_pertemuan', 'offline') }}' }"
                    class="border-t border-slate-200 dark:border-slate-800 pt-4 space-y-4"
                >
                    <h3 class="text-sm font-bold text-slate-700 dark:text-slate-300">
                        Mode Pertemuan
                    </h3>

                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Mode Pertemuan
                        </label>

                        <select
                            name="mode_pertemuan"
                            x-model="mode"
                        >
                            <option value="offline" @selected(old('mode_pertemuan', 'offline') == 'offline')>Offline</option>
                            <option value="online" @selected(old('mode_pertemuan') == 'online')>Online</option>
                            <option value="hybrid" @selected(old('mode_pertemuan') == 'hybrid')>Hybrid</option>
                        </select>

                        @error('mode_pertemuan')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                <div x-show="mode === 'online' || mode === 'hybrid'" x-transition class="space-y-4">
                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Platform Online
                        </label>

                        <input
                            type="text"
                            name="platform_online"
                            value="{{ old('platform_online') }}"
                            placeholder="Contoh: Zoom / Google Meet"
                            class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                        >

                        @error('platform_online')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Link Online
                        </label>

                        <input
                            type="url"
                            name="link_online"
                            value="{{ old('link_online') }}"
                            placeholder="https://zoom.us/..."
                            class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                        >

                        @error('link_online')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                            Catatan Online
                        </label>

                        <textarea
                            name="catatan_online"
                            rows="3"
                            placeholder="Contoh: Link dibuka 10 menit sebelum kelas dimulai"
                            class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                        >{{ old('catatan_online') }}
                        </textarea>

                        @error('catatan_online')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                >
                    Simpan Kelas Kuliah
                </button>

            </form>
        </div>
                {{-- Table --}}
        <div class="xl:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                        Daftar Jadwal Kuliah
                    </h2>

                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Cari kelas, dosen, mata kuliah, atau ruangan
                    </p>
                </div>

                <form method="GET" action="{{ route('superadmin.kelas-kuliah.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari jadwal..."
                        class="w-full sm:w-52 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2"
                    >

                    <select
                        name="hari"
                        class="w-full sm:w-36 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2"
                    >
                        <option value="">Semua Hari</option>
                        <option value="Senin" @selected(request('hari') == 'Senin')>Senin</option>
                        <option value="Selasa" @selected(request('hari') == 'Selasa')>Selasa</option>
                        <option value="Rabu" @selected(request('hari') == 'Rabu')>Rabu</option>
                        <option value="Kamis" @selected(request('hari') == 'Kamis')>Kamis</option>
                        <option value="Jumat" @selected(request('hari') == 'Jumat')>Jumat</option>
                        <option value="Sabtu" @selected(request('hari') == 'Sabtu')>Sabtu</option>
                    </select>

                    <select
                        name="mode_pertemuan"
                        class="w-full sm:w-40 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2"
                    >
                        <option value="">Semua Mode</option>
                        <option value="offline" @selected(request('mode_pertemuan') == 'offline')>Offline</option>
                        <option value="online" @selected(request('mode_pertemuan') == 'online')>Online</option>
                        <option value="hybrid" @selected(request('mode_pertemuan') == 'hybrid')>Hybrid</option>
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

                    @if(request('search') || request('hari') || request('mode_pertemuan') || request()->boolean('archived'))
                        <a
                            href="{{ route('superadmin.kelas-kuliah.index') }}"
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
                            <th class="py-3">Kelas</th>
                            <th class="py-3">Mata Kuliah</th>
                            <th class="py-3">Dosen</th>
                            <th class="py-3">Jadwal</th>
                            <th class="py-3">Mode</th>
                            <th class="py-3">Kuota</th>
                            <th class="py-3">Status Data</th>
                            <th class="py-3 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kelasKuliahs as $kelasKuliah)

                            <tr class="border-b border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">

                                <td class="py-3">
                                    {{ $kelasKuliahs->firstItem() + $loop->index }}
                                </td>

                                <td class="py-3">
                                    <div class="font-semibold text-slate-800 dark:text-white">
                                        Kelas {{ $kelasKuliah->nama_kelas }}
                                    </div>

                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ $kelasKuliah->programStudi->nama_prodi ?? '-' }}
                                    </div>

                                    <div class="mt-1">
                                        @if($kelasKuliah->is_active)
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="py-3">
                                    <div class="font-semibold text-slate-800 dark:text-white">
                                        {{ $kelasKuliah->mataKuliah->nama_mk ?? '-' }}
                                    </div>

                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        {{ $kelasKuliah->mataKuliah->kode_mk ?? '-' }}
                                        ·
                                        {{ $kelasKuliah->mataKuliah->sks ?? 0 }} SKS
                                    </div>
                                </td>

                                <td class="py-3">
                                    <div class="font-semibold text-slate-800 dark:text-white">
                                        {{ $kelasKuliah->dosen->nama ?? '-' }}
                                    </div>

                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        NIDN: {{ $kelasKuliah->dosen->nidn ?? '-' }}
                                    </div>
                                </td>

                                <td class="py-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                        {{ $kelasKuliah->hari }}
                                    </span>

                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                        {{ \Carbon\Carbon::parse($kelasKuliah->jam_mulai)->format('H:i') }}
                                        -
                                        {{ \Carbon\Carbon::parse($kelasKuliah->jam_selesai)->format('H:i') }}
                                    </div>

                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        Ruang: {{ $kelasKuliah->ruangan ?? '-' }}
                                    </div>
                                </td>

                                <td class="py-3">
                                    @if($kelasKuliah->mode_pertemuan === 'online')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                            Online
                                        </span>
                                    @elseif($kelasKuliah->mode_pertemuan === 'hybrid')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                            Hybrid
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            Offline
                                        </span>
                                    @endif

                                    @if($kelasKuliah->platform_online)
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-2">
                                            {{ $kelasKuliah->platform_online }}
                                        </div>
                                    @endif

                                    @if(in_array($kelasKuliah->mode_pertemuan, ['online', 'hybrid']) && $kelasKuliah->link_online)
                                        <a
                                            href="{{ $kelasKuliah->link_online }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex mt-2 px-3 py-1 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition"
                                        >
                                            Buka Link
                                        </a>
                                    @endif
                                </td>

                                <td class="py-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                        {{ $kelasKuliah->kuota }} Mhs
                                    </span>
                                </td>

                                <td class="py-3">
                                    @if($kelasKuliah->trashed())
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                            Terarsip
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                            Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3">
                                    <div class="flex justify-end gap-2">
                                        @if($kelasKuliah->trashed())
                                            <form method="POST" action="{{ route('superadmin.kelas-kuliah.restore', $kelasKuliah->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="px-3 py-2 rounded-lg bg-emerald-100 text-emerald-700 text-xs font-semibold hover:bg-emerald-200 transition"
                                                >
                                                    Pulihkan
                                                </button>
                                            </form>
                                        @else
                                            <button
                                                type="button"
                                                onclick="document.getElementById('edit-modal-{{ $kelasKuliah->id }}').classList.remove('hidden')"
                                                class="px-3 py-2 rounded-lg bg-amber-100 text-amber-700 text-xs font-semibold hover:bg-amber-200 transition"
                                            >
                                                Edit
                                            </button>

                                            <button
                                                type="button"
                                                onclick="document.getElementById('delete-modal-{{ $kelasKuliah->id }}').classList.remove('hidden')"
                                                class="px-3 py-2 rounded-lg bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200 transition"
                                            >
                                                Nonaktifkan / Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                            @unless($kelasKuliah->trashed())
                                                        {{-- Modal Edit --}}
                            <div
                                id="edit-modal-{{ $kelasKuliah->id }}"
                                class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
                            >
                                <div class="w-full max-w-3xl bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 max-h-[90vh] overflow-y-auto shadow-2xl">

                                    <div class="flex items-center justify-between mb-5">
                                        <div>
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                                                Edit Kelas Kuliah
                                            </h3>

                                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                                Perbarui jadwal, dosen, mata kuliah, ruangan, dan status kelas
                                            </p>
                                        </div>

                                        <button
                                            type="button"
                                            onclick="document.getElementById('edit-modal-{{ $kelasKuliah->id }}').classList.add('hidden')"
                                            class="text-slate-400 hover:text-red-500 text-xl"
                                        >
                                            ✕
                                        </button>
                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('superadmin.kelas-kuliah.update', $kelasKuliah) }}"
                                        class="space-y-4"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Tahun Akademik
                                                </label>

                                                <select
                                                    name="tahun_akademik_id"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                                    @foreach($tahunAkademiks as $tahun)
                                                        <option
                                                            value="{{ $tahun->id }}"
                                                            @selected($kelasKuliah->tahun_akademik_id == $tahun->id)
                                                        >
                                                            {{ $tahun->nama }} - {{ ucfirst($tahun->semester) }}
                                                            {{ $tahun->is_active ? '(Aktif)' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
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
                                                            @selected($kelasKuliah->program_studi_id == $prodi->id)
                                                        >
                                                            {{ $prodi->nama_prodi }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Mata Kuliah
                                                </label>

                                                <select
                                                    name="mata_kuliah_id"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                                    @foreach($mataKuliahs as $mk)
                                                        <option
                                                            value="{{ $mk->id }}"
                                                            @selected($kelasKuliah->mata_kuliah_id == $mk->id)
                                                        >
                                                            {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Dosen Pengampu
                                                </label>

                                                <select
                                                    name="dosen_id"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                                    @foreach($dosens as $dosen)
                                                        <option
                                                            value="{{ $dosen->id }}"
                                                            @selected($kelasKuliah->dosen_id == $dosen->id)
                                                        >
                                                            {{ $dosen->nama }} - {{ $dosen->nidn }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Nama Kelas
                                                </label>

                                                <input
                                                    type="text"
                                                    name="nama_kelas"
                                                    value="{{ $kelasKuliah->nama_kelas }}"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Hari
                                                </label>

                                                <select
                                                    name="hari"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                                    <option value="Senin" @selected($kelasKuliah->hari == 'Senin')>Senin</option>
                                                    <option value="Selasa" @selected($kelasKuliah->hari == 'Selasa')>Selasa</option>
                                                    <option value="Rabu" @selected($kelasKuliah->hari == 'Rabu')>Rabu</option>
                                                    <option value="Kamis" @selected($kelasKuliah->hari == 'Kamis')>Kamis</option>
                                                    <option value="Jumat" @selected($kelasKuliah->hari == 'Jumat')>Jumat</option>
                                                    <option value="Sabtu" @selected($kelasKuliah->hari == 'Sabtu')>Sabtu</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Jam Mulai
                                                </label>

                                                <input
                                                    type="time"
                                                    name="jam_mulai"
                                                    value="{{ $kelasKuliah->jam_mulai }}"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Jam Selesai
                                                </label>

                                                <input
                                                    type="time"
                                                    name="jam_selesai"
                                                    value="{{ $kelasKuliah->jam_selesai }}"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Ruangan
                                                </label>

                                                <input
                                                    type="text"
                                                    name="ruangan"
                                                    value="{{ $kelasKuliah->ruangan }}"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Kuota
                                                </label>

                                                <input
                                                    type="number"
                                                    name="kuota"
                                                    value="{{ $kelasKuliah->kuota }}"
                                                    min="1"
                                                    max="200"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Status
                                                </label>

                                                <select
                                                    name="is_active"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                                    <option value="1" @selected($kelasKuliah->is_active)>Aktif</option>
                                                    <option value="0" @selected(! $kelasKuliah->is_active)>Nonaktif</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Mode Pertemuan
                                                </label>

                                                <select
                                                    name="mode_pertemuan"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                                    <option value="offline" @selected(($kelasKuliah->mode_pertemuan ?? 'offline') == 'offline')>
                                                        Offline
                                                    </option>
                                                    <option value="online" @selected($kelasKuliah->mode_pertemuan == 'online')>
                                                        Online
                                                    </option>
                                                    <option value="hybrid" @selected($kelasKuliah->mode_pertemuan == 'hybrid')>
                                                        Hybrid
                                                    </option>
                                                </select>
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Platform Online
                                                </label>

                                                <input
                                                    type="text"
                                                    name="platform_online"
                                                    value="{{ $kelasKuliah->platform_online }}"
                                                    placeholder="Contoh: Zoom / Google Meet"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div>
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Link Online
                                                </label>

                                                <input
                                                    type="url"
                                                    name="link_online"
                                                    value="{{ $kelasKuliah->link_online }}"
                                                    placeholder="https://zoom.us/..."
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >
                                            </div>

                                            <div class="md:col-span-2">
                                                <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                                                    Catatan Online
                                                </label>

                                                <textarea
                                                    name="catatan_online"
                                                    rows="3"
                                                    placeholder="Contoh: Link dibuka 10 menit sebelum kelas dimulai"
                                                    class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                                                >{{ $kelasKuliah->catatan_online }}</textarea>
                                            </div>

                                        </div>

                                        <div class="flex justify-end gap-2 pt-3">
                                            <button
                                                type="button"
                                                onclick="document.getElementById('edit-modal-{{ $kelasKuliah->id }}').classList.add('hidden')"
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

                            {{-- Modal Delete --}}
                            <div
                                id="delete-modal-{{ $kelasKuliah->id }}"
                                class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
                            >
                                <div class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 shadow-2xl">

                                    <div class="flex items-start gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 11v6m4-6v6M4 7h16m-4 0-.35-1.403A2 2 0 0 0 13.71 4h-3.42a2 2 0 0 0-1.94 1.597L8 7m1 0v11a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2V7"/>
                                            </svg>
                                        </div>

                                        <div class="flex-1">
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                                                Nonaktifkan / Hapus Kelas Kuliah?
                                            </h3>

                                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                                                Kelas
                                                <span class="font-semibold text-slate-800 dark:text-white">
                                                    {{ $kelasKuliah->nama_kelas }}
                                                </span>
                                                untuk mata kuliah
                                                <span class="font-semibold text-slate-800 dark:text-white">
                                                    {{ $kelasKuliah->mataKuliah->nama_mk ?? '-' }}
                                                </span>
                                                akan dinonaktifkan jika sudah memiliki riwayat akademik. Jika belum pernah dipakai, kelas ini akan dihapus permanen.
                                            </p>
                                        </div>
                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('superadmin.kelas-kuliah.destroy', $kelasKuliah) }}"
                                        class="mt-6 flex justify-end gap-2"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            onclick="document.getElementById('delete-modal-{{ $kelasKuliah->id }}').classList.add('hidden')"
                                            class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold hover:bg-slate-200 dark:hover:bg-slate-700 transition"
                                        >
                                            Batal
                                        </button>

                                        <button
                                            type="submit"
                                            class="px-4 py-2 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 transition"
                                        >
                                            Ya, Lanjutkan
                                        </button>
                                    </form>

                                </div>
                            </div>
                            @endunless

                        @empty
                            <tr>
                                <td colspan="10" class="py-8 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-3 text-slate-600 dark:text-slate-300">
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h8M8 10h8M8 14h5M6 3h12a2 2 0 0 1 2 2v14l-4-2-4 2-4-2-4 2V5a2 2 0 0 1 2-2Z"/>
                                            </svg>
                                        </div>

                                        <p class="font-semibold text-slate-700 dark:text-slate-200">
                                            {{ $archived ? 'Belum ada kelas kuliah terarsip' : 'Belum ada jadwal kuliah' }}
                                        </p>

                                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                            {{ $archived ? 'Data kelas yang dihapus lunak akan muncul di sini.' : 'Tambahkan kelas kuliah pertama melalui form di sebelah kiri.' }}
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $kelasKuliahs->links() }}
            </div>
        </div>

    </div>
</div>
@endsection

