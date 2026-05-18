@extends('layouts.operator-informasi')

@section('title', 'Kelola Beranda Kampus')

@section('content')
<div class="space-y-6">
    <section class="rounded-3xl bg-[radial-gradient(circle_at_top_left,_rgba(56,189,248,0.25),_transparent_30%),linear-gradient(135deg,#0f172a_0%,#075985_45%,#0f766e_100%)] p-6 text-white shadow-sm">
        <p class="text-sm text-sky-100">CMS Halaman Utama</p>
        <h1 class="mt-2 text-3xl font-bold">Kelola Beranda Kampus</h1>
        <p class="mt-3 max-w-3xl text-sm text-sky-50/90">
            Perbarui semua informasi publik kampus dari satu tempat tanpa menyentuh kode Blade secara manual.
        </p>
    </section>

    <form method="POST" action="{{ route('operator-informasi.homepage.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PATCH')

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">Hero</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <input type="hidden" name="hero[existing_image_path]" value="{{ data_get($hero, 'image_path') }}">
                <div><label class="text-sm font-medium text-slate-700">Badge</label><input type="text" name="hero[badge]" value="{{ old('hero.badge', data_get($hero, 'badge')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Label Portal</label><input type="text" name="hero[portal_label]" value="{{ old('hero.portal_label', data_get($hero, 'portal_label')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Judul</label><input type="text" name="hero[title]" value="{{ old('hero.title', data_get($hero, 'title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Deskripsi</label><textarea name="hero[description]" rows="4" class="mt-1 w-full rounded-xl border-slate-300">{{ old('hero.description', data_get($hero, 'description')) }}</textarea></div>
                <div><label class="text-sm font-medium text-slate-700">Tombol Utama</label><input type="text" name="hero[primary_label]" value="{{ old('hero.primary_label', data_get($hero, 'primary_label')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">URL Tombol Utama</label><input type="text" name="hero[primary_url]" value="{{ old('hero.primary_url', data_get($hero, 'primary_url')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Tombol Kedua</label><input type="text" name="hero[secondary_label]" value="{{ old('hero.secondary_label', data_get($hero, 'secondary_label')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">URL Tombol Kedua</label><input type="text" name="hero[secondary_url]" value="{{ old('hero.secondary_url', data_get($hero, 'secondary_url')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Judul Area Gambar</label><input type="text" name="hero[image_title]" value="{{ old('hero.image_title', data_get($hero, 'image_title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Caption Area Gambar</label><input type="text" name="hero[image_caption]" value="{{ old('hero.image_caption', data_get($hero, 'image_caption')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Upload Gambar Hero</label><input type="file" name="hero[image]" accept=".jpg,.jpeg,.png,.webp" class="mt-1 w-full rounded-xl border-slate-300"></div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">Tentang Kampus</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <input type="hidden" name="about[existing_image_path]" value="{{ data_get($about, 'image_path') }}">
                <div><label class="text-sm font-medium text-slate-700">Badge</label><input type="text" name="about[badge]" value="{{ old('about.badge', data_get($about, 'badge')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Judul</label><input type="text" name="about[title]" value="{{ old('about.title', data_get($about, 'title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Paragraf 1</label><textarea name="about[intro]" rows="3" class="mt-1 w-full rounded-xl border-slate-300">{{ old('about.intro', data_get($about, 'intro')) }}</textarea></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Paragraf 2</label><textarea name="about[description]" rows="3" class="mt-1 w-full rounded-xl border-slate-300">{{ old('about.description', data_get($about, 'description')) }}</textarea></div>
                <div><label class="text-sm font-medium text-slate-700">Judul Visi</label><input type="text" name="about[vision_title]" value="{{ old('about.vision_title', data_get($about, 'vision_title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Isi Visi</label><textarea name="about[vision_body]" rows="2" class="mt-1 w-full rounded-xl border-slate-300">{{ old('about.vision_body', data_get($about, 'vision_body')) }}</textarea></div>
                <div><label class="text-sm font-medium text-slate-700">Judul Misi</label><input type="text" name="about[mission_title]" value="{{ old('about.mission_title', data_get($about, 'mission_title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Isi Misi</label><textarea name="about[mission_body]" rows="2" class="mt-1 w-full rounded-xl border-slate-300">{{ old('about.mission_body', data_get($about, 'mission_body')) }}</textarea></div>
                <div><label class="text-sm font-medium text-slate-700">Label Highlight</label><input type="text" name="about[highlight_label]" value="{{ old('about.highlight_label', data_get($about, 'highlight_label')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Judul Highlight</label><input type="text" name="about[highlight_title]" value="{{ old('about.highlight_title', data_get($about, 'highlight_title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Judul Area Gambar</label><input type="text" name="about[image_title]" value="{{ old('about.image_title', data_get($about, 'image_title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Caption Area Gambar</label><input type="text" name="about[image_caption]" value="{{ old('about.image_caption', data_get($about, 'image_caption')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Upload Gambar Tentang</label><input type="file" name="about[image]" accept=".jpg,.jpeg,.png,.webp" class="mt-1 w-full rounded-xl border-slate-300"></div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">Program Studi & Statistik</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div><label class="text-sm font-medium text-slate-700">Badge Program Studi</label><input type="text" name="programs[badge]" value="{{ old('programs.badge', data_get($programs, 'badge')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Judul Program Studi</label><input type="text" name="programs[title]" value="{{ old('programs.title', data_get($programs, 'title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Deskripsi Program Studi</label><textarea name="programs[description]" rows="3" class="mt-1 w-full rounded-xl border-slate-300">{{ old('programs.description', data_get($programs, 'description')) }}</textarea></div>
                <div><label class="text-sm font-medium text-slate-700">Label Tautan Prodi</label><input type="text" name="programs[cta_label]" value="{{ old('programs.cta_label', data_get($programs, 'cta_label')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>

                <div><label class="text-sm font-medium text-slate-700">Badge Statistik</label><input type="text" name="statistics[badge]" value="{{ old('statistics.badge', data_get($statistics, 'badge')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Judul Statistik</label><input type="text" name="statistics[title]" value="{{ old('statistics.title', data_get($statistics, 'title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Deskripsi Statistik</label><textarea name="statistics[description]" rows="3" class="mt-1 w-full rounded-xl border-slate-300">{{ old('statistics.description', data_get($statistics, 'description')) }}</textarea></div>
                @for($i = 1; $i <= 4; $i++)
                    <div class="rounded-2xl border border-slate-200 p-4">
                        <p class="text-sm font-semibold text-slate-700">Kartu Statistik {{ $i }}</p>
                        <div class="mt-3 space-y-3">
                            <input type="text" name="statistics_items[{{ $i }}][number]" value="{{ old("statistics_items.$i.number", data_get($statistics, 'items.' . ($i - 1) . '.number')) }}" placeholder="Angka" class="w-full rounded-xl border-slate-300">
                            <input type="text" name="statistics_items[{{ $i }}][label]" value="{{ old("statistics_items.$i.label", data_get($statistics, 'items.' . ($i - 1) . '.label')) }}" placeholder="Judul" class="w-full rounded-xl border-slate-300">
                            <textarea name="statistics_items[{{ $i }}][description]" rows="2" placeholder="Keterangan" class="w-full rounded-xl border-slate-300">{{ old("statistics_items.$i.description", data_get($statistics, 'items.' . ($i - 1) . '.description')) }}</textarea>
                        </div>
                    </div>
                @endfor
                <div><label class="text-sm font-medium text-slate-700">Akreditasi</label><input type="text" name="statistics[accreditation_title]" value="{{ old('statistics.accreditation_title', data_get($statistics, 'accreditation_title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Kerjasama</label><input type="text" name="statistics[partnership_title]" value="{{ old('statistics.partnership_title', data_get($statistics, 'partnership_title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Layanan</label><input type="text" name="statistics[service_title]" value="{{ old('statistics.service_title', data_get($statistics, 'service_title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">Berita & Footer</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div><label class="text-sm font-medium text-slate-700">Badge Berita</label><input type="text" name="news[badge]" value="{{ old('news.badge', data_get($news, 'badge')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Judul Berita</label><input type="text" name="news[title]" value="{{ old('news.title', data_get($news, 'title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Deskripsi Berita</label><textarea name="news[description]" rows="3" class="mt-1 w-full rounded-xl border-slate-300">{{ old('news.description', data_get($news, 'description')) }}</textarea></div>
                <div><label class="text-sm font-medium text-slate-700">Label Tombol Berita</label><input type="text" name="news[button_label]" value="{{ old('news.button_label', data_get($news, 'button_label')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">URL Tombol Berita</label><input type="text" name="news[button_url]" value="{{ old('news.button_url', data_get($news, 'button_url')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
            </div>

            <div class="mt-6 grid gap-4 lg:grid-cols-3">
                @for($i = 1; $i <= 3; $i++)
                    <div class="rounded-2xl border border-slate-200 p-4">
                        <input type="hidden" name="news_items[{{ $i }}][existing_image_path]" value="{{ data_get($news, 'items.' . ($i - 1) . '.image_path') }}">
                        <p class="text-sm font-semibold text-slate-700">Item Berita {{ $i }}</p>
                        <div class="mt-3 space-y-3">
                            <input type="text" name="news_items[{{ $i }}][category]" value="{{ old("news_items.$i.category", data_get($news, 'items.' . ($i - 1) . '.category')) }}" placeholder="Kategori" class="w-full rounded-xl border-slate-300">
                            <input type="text" name="news_items[{{ $i }}][title]" value="{{ old("news_items.$i.title", data_get($news, 'items.' . ($i - 1) . '.title')) }}" placeholder="Judul" class="w-full rounded-xl border-slate-300">
                            <input type="text" name="news_items[{{ $i }}][date]" value="{{ old("news_items.$i.date", data_get($news, 'items.' . ($i - 1) . '.date')) }}" placeholder="Tanggal" class="w-full rounded-xl border-slate-300">
                            <textarea name="news_items[{{ $i }}][summary]" rows="3" placeholder="Ringkasan" class="w-full rounded-xl border-slate-300">{{ old("news_items.$i.summary", data_get($news, 'items.' . ($i - 1) . '.summary')) }}</textarea>
                            <input type="text" name="news_items[{{ $i }}][url]" value="{{ old("news_items.$i.url", data_get($news, 'items.' . ($i - 1) . '.url')) }}" placeholder="URL Berita" class="w-full rounded-xl border-slate-300">
                            <input type="file" name="news_images[{{ $i }}]" accept=".jpg,.jpeg,.png,.webp" class="w-full rounded-xl border-slate-300">
                        </div>
                    </div>
                @endfor
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <div><label class="text-sm font-medium text-slate-700">Nama Brand Footer</label><input type="text" name="footer[brand_name]" value="{{ old('footer.brand_name', data_get($footer, 'brand_name')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Kota Footer</label><input type="text" name="footer[brand_city]" value="{{ old('footer.brand_city', data_get($footer, 'brand_city')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Deskripsi Footer</label><textarea name="footer[description]" rows="3" class="mt-1 w-full rounded-xl border-slate-300">{{ old('footer.description', data_get($footer, 'description')) }}</textarea></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Alamat Footer</label><textarea name="footer[address]" rows="2" class="mt-1 w-full rounded-xl border-slate-300">{{ old('footer.address', data_get($footer, 'address')) }}</textarea></div>
                <div><label class="text-sm font-medium text-slate-700">Email Footer</label><input type="email" name="footer[email]" value="{{ old('footer.email', data_get($footer, 'email')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Telepon Footer</label><input type="text" name="footer[phone]" value="{{ old('footer.phone', data_get($footer, 'phone')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Copyright Footer</label><input type="text" name="footer[copyright_text]" value="{{ old('footer.copyright_text', data_get($footer, 'copyright_text')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">CTA Portal</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div><label class="text-sm font-medium text-slate-700">Badge CTA</label><input type="text" name="cta[badge]" value="{{ old('cta.badge', data_get($cta, 'badge')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Judul CTA</label><input type="text" name="cta[title]" value="{{ old('cta.title', data_get($cta, 'title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div class="md:col-span-2"><label class="text-sm font-medium text-slate-700">Deskripsi CTA</label><textarea name="cta[description]" rows="3" class="mt-1 w-full rounded-xl border-slate-300">{{ old('cta.description', data_get($cta, 'description')) }}</textarea></div>
                <div><label class="text-sm font-medium text-slate-700">Tombol Utama CTA</label><input type="text" name="cta[primary_label]" value="{{ old('cta.primary_label', data_get($cta, 'primary_label')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">URL Tombol Utama CTA</label><input type="text" name="cta[primary_url]" value="{{ old('cta.primary_url', data_get($cta, 'primary_url')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Tombol Kedua CTA</label><input type="text" name="cta[secondary_label]" value="{{ old('cta.secondary_label', data_get($cta, 'secondary_label')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">URL Tombol Kedua CTA</label><input type="text" name="cta[secondary_url]" value="{{ old('cta.secondary_url', data_get($cta, 'secondary_url')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Judul Panel Fitur</label><input type="text" name="cta[panel_title]" value="{{ old('cta.panel_title', data_get($cta, 'panel_title')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                <div><label class="text-sm font-medium text-slate-700">Highlight CTA</label><input type="text" name="cta[highlight_text]" value="{{ old('cta.highlight_text', data_get($cta, 'highlight_text')) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                @for($i = 1; $i <= 6; $i++)
                    <div><label class="text-sm font-medium text-slate-700">Fitur CTA {{ $i }}</label><input type="text" name="cta_features[{{ $i }}]" value="{{ old("cta_features.$i", data_get($cta, 'features.' . ($i - 1))) }}" class="mt-1 w-full rounded-xl border-slate-300"></div>
                @endfor
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                Simpan Semua Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
