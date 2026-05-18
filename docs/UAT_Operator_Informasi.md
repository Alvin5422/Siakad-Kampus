# UAT Operator Informasi SIAKAD STIKS

Dokumen ini dipakai untuk pengujian manual role `operator_informasi`. Fokus dokumen ini adalah memastikan tim pengelola konten kampus dapat mengubah homepage, banner, artikel, pengumuman, dan galeri secara aman, rapi, dan sesuai workflow publish.

## Tujuan UAT Role Operator Informasi

Pastikan operator informasi dapat:
- login dan masuk ke dashboard konten
- mengelola homepage kampus
- mengelola banner
- mengelola kategori artikel
- mengelola artikel dan pengumuman
- mengelola galeri kampus
- memakai alur `draft`, `scheduled`, dan `published`
- tidak dapat masuk ke modul akademik inti

## Akun Tester

- Email: `tester.informasi@stiks.local`
- Password: `Informasi123!`

## Identitas Pengujian

- Tanggal:
- Nama Penguji:
- Lingkungan:
- URL Aplikasi:
- Browser:
- Catatan Awal:

## Aturan Pengujian

1. Jangan hanya membuka form.
2. Ubah isi sungguhan lalu cek hasilnya di halaman publik.
3. Gunakan sampel gambar yang realistis.
4. Catat jika konten `draft` atau `scheduled` bocor ke publik.
5. Catat jika hasil tampilan publik rusak di desktop atau mobile.

## Status Hasil

- `[ ]` Lulus
- `[ ]` Gagal
- `[ ]` Perlu Perbaikan
- `[ ]` Tidak Diuji

## Bagian 1. Login, Dashboard, dan Hak Akses

## 1.1 Login Operator Informasi

Langkah uji:
1. Buka halaman login.
2. Masukkan email operator informasi.
3. Masukkan password.
4. Klik `Login`.

Checklist:
- `[ ]` login berhasil
- `[ ]` redirect ke dashboard operator informasi benar
- `[ ]` sidebar operator informasi tampil

Catatan:

## 1.2 Dashboard Konten

Langkah uji:
1. Buka dashboard operator informasi.
2. Periksa statistik banner, artikel, pengumuman, dan galeri.
3. Klik satu shortcut modul.

Checklist:
- `[ ]` statistik konten tampil
- `[ ]` shortcut modul bekerja

Catatan:

## 1.3 Proteksi Role

Checklist:
- `[ ]` operator informasi tidak bisa membuka halaman superadmin
- `[ ]` operator informasi tidak bisa membuka halaman BAAK
- `[ ]` operator informasi tidak bisa membuka halaman dosen
- `[ ]` operator informasi tidak bisa membuka halaman mahasiswa

Catatan:

## Bagian 2. Kelola Beranda Kampus

## 2.1 Hero

Langkah uji:
1. Buka `Kelola Beranda`.
2. Ubah badge hero.
3. Ubah judul hero.
4. Ubah deskripsi hero.
5. Ubah label tombol atau link bila tersedia.
6. Simpan.
7. Buka homepage publik.

Checklist:
- `[ ]` badge hero bisa diubah
- `[ ]` judul hero bisa diubah
- `[ ]` deskripsi hero bisa diubah
- `[ ]` tombol hero bisa diubah
- `[ ]` hasil tampil di homepage

Catatan:

## 2.2 Tentang Kampus

Checklist:
- `[ ]` judul bisa diubah
- `[ ]` intro bisa diubah
- `[ ]` deskripsi bisa diubah
- `[ ]` visi bisa diubah
- `[ ]` misi bisa diubah
- `[ ]` hasil tampil di halaman publik

Catatan:

## 2.3 Statistik, CTA, dan Footer

Checklist:
- `[ ]` statistik bisa diubah
- `[ ]` CTA bisa diubah
- `[ ]` footer bisa diubah
- `[ ]` perubahan tampil di halaman publik

Catatan:

## Bagian 3. Banner Kampus

## 3.1 Tambah Banner

Langkah uji:
1. Buka `Banner`.
2. Tambah 1 banner.
3. Upload gambar.
4. Isi judul atau deskripsi jika ada.
5. Simpan sebagai `draft`.

Checklist:
- `[ ]` tambah banner berhasil
- `[ ]` gambar berhasil diupload
- `[ ]` banner draft tersimpan

Catatan:

## 3.2 Workflow Banner

Langkah uji:
1. Pastikan banner `draft` tidak tampil di homepage.
2. Ubah menjadi `scheduled` bila fitur tersedia.
3. Pastikan tidak tampil sebelum waktunya.
4. Ubah menjadi `published`.
5. Buka homepage publik.

Checklist:
- `[ ]` banner draft tidak tampil publik
- `[ ]` banner scheduled tidak bocor sebelum waktunya
- `[ ]` banner published tampil di homepage

