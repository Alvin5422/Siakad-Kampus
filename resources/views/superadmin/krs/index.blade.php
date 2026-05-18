@extends('layouts.superadmin')

@section('title', 'Manajemen KRS')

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

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
            Manajemen KRS
        </h1>

        <p class="text-sm text-slate-500 dark:text-slate-400">
            Kelola Kartu Rencana Studi mahasiswa, approval, dan mata kuliah yang diambil
        </p>
    </div>

    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 text-sm text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-200">
        Hapus KRS hanya untuk data yang benar-benar salah input. Aksi ini menghapus KRS beserta seluruh detail mata kuliah yang terkait.
    </div>

    <div class="rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4 text-sm text-blue-800 dark:border-blue-900/60 dark:bg-blue-950/30 dark:text-blue-200">
        Approval KRS saat ini diatur untuk role:
        <span class="font-semibold">
            @if($approvalRole === 'superadmin')
                Superadmin
            @elseif($approvalRole === 'baak_superadmin')
                BAAK dan Superadmin
            @else
                BAAK
            @endif
        </span>.
        Hanya KRS berstatus <span class="font-semibold">diajukan</span> yang boleh disetujui atau ditolak.
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
            <p class="text-sm text-slate-500">Total KRS</p>
            <h2 class="text-3xl font-bold text-slate-900 dark:text-white mt-2">
                {{ $totalKrs }}
            </h2>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
            <p class="text-sm text-slate-500">Draft</p>
            <h2 class="text-3xl font-bold text-slate-700 dark:text-white mt-2">
                {{ $krsDraft }}
            </h2>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
            <p class="text-sm text-slate-500">Diajukan</p>
            <h2 class="text-3xl font-bold text-amber-600 mt-2">
                {{ $krsDiajukan }}
            </h2>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl p-5 border border-slate-200 dark:border-slate-800">
            <p class="text-sm text-slate-500">Disetujui</p>
            <h2 class="text-3xl font-bold text-emerald-600 mt-2">
                {{ $krsDisetujui }}
            </h2>
        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- Form --}}
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">

            <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-4">
                Buat KRS Baru
            </h2>

            <form method="POST" action="{{ route('superadmin.krs.store') }}" class="space-y-4">
                @csrf
                                <div>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Mahasiswa
                    </label>

                    <select
                        name="mahasiswa_id"
                        class="w-full mt-1 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white"
                    >
                        <option value="">Pilih Mahasiswa</option>

                        @foreach($mahasiswas as $mahasiswa)
                            <option value="{{ $mahasiswa->id }}" @selected(old('mahasiswa_id') == $mahasiswa->id)>
                                {{ $mahasiswa->nim }} - {{ $mahasiswa->nama }}
                                @if($mahasiswa->programStudi)
                                    ({{ $mahasiswa->programStudi->nama_prodi }})
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @error('mahasiswa_id')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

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
                            <option value="{{ $tahun->id }}" @selected(old('tahun_akademik_id') == $tahun->id)>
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
                        Pilih Kelas Kuliah
                    </label>

                    <div class="mt-2 space-y-2 max-h-72 overflow-y-auto rounded-xl border border-slate-200 dark:border-slate-800 p-3">
                        @forelse($kelasKuliahs as $kelas)
                            <label class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 cursor-pointer border border-transparent hover:border-slate-200 dark:hover:border-slate-700">
                                <input
                                    type="checkbox"
                                    name="kelas_kuliah_ids[]"
                                    value="{{ $kelas->id }}"
                                    class="mt-1 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
                                    @checked(collect(old('kelas_kuliah_ids', []))->contains($kelas->id))
                                >

                                <div class="flex-1">
                                    <div class="font-semibold text-slate-800 dark:text-white">
                                        {{ $kelas->mataKuliah->kode_mk ?? '-' }} -
                                        {{ $kelas->mataKuliah->nama_mk ?? '-' }}
                                    </div>

                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                        Kelas {{ $kelas->nama_kelas }}
                                        &middot; {{ $kelas->mataKuliah->sks ?? 0 }} SKS
                                        &middot; {{ $kelas->hari }}
                                        {{ \Carbon\Carbon::parse($kelas->jam_mulai)->format('H:i') }}
                                        -
                                        {{ \Carbon\Carbon::parse($kelas->jam_selesai)->format('H:i') }}
                                    </div>

                                    <div class="text-xs text-slate-500 dark:text-slate-400">
                                        Dosen: {{ $kelas->dosen->nama ?? '-' }}
                                        &middot; Ruang: {{ $kelas->ruangan ?? '-' }}
                                    </div>
                                </div>
                            </label>
                        @empty
                            <div class="text-sm text-slate-500 dark:text-slate-400 text-center py-6">
                                Belum ada kelas kuliah aktif. Buat jadwal kuliah dulu, karena KRS tanpa kelas itu seperti absen tanpa mahasiswa.
                            </div>
                        @endforelse
                    </div>

                    @error('kelas_kuliah_ids')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full py-3 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                >
                    Simpan KRS
                </button>

            </form>
        </div>
                {{-- Table --}}
        <div class="xl:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">
                        Daftar KRS
                    </h2>

                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Pantau status KRS mahasiswa dan mata kuliah yang diambil
                    </p>
                </div>

                <form method="GET" action="{{ route('superadmin.krs.index') }}" class="flex flex-col sm:flex-row gap-3">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari NIM / nama..."
                        class="w-full sm:w-52 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2"
                    >

                    <select
                        name="status"
                        class="w-full sm:w-40 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-4 py-2"
                    >
                        <option value="">Semua Status</option>
                        <option value="draft" @selected(request('status') == 'draft')>Draft</option>
                        <option value="diajukan" @selected(request('status') == 'diajukan')>Diajukan</option>
                        <option value="disetujui" @selected(request('status') == 'disetujui')>Disetujui</option>
                        <option value="ditolak" @selected(request('status') == 'ditolak')>Ditolak</option>
                    </select>

                    <button
                        type="submit"
                        class="px-4 py-2 rounded-xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                    >
                        Filter
                    </button>

                    @if(request('search') || request('status'))
                        <a
                            href="{{ route('superadmin.krs.index') }}"
                            class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold hover:bg-slate-200 dark:hover:bg-slate-700 transition text-center"
                        >
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="space-y-4">
                @forelse($krsList as $krs)
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 hover:shadow-md transition">

                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">

                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="font-bold text-slate-800 dark:text-white">
                                        {{ $krs->mahasiswa->nama ?? '-' }}
                                    </h3>

                                    @if($krs->status === 'draft')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                            Draft
                                        </span>
                                    @elseif($krs->status === 'diajukan')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                            Diajukan
                                        </span>
                                    @elseif($krs->status === 'disetujui')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                            Ditolak
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                    NIM: {{ $krs->mahasiswa->nim ?? '-' }}
                                    &middot; Prodi: {{ $krs->mahasiswa->programStudi->nama_prodi ?? '-' }}
                                </p>

                                <p class="text-sm text-slate-500 dark:text-slate-400">
                                    Tahun Akademik:
                                    {{ $krs->tahunAkademik->nama ?? '-' }}
                                    -
                                    {{ ucfirst($krs->tahunAkademik->semester ?? '-') }}
                                </p>

                                @if($krs->reviewer)
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                        Review terakhir oleh {{ $krs->reviewer->name }} pada {{ $krs->reviewed_at?->format('d M Y H:i') ?? '-' }}
                                    </p>
                                @endif

                                @if($krs->approval_note)
                                    <p class="text-xs text-amber-700 dark:text-amber-300 mt-1">
                                        Catatan approval: {{ $krs->approval_note }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-col sm:flex-row gap-2">

                                <form
                                    method="POST"
                                    action="{{ route('superadmin.krs.update-status', $krs) }}"
                                    class="flex gap-2"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <select
                                        name="status"
                                        class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-3 py-2 text-sm"
                                    >
                                        <option value="draft" @selected($krs->status == 'draft')>Draft</option>
                                        <option value="diajukan" @selected($krs->status == 'diajukan')>Diajukan</option>
                                        <option value="disetujui" @selected($krs->status == 'disetujui')>Disetujui</option>
                                        <option value="ditolak" @selected($krs->status == 'ditolak')>Ditolak</option>
                                    </select>

                                    <input
                                        type="text"
                                        name="approval_note"
                                        value="{{ $krs->approval_note }}"
                                        placeholder="Catatan approval (opsional)"
                                        class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-white px-3 py-2 text-sm"
                                    >

                                    <button
                                        type="submit"
                                        class="px-3 py-2 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition"
                                    >
                                        Ubah
                                    </button>
                                </form>

                                <button
                                    type="button"
                                    onclick="document.getElementById('delete-modal-{{ $krs->id }}').classList.remove('hidden')"
                                    class="px-3 py-2 rounded-xl bg-red-100 text-red-700 text-sm font-semibold hover:bg-red-200 transition"
                                >
                                    Hapus Permanen
                                </button>

                            </div>
                        </div>

                        <div class="mt-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 overflow-hidden">
                            <div class="px-4 py-3 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between">
                                <p class="font-semibold text-sm text-slate-700 dark:text-slate-200">
                                    Mata Kuliah Diambil
                                </p>

                                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                                    Total:
                                    {{ $krs->details->sum('sks') }}
                                    SKS
                                </span>
                            </div>

                            <div class="divide-y divide-slate-200 dark:divide-slate-700">
                                @forelse($krs->details as $detail)
                                    <div class="px-4 py-3 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                                        <div>
                                            <p class="font-semibold text-sm text-slate-800 dark:text-white">
                                                {{ $detail->kelasKuliah->mataKuliah->kode_mk ?? '-' }}
                                                -
                                                {{ $detail->kelasKuliah->mataKuliah->nama_mk ?? '-' }}
                                            </p>

                                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                                Kelas {{ $detail->kelasKuliah->nama_kelas ?? '-' }}
                                                &middot; Dosen {{ $detail->kelasKuliah->dosen->nama ?? '-' }}
                                                &middot; {{ $detail->kelasKuliah->hari ?? '-' }}
                                                {{ $detail->kelasKuliah?->jam_mulai ? \Carbon\Carbon::parse($detail->kelasKuliah->jam_mulai)->format('H:i') : '-' }}
                                                -
                                                {{ $detail->kelasKuliah?->jam_selesai ? \Carbon\Carbon::parse($detail->kelasKuliah->jam_selesai)->format('H:i') : '-' }}
                                            </p>
                                        </div>

                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 w-fit">
                                            {{ $detail->sks }} SKS
                                        </span>
                                    </div>
                                @empty
                                    <div class="px-4 py-6 text-center text-sm text-slate-500 dark:text-slate-400">
                                        Belum ada mata kuliah dalam KRS ini.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                                                {{-- Modal Delete --}}
                        <div
                            id="delete-modal-{{ $krs->id }}"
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
                                            Hapus KRS?
                                        </h3>

                                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">
                                            KRS milik
                                            <span class="font-semibold text-slate-800 dark:text-white">
                                                {{ $krs->mahasiswa->nama ?? '-' }}
                                            </span>
                                            akan dihapus permanen bersama semua detail mata kuliah yang dipilih.
                                        </p>

                                        <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-200">
                                            Gunakan aksi ini hanya jika KRS memang salah input dan belum perlu disimpan sebagai arsip akademik.
                                        </div>
                                    </div>
                                </div>

                                <form
                                    method="POST"
                                    action="{{ route('superadmin.krs.destroy', $krs) }}"
                                    class="mt-6 flex justify-end gap-2"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="button"
                                        onclick="document.getElementById('delete-modal-{{ $krs->id }}').classList.add('hidden')"
                                        class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-semibold hover:bg-slate-200 dark:hover:bg-slate-700 transition"
                                    >
                                        Batal
                                    </button>

                                    <button
                                        type="submit"
                                        class="px-4 py-2 rounded-xl bg-red-600 text-white font-semibold hover:bg-red-700 transition"
                                    >
                                        Ya, Hapus Permanen
                                    </button>
                                </form>

                            </div>
                        </div>

                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-8 text-center">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-3 text-slate-700 dark:text-slate-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h8M8 10h8M8 14h5M7 3h10a2 2 0 0 1 2 2v14l-3-2-2 2-2-2-2 2-2-2-3 2V5a2 2 0 0 1 2-2Z" />
                            </svg>
                        </div>

                        <p class="font-semibold text-slate-700 dark:text-slate-200">
                            Belum ada data KRS
                        </p>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Buat KRS pertama melalui form di sebelah kiri.
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $krsList->links() }}
            </div>

        </div>

    </div>
</div>
@endsection
