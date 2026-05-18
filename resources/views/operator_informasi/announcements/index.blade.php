@extends('layouts.operator-informasi')

@section('title', 'Pengumuman Kampus')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-sm lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-slate-500">CMS Kampus</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Pengumuman Kampus</h1>
            <p class="mt-2 max-w-3xl text-sm text-slate-600">Kelola pengumuman resmi, informasi penting, tenggat, dan pemberitahuan yang perlu cepat terlihat di homepage kampus.</p>
        </div>
        <a href="{{ route('operator-informasi.announcements.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
            Tambah Pengumuman
        </a>
    </section>

    <section class="grid gap-5 lg:grid-cols-2">
        @forelse($announcements as $announcement)
            <article class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-black text-sky-700">{{ $announcement->audience }}</span>
                    <span class="rounded-full px-3 py-1 text-xs font-black {{ $announcement->status === 'published' ? 'bg-emerald-100 text-emerald-700' : ($announcement->status === 'scheduled' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-600') }}">
                        {{ \App\Models\CampusAnnouncement::statusOptions()[$announcement->status] ?? ucfirst($announcement->status) }}
                    </span>
                    @if($announcement->is_pinned)
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-black text-amber-700">Pinned</span>
                    @endif
                </div>
                <h2 class="mt-4 text-2xl font-black text-slate-900">{{ $announcement->title }}</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $announcement->summary }}</p>
                <div class="mt-4 flex flex-wrap gap-4 text-sm text-slate-500">
                    <span>Publikasi: {{ optional($announcement->published_at)->translatedFormat('d F Y H:i') }}</span>
                    <span>Kedaluwarsa: {{ optional($announcement->expires_at)->translatedFormat('d F Y H:i') ?: '-' }}</span>
                </div>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('kampus.announcements.show', $announcement) }}" target="_blank" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">Lihat Publik</a>
                    <a href="{{ route('operator-informasi.announcements.edit', $announcement) }}" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">Edit</a>
                    <form action="{{ route('operator-informasi.announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Arsipkan pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-2xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50">Arsipkan</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-[2rem] border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500 lg:col-span-2">
                Belum ada pengumuman kampus.
            </div>
        @endforelse
    </section>

    <section class="rounded-3xl border border-slate-200 bg-sky-50 p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800">Workflow Pengumuman</h2>
        <div class="mt-3 grid gap-3 text-sm text-slate-600 md:grid-cols-3">
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Draft</p>
                <p class="mt-1">Dipakai untuk konsep awal dan belum tampil di publik.</p>
            </div>
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Scheduled</p>
                <p class="mt-1">Akan tayang otomatis saat tanggal publikasi sudah tiba.</p>
            </div>
            <div class="rounded-2xl bg-white p-4">
                <p class="font-semibold text-slate-800">Published</p>
                <p class="mt-1">Tayang langsung, cocok untuk informasi resmi yang harus segera dibaca.</p>
            </div>
        </div>
    </section>
</div>
@endsection