Catatan:

## 3.3 Validasi Media Banner

Checklist:
- `[ ]` validasi rasio atau ukuran gambar bekerja
- `[ ]` banner tetap proporsional di publik

Catatan:

## Bagian 4. Kategori Artikel

## 4.1 Tambah dan Edit Kategori

Langkah uji:
1. Buka `Kategori Artikel`.
2. Tambah 1 kategori.
3. Edit kategori itu.
4. Simpan.

Checklist:
- `[ ]` tambah kategori berhasil
- `[ ]` edit kategori berhasil
- `[ ]` kategori tampil di form artikel

Catatan:

## Bagian 5. Artikel

## 5.1 Tambah Artikel

Langkah uji:
1. Buka `Artikel`.
2. Tambah 1 artikel.
3. Pilih kategori.
4. Isi judul.
5. Isi slug.
6. Isi konten.
7. Isi meta title dan meta description.
8. Upload cover.
9. Simpan sebagai `draft`.

Checklist:
- `[ ]` tambah artikel berhasil
- `[ ]` slug tersimpan
- `[ ]` meta title tersimpan
- `[ ]` meta description tersimpan
- `[ ]` cover berhasil diupload

Catatan:

## 5.2 Workflow Artikel

Langkah uji:
1. Pastikan artikel `draft` tidak tampil publik.
2. Ubah artikel menjadi `scheduled`.
3. Pastikan tidak tampil sebelum waktunya.
4. Ubah menjadi `published`.
5. Buka halaman publik artikel.

Checklist:
- `[ ]` artikel draft tidak tampil publik
- `[ ]` artikel scheduled tidak bocor sebelum waktunya
- `[ ]` artikel published tampil publik

Catatan:

## 5.3 Kualitas Tampilan Artikel

Checklist:
- `[ ]` cover tampil proporsional
- `[ ]` judul tampil rapi
- `[ ]` meta tidak merusak tampilan

Catatan:

## Bagian 6. Pengumuman

## 6.1 Tambah Pengumuman

Langkah uji:
1. Buka `Pengumuman`.
2. Tambah 1 pengumuman.
3. Isi judul, isi, slug, dan meta bila tersedia.
4. Simpan sebagai draft.

Checklist:
- `[ ]` tambah pengumuman berhasil
- `[ ]` slug tersimpan
- `[ ]` meta tersimpan

Catatan:

## 6.2 Workflow Pengumuman

Checklist:
- `[ ]` pengumuman draft tidak tampil
- `[ ]` pengumuman scheduled tidak tampil sebelum waktunya
- `[ ]` pengumuman published tampil publik
- `[ ]` pengumuman pinned tampil prioritas jika fitur aktif

Catatan:

## Bagian 7. Galeri Kampus

## 7.1 Tambah Galeri

Langkah uji:
1. Buka `Galeri`.
2. Upload 1 foto.
3. Isi judul dan deskripsi.
4. Simpan.

Checklist:
- `[ ]` tambah foto galeri berhasil
- `[ ]` foto tampil di daftar

Catatan:

## 7.2 Edit Galeri

Checklist:
- `[ ]` edit foto galeri berhasil
- `[ ]` perubahan tampil setelah disimpan

Catatan:

## 7.3 Validasi Media Galeri

Checklist:
- `[ ]` validasi rasio 4:3 berjalan
- `[ ]` foto tampil proporsional di publik

Catatan:

## Bagian 8. Halaman Publik Kampus

Langkah uji:
1. Buka homepage publik.
2. Buka halaman artikel.
3. Buka halaman pengumuman.
4. Buka halaman galeri.
5. Cek tampilan di desktop dan mobile.

Checklist:
- `[ ]` homepage publik tampil rapi
- `[ ]` artikel tampil rapi
- `[ ]` pengumuman tampil rapi
- `[ ]` galeri tampil rapi

Catatan:

## Bagian 9. UI, Search, dan Navigasi Panel CMS

Periksa:
- form panjang masih nyaman dipakai
- tombol simpan jelas
- search atau filter bila tersedia berjalan
- tidak ada link buntu

Checklist:
- `[ ]` panel CMS rapi
- `[ ]` form nyaman dipakai
- `[ ]` link dan tombol bekerja

Catatan:

## Ringkasan Temuan

### Bug atau Kendala
- 1.
- 2.
- 3.

### Dampak Konten Publik
- 1.
- 2.
- 3.

### Rekomendasi
- 1.
- 2.
- 3.

## Persetujuan Akhir

- Penguji:
- Tanggal:
- Status akhir:
  - `[ ]` Siap dipakai
  - `[ ]` Perlu revisi kecil
  - `[ ]` Belum layak dipakai
