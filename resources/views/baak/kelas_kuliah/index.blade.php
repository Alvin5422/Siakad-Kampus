@extends('layouts.baak')

@section('title', 'Kelas Kuliah BAAK')

@section('content')
<div class="space-y-6">
    <section class="rounded-2xl bg-gradient-to-r from-emerald-950 via-teal-800 to-cyan-600 p-6 text-white shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-emerald-100">BAAK Panel</p>
                <h1 class="mt-2 text-3xl font-bold">Kelas Kuliah</h1>
                <p class="mt-2 text-emerald-100">
                    Pantau jadwal, dosen pengampu, mode pertemuan, dan status kelas yang berjalan.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-center">
                    <p class="text-xs uppercase tracking-wider text-emerald-100">Total</p>
                    <p class="mt-1 text-2xl font-bold">{{ $totalKelas }}</p>
                </div>
                <div class="rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-center">
                    <p class="text-xs uppercase tracking-wider text-emerald-100">Aktif</p>
                    <p class="mt-1 text-2xl font-bold">{{ $kelasAktif }}</p>
                </div>
                <div class="rounded-2xl border border-white/20 bg-white/10 px-4 py-3 text-center">
                    <p class="text-xs uppercase tracking-wider text-emerald-100">Online/Hybrid</p>
                    <p class="mt-1 text-2xl font-bold">{{ $kelasOnline }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <form method="GET" action="{{ route('baak.kelas-kuliah.index') }}" class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari kelas, dosen, ruang, atau mata kuliah"
                class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white xl:col-span-2"
            >

            <select name="tahun_akademik_id" class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua tahun</option>
                @foreach($tahunAkademiks as $tahun)
                    <option value="{{ $tahun->id }}" @selected($tahunAkademikId == $tahun->id)>
                        {{ $tahun->nama }} - {{ ucfirst($tahun->semester) }}
                    </option>
                @endforeach
            </select>

            <select name="program_studi_id" class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua prodi</option>
                @foreach($programStudis as $prodi)
                    <option value="{{ $prodi->id }}" @selected($programStudiId == $prodi->id)>
                        {{ $prodi->nama_prodi }}
                    </option>
                @endforeach
            </select>

            <div class="grid grid-cols-2 gap-4">
                <select name="hari" class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    <option value="">Semua hari</option>
                    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hariOption)
                        <option value="{{ $hariOption }}" @selected($hari === $hariOption)>{{ $hariOption }}</option>
                    @endforeach
                </select>

                <select name="mode_pertemuan" class="rounded-xl border-slate-300 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    <option value="">Semua mode</option>
                    <option value="offline" @selected($modePertemuan === 'offline')>Offline</option>
                    <option value="online" @selected($modePertemuan === 'online')>Online</option>
                    <option value="hybrid" @selected($modePertemuan === 'hybrid')>Hybrid</option>
                </select>
            </div>

            <div class="flex gap-3 xl:col-span-5">
                <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-3 font-semibold text-white transition hover:bg-emerald-700">
                    Filter
                </button>
                <a href="{{ route('baak.kelas-kuliah.index') }}" class="rounded-xl bg-slate-100 px-5 py-3 font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-5 flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Kelas Kuliah</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">
                    Tahun aktif:
                    {{ $tahunAktif ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : 'belum ditentukan' }}
                </p>
            </div>

            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                {{ $kelasKuliahs->total() }} kelas
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-[1100px] w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                        <th class="py-3">Kelas</th>
                        <th class="py-3">Mata Kuliah</th>
                        <th class="py-3">Dosen</th>
                        <th class="py-3">Jadwal</th>
                        <th class="py-3">Mode</th>
                        <th class="py-3">Kuota</th>
                        <th class="py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelasKuliahs as $kelas)
                        <tr class="border-b border-slate-100 align-top dark:border-slate-800">
                            <td class="py-4">
                                <p class="font-semibold text-slate-800 dark:text-white">{{ $kelas->nama_kelas }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $kelas->programStudi->nama_prodi ?? '-' }}
                                </p>
                            </td>
                            <td class="py-4">
                                <p class="font-semibold text-slate-800 dark:text-white">
                                    {{ $kelas->mataKuliah->kode_mk ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $kelas->mataKuliah->nama_mk ?? '-' }}
                                </p>
                            </td>
                            <td class="py-4">
                                <p class="font-semibold text-slate-800 dark:text-white">{{ $kelas->dosen->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $kelas->dosen->nidn ?? 'NIDN belum tersedia' }}</p>
                            </td>
                            <td class="py-4">
                                <p class="font-semibold text-slate-800 dark:text-white">{{ $kelas->hari }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $kelas->jam_mulai }} - {{ $kelas->jam_selesai }}
                                </p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $kelas->ruangan ?: 'Ruang belum diisi' }}
                                </p>
                            </td>
                            <td class="py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $kelas->mode_pertemuan === 'online' ? 'bg-blue-100 text-blue-700' : ($kelas->mode_pertemuan === 'hybrid' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                    {{ ucfirst($kelas->mode_pertemuan ?? 'offline') }}
                                </span>
                                @if($kelas->link_online)
                                    <p class="mt-2 text-xs">
                                        <a href="{{ $kelas->link_online }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-600 hover:underline">
                                            Buka link kelas
                                        </a>
                                    </p>
                                @endif
                            </td>
                            <td class="py-4 text-slate-600 dark:text-slate-300">{{ $kelas->kuota }}</td>
                            <td class="py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $kelas->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $kelas->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                Belum ada data kelas kuliah untuk filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $kelasKuliahs->links() }}
        </div>
    </section>
</div>
@endsection
