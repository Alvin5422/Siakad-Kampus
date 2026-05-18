@extends('layouts.operator-informasi')

@section('title', 'Dashboard Operator Informasi')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-[radial-gradient(circle_at_top_left,_rgba(56,189,248,0.25),_transparent_30%),linear-gradient(135deg,#0f172a_0%,#075985_45%,#0f766e_100%)] p-6 text-white shadow-sm">
        <p class="text-sm text-sky-100">Panel Informasi Publik</p>
        <h1 class="mt-2 text-3xl font-bold">Dashboard Operator Informasi</h1>
        <p class="mt-3 max-w-3xl text-sm text-sky-50/90">
            Role ini bertugas khusus mengelola halaman utama kampus: banner, profil kampus, statistik, berita, CTA portal, dan footer.
        </p>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Nama Kampus</p>
            <p class="mt-3 text-2xl font-extrabold text-slate-900">{{ $campusName }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Berita Aktif</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900">{{ $newsCount }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Statistik Tampil</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900">{{ $statCount }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Program Studi Aktif</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900">{{ $programCount }}</p>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Banner Aktif</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900">{{ $bannerCount }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Artikel Terbit</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900">{{ $articleCount }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Pengumuman Aktif</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900">{{ $announcementCount }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Foto Galeri</p>
            <p class="mt-3 text-4xl font-extrabold text-slate-900">{{ $galleryCount }}</p>
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Ringkasan Konten Hero</h2>
                <p class="text-sm text-slate-500">Ini bagian paling depan yang pertama kali dilihat pengunjung website kampus.</p>
            </div>
            <a href="{{ route('operator-informasi.homepage.edit') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                Kelola Beranda Kampus
            </a>
        </div>

        <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <p class="text-xs uppercase tracking-[0.2em] text-slate-500">{{ data_get($heroContent, 'badge') }}</p>
            <h3 class="mt-2 text-2xl font-bold text-slate-900">{{ data_get($heroContent, 'title') }}</h3>
            <p class="mt-3 text-sm text-slate-600">{{ data_get($heroContent, 'description') }}</p>
        </div>
    </section>

    <section class="grid gap-4 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">Modul Konten Publik</h2>
            <p class="mt-2 text-sm text-slate-500">Operator informasi kini menangani halaman utama secara lebih profesional lewat modul terpisah.</p>
            <div class="mt-5 grid gap-3">
                <a href="{{ route('operator-informasi.banners.index') }}" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">
                    Kelola Banner Kampus
                </a>
                <a href="{{ route('operator-informasi.articles.index') }}" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">
                    Kelola Berita & Artikel
                </a>
                <a href="{{ route('operator-informasi.announcements.index') }}" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">
                    Kelola Pengumuman
                </a>
                <a href="{{ route('operator-informasi.galleries.index') }}" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">
                    Kelola Galeri Kampus
                </a>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">Alur Kerja yang Disarankan</h2>
            <div class="mt-5 space-y-4 text-sm text-slate-600">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="font-semibold text-slate-800">1. Banner</p>
                    <p class="mt-1">Pakai untuk kampanye PMB, kegiatan besar kampus, atau sorotan utama semester berjalan.</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="font-semibold text-slate-800">2. Artikel</p>
                    <p class="mt-1">Gunakan untuk berita lengkap, prestasi, liputan kegiatan, dan artikel institusi yang bisa dibaca publik.</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="font-semibold text-slate-800">3. Pengumuman</p>
                    <p class="mt-1">Gunakan untuk informasi penting, tenggat, dan pemberitahuan resmi yang butuh visibilitas cepat.</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <p class="font-semibold text-slate-800">4. Galeri</p>
                    <p class="mt-1">Pakai untuk memperkuat citra kampus melalui dokumentasi kegiatan dan suasana akademik yang nyata.</p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
