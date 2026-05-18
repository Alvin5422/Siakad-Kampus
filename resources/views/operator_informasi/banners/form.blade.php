@extends('layouts.operator-informasi')

@section('title', $mode === 'create' ? 'Tambah Banner Kampus' : 'Edit Banner Kampus')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-white p-6 shadow-sm">
        <h1 class="text-3xl font-bold text-slate-900">{{ $mode === 'create' ? 'Tambah Banner Kampus' : 'Edit Banner Kampus' }}</h1>
        <p class="mt-2 text-sm text-slate-600">Banner ini akan menjadi materi visual utama untuk pengunjung halaman depan kampus.</p>
    </section>

    <form action="{{ $mode === 'create' ? route('operator-informasi.banners.store') : route('operator-informasi.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="rounded-3xl bg-white p-6 shadow-sm">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Judul Banner</span>
                <input type="text" name="title" value="{{ old('title', $banner->title) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Subjudul</span>
                <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
            <label class="space-y-2 lg:col-span-2">
                <span class="text-sm font-semibold text-slate-700">Deskripsi Ringkas</span>
                <textarea name="description" rows="4" class="w-full rounded-2xl border border-slate-300 px-4 py-3">{{ old('description', $banner->description) }}</textarea>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Label Tombol</span>
                <input type="text" name="cta_label" value="{{ old('cta_label', $banner->cta_label) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">URL Tombol</span>
                <input type="text" name="cta_url" value="{{ old('cta_url', $banner->cta_url) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Gambar Banner</span>
                <input type="file" name="image" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                <p class="text-xs text-slate-500">Gunakan foto rasio 16:9, minimal 1600 x 900 piksel.</p>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Urutan Tampil</span>
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $banner->sort_order) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3" required>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Status Banner</span>
                <select name="status" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                    @foreach(\App\Models\CampusBanner::statusOptions() as $value => $label)
                        <option value="{{ $value }}" {{ old('status', $banner->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="space-y-2">
                <span class="text-sm font-semibold text-slate-700">Jadwal Tayang</span>
                <input type="datetime-local" name="publish_at" value="{{ old('publish_at', optional($banner->publish_at)->format('Y-m-d\TH:i')) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </label>
        </div>

        <div class="mt-6 flex flex-wrap gap-6">
            <label class="inline-flex items-center gap-3 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $banner->is_featured) ? 'checked' : '' }}>
                Jadikan featured
            </label>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('operator-informasi.banners.index') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700">Kembali</a>
            <button type="submit" class="rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">Simpan Banner</button>
        </div>

        <div class="mt-8 rounded-2xl border border-sky-200 bg-sky-50 p-4 text-sm text-slate-600">
            <p class="font-semibold text-slate-800">Panduan Tayang Banner</p>
            <p class="mt-2">Banner `draft` disiapkan dulu tanpa muncul di publik. Gunakan `scheduled` untuk kampanye PMB atau acara yang harus tayang otomatis di tanggal tertentu. `Published` membuat banner aktif langsung, kecuali jadwal tayangnya masih di masa depan.</p>
        </div>
    </form>
</div>
@endsection
