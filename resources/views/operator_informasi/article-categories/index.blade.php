@extends('layouts.operator-informasi')

@section('title', 'Kategori Artikel')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-sm lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm text-slate-500">Struktur Editorial</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Kategori Artikel</h1>
            <p class="mt-2 max-w-3xl text-sm text-slate-600">Gunakan kategori untuk merapikan berita kampus seperti prestasi, akademik, pengumuman kegiatan, dan kerja sama institusi.</p>
        </div>
        <a href="{{ route('operator-informasi.article-categories.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
            Tambah Kategori
        </a>
    </section>

    <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left font-bold text-slate-600">Nama</th>
                        <th class="px-6 py-4 text-left font-bold text-slate-600">Slug</th>
                        <th class="px-6 py-4 text-left font-bold text-slate-600">Status</th>
                        <th class="px-6 py-4 text-left font-bold text-slate-600">Urutan</th>
                        <th class="px-6 py-4 text-left font-bold text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($categories as $category)
                        <tr>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ $category->name }}</p>
                                @if($category->description)
                                    <p class="mt-1 text-slate-500">{{ $category->description }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $category->slug }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-black {{ $category->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                    {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $category->sort_order }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('operator-informasi.article-categories.edit', $category) }}" class="rounded-2xl border border-slate-200 px-3 py-2 font-semibold text-slate-700 transition hover:border-sky-300 hover:bg-sky-50">Edit</a>
                                    <form action="{{ route('operator-informasi.article-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Arsipkan kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-2xl border border-rose-200 px-3 py-2 font-semibold text-rose-700 transition hover:bg-rose-50">Arsipkan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada kategori artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
