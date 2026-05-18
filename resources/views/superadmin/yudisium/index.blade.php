@extends('layouts.superadmin')

@section('title', 'Yudisium & Wisuda')

@php
    $processLabels = [
        'draft' => 'Draft',
        'yudisium' => 'Yudisium',
        'wisuda' => 'Wisuda',
    ];

    $processBadgeClasses = [
        'draft' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200',
        'yudisium' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200',
        'wisuda' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200',
    ];

    $periodStatusBadgeClasses = [
        'draft' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200',
        'aktif' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200',
        'selesai' => 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-200',
    ];
@endphp

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-[radial-gradient(circle_at_top_left,_rgba(14,165,233,0.28),_transparent_28%),linear-gradient(135deg,#0f172a_0%,#1d4ed8_45%,#0f766e_100%)] p-6 text-white shadow-sm">
        <div class="grid gap-6 lg:grid-cols-[1.8fr_1fr]">
            <div>
                <p class="text-sm text-sky-100">Fase Kelulusan Akademik</p>
                <h1 class="mt-2 text-3xl font-bold">Yudisium & Wisuda Mahasiswa</h1>
                <p class="mt-3 max-w-3xl text-sm text-sky-50/90">
                    Panel keputusan akhir untuk memvalidasi kelayakan lulusan, mengelola periode wisuda, dan mencetak rekap peserta resmi.
                </p>
                <div class="mt-4 flex flex-wrap gap-3 text-sm">
                    <span class="rounded-full border border-white/15 bg-white/15 px-3 py-1">
                        {{ $tahunAktif ? $tahunAktif->nama . ' - ' . ucfirst($tahunAktif->semester) : 'Tahun akademik aktif belum dipilih' }}
                    </span>
                    <span class="rounded-full border border-emerald-200/20 bg-emerald-300/20 px-3 py-1">
                        Minimum {{ $minimumSks }} SKS &middot; IPK {{ number_format($minimumIpk, 2) }}
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm">
                <p class="text-xs uppercase tracking-[0.24em] text-sky-100/70">Panduan Operasional</p>
                <div class="mt-3 space-y-3 text-sm text-sky-50/90">
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        Mahasiswa hanya bisa masuk status <strong>Yudisium</strong> atau <strong>Wisuda</strong> jika memenuhi syarat minimum.
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-black/10 p-3">
                        Peserta wisuda bisa ditempatkan ke periode formal agar daftar lulusan dan rekap cetaknya tetap rapi.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-2xl border border-emerald-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Layak Diproses</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $summary['eligible'] }}</p>
            <p class="mt-2 text-xs text-emerald-600 dark:text-emerald-300">Memenuhi minimum SKS dan IPK</p>
        </div>
        <div class="rounded-2xl border border-blue-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Tahap Yudisium</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $summary['yudisium'] }}</p>
            <p class="mt-2 text-xs text-blue-600 dark:text-blue-300">Sudah lolos dan menunggu wisuda</p>
        </div>
        <div class="rounded-2xl border border-amber-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Tahap Wisuda</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $summary['wisuda'] }}</p>
            <p class="mt-2 text-xs text-amber-600 dark:text-amber-300">Mahasiswa yang ditetapkan lulus</p>
        </div>
        <div class="rounded-2xl border border-sky-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Periode Wisuda</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $wisudaPeriods->count() }}</p>
            <p class="mt-2 text-xs text-sky-600 dark:text-sky-300">{{ $activeWisudaPeriod?->nama ?? 'Belum ada periode aktif' }}</p>
        </div>
        <div class="rounded-2xl border border-rose-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-500 dark:text-slate-400">Wisuda Belum Terjadwal</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white">{{ $unassignedWisudaCount }}</p>
            <p class="mt-2 text-xs text-rose-600 dark:text-rose-300">Perlu ditempatkan ke periode formal</p>
        </div>
    </section>

    <section class="grid gap-6 xl:grid-cols-[1.2fr_1.8fr]">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Buat Periode Wisuda</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Gunakan periode ini untuk membagi peserta wisuda per gelombang atau per acara resmi.</p>
            </div>

            <form method="POST" action="{{ route('superadmin.yudisium.periods.store') }}" class="grid gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Periode</label>
                    <input type="text" name="nama" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white" placeholder="Contoh: Wisuda Gelombang I 2026">
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tahun Akademik</label>
                        <select name="tahun_akademik_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            <option value="">Pilih Tahun Akademik</option>
                            @if($tahunAktif)
                                <option value="{{ $tahunAktif->id }}">{{ $tahunAktif->nama }} - {{ ucfirst($tahunAktif->semester) }}</option>
                            @endif
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Status</label>
                        <select name="status" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            <option value="draft">Draft</option>
                            <option value="aktif">Aktif</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal Wisuda</label>
                        <input type="date" name="tanggal_wisuda" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Kuota</label>
                        <input type="number" name="kuota" min="1" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white" placeholder="300">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Lokasi</label>
                    <input type="text" name="lokasi" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white" placeholder="Auditorium Kampus">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Catatan</label>
                    <textarea name="notes" rows="3" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white" placeholder="Keterangan tambahan untuk panitia atau akademik."></textarea>
                </div>
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Simpan Periode Wisuda
                </button>
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Periode Wisuda Tersedia</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Edit status dan detail periode tanpa keluar dari halaman ini.</p>
            </div>

            <div class="space-y-4">
                @forelse($wisudaPeriods as $period)
                    <form method="POST" action="{{ route('superadmin.yudisium.periods.update', $period) }}" class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        @csrf
                        @method('PATCH')
                        <div class="grid gap-4 lg:grid-cols-[1.3fr_1fr_1fr]">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Nama Periode</label>
                                <input type="text" name="nama" value="{{ $period->nama }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Tanggal</label>
                                <input type="date" name="tanggal_wisuda" value="{{ optional($period->tanggal_wisuda)->format('Y-m-d') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</label>
                                <select name="status" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                    <option value="draft" @selected($period->status === 'draft')>Draft</option>
                                    <option value="aktif" @selected($period->status === 'aktif')>Aktif</option>
                                    <option value="selesai" @selected($period->status === 'selesai')>Selesai</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-4 grid gap-4 lg:grid-cols-[1fr_180px_180px]">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Lokasi</label>
                                <input type="text" name="lokasi" value="{{ $period->lokasi }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Kuota</label>
                                <input type="number" min="1" name="kuota" value="{{ $period->kuota }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                            </div>
                            <div class="flex items-end justify-between gap-3">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $periodStatusBadgeClasses[$period->status] }}">
                                    {{ ucfirst($period->status) }}
                                </span>
                                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900">
                                    Update
                                </button>
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Catatan</label>
                            <textarea name="notes" rows="2" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">{{ $period->notes }}</textarea>
                        </div>
                        <div class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                            {{ $period->yudisiumRecords->count() }} peserta terhubung
                            @if($period->tahunAkademik)
                                &middot; {{ $period->tahunAkademik->nama }} - {{ ucfirst($period->tahunAkademik->semester) }}
                            @endif
                        </div>
                    </form>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-8 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-300">
                        Belum ada periode wisuda. Buat satu periode terlebih dahulu agar peserta bisa dikelompokkan secara formal.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Filter Kandidat</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Saring calon lulusan berdasarkan program studi, kelayakan, dan status proses.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('superadmin.yudisium.index') }}" class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div>
                <label for="program_studi_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Program Studi</label>
                <select id="program_studi_id" name="program_studi_id" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    <option value="">Semua Program Studi</option>
                    @foreach($programStudis as $programStudi)
                        <option value="{{ $programStudi->id }}" @selected((string) $selectedProgramStudiId === (string) $programStudi->id)>
                            {{ $programStudi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="eligibility" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Kelayakan</label>
                <select id="eligibility" name="eligibility" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    <option value="semua" @selected($eligibilityFilter === 'semua')>Semua</option>
                    <option value="layak" @selected($eligibilityFilter === 'layak')>Layak</option>
                    <option value="tidak_layak" @selected($eligibilityFilter === 'tidak_layak')>Belum Layak</option>
                </select>
            </div>

            <div>
                <label for="process" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Status Proses</label>
                <select id="process" name="process" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    <option value="semua" @selected($processFilter === 'semua')>Semua</option>
                    <option value="belum" @selected($processFilter === 'belum')>Belum Diproses</option>
                    <option value="draft" @selected($processFilter === 'draft')>Draft</option>
                    <option value="yudisium" @selected($processFilter === 'yudisium')>Yudisium</option>
                    <option value="wisuda" @selected($processFilter === 'wisuda')>Wisuda</option>
                </select>
            </div>

            <div class="flex items-end gap-3">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-2xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Terapkan Filter
                </button>
                <a href="{{ route('superadmin.yudisium.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                    Reset
                </a>
            </div>
        </form>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-5 flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Kandidat Kelulusan</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Tetapkan status proses mahasiswa dan simpan catatan operasional bila diperlukan.</p>
            </div>
            <div class="rounded-2xl bg-slate-50 px-4 py-3 text-xs text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                Perubahan status tercatat atas nama akun yang sedang login.
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1280px] text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                        <th class="py-3 pr-4">Mahasiswa</th>
                        <th class="py-3 pr-4">Status Akademik</th>
                        <th class="py-3 pr-4">Capaian</th>
                        <th class="py-3 pr-4">Kelayakan</th>
                        <th class="py-3 pr-4">Proses</th>
                        <th class="py-3 pr-4">Periode Wisuda</th>
                        <th class="py-3 pr-4">Approval Terakhir</th>
                        <th class="py-3 pr-4">Catatan & Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswaList as $candidate)
                        @php
                            $mahasiswa = $candidate['model'];
                            $record = $candidate['record'];
                            $processStatus = $candidate['record_status'];
                        @endphp
                        <tr class="border-b border-slate-100 align-top dark:border-slate-800">
                            <td class="py-4 pr-4">
                                <div class="space-y-1">
                                    <p class="font-semibold text-slate-900 dark:text-white">{{ $mahasiswa->nama }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $mahasiswa->nim }} &middot; {{ $mahasiswa->programStudi?->nama_prodi ?? 'Program studi belum diatur' }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Angkatan {{ $mahasiswa->angkatan ?? '-' }}</p>
                                </div>
                            </td>
                            <td class="py-4 pr-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $candidate['status_mahasiswa'] === 'lulus' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200' }}">
                                    {{ ucfirst($candidate['status_mahasiswa']) }}
                                </span>
                            </td>
                            <td class="py-4 pr-4">
                                <div class="space-y-1 text-xs text-slate-600 dark:text-slate-300">
                                    <p><span class="font-semibold text-slate-900 dark:text-white">{{ $candidate['total_sks'] }}</span> / {{ $candidate['minimum_sks'] }} SKS</p>
                                    <p><span class="font-semibold text-slate-900 dark:text-white">{{ number_format($candidate['ipk'], 2) }}</span> / {{ number_format($candidate['minimum_ipk'], 2) }} IPK</p>
                                    <p>{{ $candidate['jumlah_nilai'] }} mata kuliah bernilai</p>
                                </div>
                            </td>
                            <td class="py-4 pr-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $candidate['eligible'] ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200' : 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-200' }}">
                                    {{ $candidate['eligible'] ? 'Layak' : 'Belum Layak' }}
                                </span>
                            </td>
                            <td class="py-4 pr-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $processStatus ? $processBadgeClasses[$processStatus] : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">
                                    {{ $processStatus ? $processLabels[$processStatus] : 'Belum Diproses' }}
                                </span>
                            </td>
                            <td class="py-4 pr-4">
                                @if($record?->wisudaPeriod)
                                    <div class="space-y-1 text-xs text-slate-600 dark:text-slate-300">
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $record->wisudaPeriod->nama }}</p>
                                        <p>{{ optional($record->wisudaPeriod->tanggal_wisuda)->translatedFormat('d M Y') ?? 'Tanggal belum diatur' }}</p>
                                    </div>
                                @else
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Belum ditempatkan.</p>
                                @endif
                            </td>
                            <td class="py-4 pr-4">
                                @if($record)
                                    <div class="space-y-1 text-xs text-slate-600 dark:text-slate-300">
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $record->approver?->name ?? 'Sistem' }}</p>
                                        <p>{{ $record->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</p>
                                        @if($record->wisuda_at)
                                            <p>Wisuda: {{ $record->wisuda_at->translatedFormat('d M Y') }}</p>
                                        @elseif($record->yudisium_at)
                                            <p>Yudisium: {{ $record->yudisium_at->translatedFormat('d M Y') }}</p>
                                        @endif
                                    </div>
                                @else
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Belum ada approval.</p>
                                @endif
                            </td>
                            <td class="py-4 pr-4">
                                <form method="POST" action="{{ route('superadmin.yudisium.update', $mahasiswa) }}" class="space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <div class="grid gap-3">
                                        <select name="status" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                            <option value="draft" @selected(($processStatus ?? 'draft') === 'draft')>Draft</option>
                                            <option value="yudisium" @selected($processStatus === 'yudisium')>Yudisium</option>
                                            <option value="wisuda" @selected($processStatus === 'wisuda')>Wisuda</option>
                                        </select>
                                        <textarea
                                            name="notes"
                                            rows="2"
                                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                            placeholder="Catatan approval atau alasan khusus..."
                                        >{{ old('notes', $record?->notes) }}</textarea>
                                    </div>

                                    @if(! $candidate['eligible'])
                                        <p class="text-xs text-rose-600 dark:text-rose-300">Mahasiswa ini belum memenuhi syarat minimum untuk masuk tahap yudisium/wisuda.</p>
                                    @endif

                                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900 dark:hover:bg-white">
                                        Simpan Status
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center">
                                <div class="mx-auto max-w-md rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-8 dark:border-slate-700 dark:bg-slate-800/70">
                                    <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-200">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 6h16"></path>
                                            <path d="M4 12h10"></path>
                                            <path d="M4 18h8"></path>
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white">Belum ada kandidat yang cocok</h3>
                                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                                        Coba ubah filter program studi, kelayakan, atau proses untuk melihat data yudisium dan wisuda.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Daftar Peserta Wisuda</h2>
                <p class="text-sm text-slate-500 dark:text-slate-400">Kelola penempatan peserta ke periode wisuda dan cetak rekap lulusan resmi.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <form method="GET" action="{{ route('superadmin.yudisium.index') }}" class="flex flex-wrap gap-3">
                    <input type="hidden" name="program_studi_id" value="{{ $selectedProgramStudiId }}">
                    <input type="hidden" name="eligibility" value="{{ $eligibilityFilter }}">
                    <input type="hidden" name="process" value="{{ $processFilter }}">
                    <select name="wisuda_period_id" class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                        <option value="">Semua Periode Wisuda</option>
                        @foreach($wisudaPeriods as $period)
                            <option value="{{ $period->id }}" @selected((string) $selectedWisudaPeriodId === (string) $period->id)>{{ $period->nama }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Filter Peserta
                    </button>
                </form>

                <a href="{{ route('superadmin.yudisium.print', ['wisuda_period_id' => $selectedWisudaPeriodId]) }}" target="_blank" class="inline-flex items-center justify-center rounded-2xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Cetak Rekap Lulusan
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left dark:border-slate-800">
                        <th class="py-3 pr-4">Mahasiswa</th>
                        <th class="py-3 pr-4">Program Studi</th>
                        <th class="py-3 pr-4">Periode Wisuda</th>
                        <th class="py-3 pr-4">Tanggal Wisuda</th>
                        <th class="py-3 pr-4">Penetap</th>
                        <th class="py-3 pr-4">Catatan</th>
                        <th class="py-3 pr-4">Atur Periode</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wisudaParticipants as $record)
                        <tr class="border-b border-slate-100 align-top dark:border-slate-800">
                            <td class="py-4 pr-4">
                                <p class="font-semibold text-slate-900 dark:text-white">{{ $record->mahasiswa?->nama }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $record->mahasiswa?->nim }}</p>
                            </td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">
                                {{ $record->mahasiswa?->programStudi?->nama_prodi ?? '-' }}
                            </td>
                            <td class="py-4 pr-4">
                                @if($record->wisudaPeriod)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-200">
                                        {{ $record->wisudaPeriod->nama }}
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700 dark:bg-rose-900/40 dark:text-rose-200">
                                        Belum Terjadwal
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">
                                {{ $record->wisudaPeriod?->tanggal_wisuda?->translatedFormat('d M Y') ?? '-' }}
                            </td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">
                                {{ $record->approver?->name ?? 'Sistem' }}
                            </td>
                            <td class="py-4 pr-4 text-slate-600 dark:text-slate-300">
                                {{ $record->notes ?: '-' }}
                            </td>
                            <td class="py-4 pr-4">
                                <form method="POST" action="{{ route('superadmin.yudisium.records.assign-period', $record) }}" class="flex gap-3">
                                    @csrf
                                    @method('PATCH')
                                    <select name="wisuda_period_id" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                                        <option value="">Belum dijadwalkan</option>
                                        @foreach($wisudaPeriods as $period)
                                            <option value="{{ $period->id }}" @selected($record->wisuda_period_id === $period->id)>{{ $period->nama }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800 dark:bg-slate-100 dark:text-slate-900">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-500 dark:text-slate-400">
                                Belum ada peserta yang berstatus wisuda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
