@extends('layouts.operator-informasi')

@section('title', $mode === 'create' ? 'Tambah Pengumuman Kampus' : 'Edit Pengumuman Kampus')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-white p-6 shadow-sm">
        <h1 class="text-3xl font-bold text-slate-900">{{ $mode === 'create' ? 'Tambah Pengumuman Kampus' : 'Edit Pengumuman Kampus' }}</h1>
        <p class="mt-2 text-sm text-slate-600">Pengumuman cocok untuk informasi resmi yang perlu segera terlihat oleh pengunjung website kampus.</p>
    </section>

    <form action="{{ $mode === 'create' ? route('operator-informasi.announcements.store') : route('operator-informasi.announcements.update', $announcement) }}" method="POST" class="rounded-3xl bg-white p-6 shadow-sm">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Judul Pengumuman</span>
                <input type="text" name="title" value="{{ old('title', $announcement->title) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Slug URL</span>
                <input type="text" name="slug" value="{{ old('slug', $announcement->slug) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                <p class="text-xs text-slate-500">Kosongkan jika ingin otomatis mengikuti judul pengumuman.</p>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Audience</span>
                <input type="text" name="audience" value="{{ old('audience', $announcement->audience) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Tanggal Publikasi</span>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($announcement->published_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Status Editorial</span>
                <select name="status" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                    @foreach(\App\Models\CampusAnnouncement::statusOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('status', $announcement->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Ringkasan</span>
                <textarea name="summary" rows="4" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>{{ old('summary', $announcement->summary) }}</textarea>
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Isi Pengumuman</span>
                <textarea name="body" rows="12" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>{{ old('body', $announcement->body) }}</textarea>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Berakhir Pada</span>
                <input type="datetime-local" name="expires_at" value="{{ old('expires_at', optional($announcement->expires_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">SEO Meta Title</span>
                <input type="text" name="meta_title" value="{{ old('meta_title', $announcement->meta_title) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">SEO Meta Description</span>
                <textarea name="meta_description" rows="3" class="w-full rounded-2xl border border-slate-300 px-4 py-3">{{ old('meta_description', $announcement->meta_description) }}</textarea>
            </label>
        </div>

        <div class="mt-6 flex flex-wrap gap-6">
            <label class="inline-flex items-center gap-3 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_pinned" value="1" {{ old('is_pinned', $announcement->is_pinned) ? 'checked' : '' }}>
                Jadikan pinned
            </label>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('operator-informasi.announcements.index') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700">Kembali</a>
            <button type="submit" class="rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">Simpan Pengumuman</button>
        </div>

        <div class="mt-8 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-slate-600">
            <p class="font-semibold text-slate-800">Panduan Publish</p>
            <p class="mt-2">Pengumuman `draft` aman untuk disiapkan dulu. Gunakan `scheduled` bila ingin tayang otomatis sesuai jam tertentu, dan `published` untuk informasi resmi yang harus langsung muncul.</p>
        </div>
    </form>
</div>
@endsection
