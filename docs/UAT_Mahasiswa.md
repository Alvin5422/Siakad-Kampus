# UAT Mahasiswa SIAKAD STIKS

Dokumen ini dipakai untuk pengujian manual role `Mahasiswa` dari sudut pandang pengguna akhir. Pengujian harus dijalankan seperti mahasiswa sungguhan: login, ambil KRS, masuk kelas, melihat materi, mengumpulkan tugas, mengisi presensi, lalu memeriksa KHS dan transkrip.

## Tujuan UAT Role Mahasiswa

Pastikan mahasiswa dapat:
- login dan melihat dashboard pribadi
- membuka KRS Online dan mengajukan KRS
- melihat hanya kelas miliknya sendiri
- mengakses materi dan video pembelajaran
- mengumpulkan tugas
- mengisi atau memeriksa presensi
- melihat KHS dan transkrip
- tidak melihat data mahasiswa lain

## Akun Tester

- Email: `tester.mahasiswa@stiks.local`
- Password: `Mahasiswa123!`

## Identitas Pengujian

- Tanggal:
- Nama Penguji:
- Lingkungan:
- URL Aplikasi:
- Browser:
- Catatan Awal:

## Aturan Pengujian

1. Jalankan seperti mahasiswa sungguhan.
2. Jangan hanya membuka halaman.
3. Upload file sungguhan saat uji tugas.
4. Cek hasil setelah simpan, submit, atau refresh.
5. Catat jika ada data yang seharusnya milik mahasiswa lain tetapi terlihat.

## Status Hasil

- `[ ]` Lulus
- `[ ]` Gagal
- `[ ]` Perlu Perbaikan
- `[ ]` Tidak Diuji

## Bagian 1. Login, Dashboard, dan Akses Dasar

## 1.1 Login Mahasiswa

Langkah uji:
1. Buka halaman login.
2. Masukkan email mahasiswa.
3. Masukkan password.
4. Klik `Login`.

Checklist:
- `[ ]` login berhasil
- `[ ]` redirect ke dashboard mahasiswa benar
- `[ ]` sidebar mahasiswa tampil

Catatan:

## 1.2 Dashboard Mahasiswa

Langkah uji:
1. Buka dashboard.
2. Periksa status KRS.
3. Periksa status periode KRS.
4. Periksa kelas hari ini.
5. Periksa tugas terdekat.
6. Periksa ringkasan dosen wali atau kontak akademik.

Checklist:
- `[ ]` status KRS tampil
- `[ ]` periode KRS tampil
- `[ ]` kelas hari ini tampil
- `[ ]` tugas terdekat tampil
- `[ ]` kontak akademik tampil

Catatan:

## 1.3 Hak Akses

Checklist:
- `[ ]` mahasiswa tidak bisa membuka halaman superadmin
- `[ ]` mahasiswa tidak bisa membuka halaman BAAK
- `[ ]` mahasiswa tidak bisa membuka halaman dosen

Catatan:

## Bagian 2. KRS Online

## 2.1 Buka Halaman KRS

Langkah uji:
1. Buka `KRS Online`.
2. Periksa semester aktif.
3. Periksa daftar kelas yang bisa diambil.

Checklist:
- `[ ]` halaman KRS terbuka
- `[ ]` semester aktif tampil
- `[ ]` daftar kelas tampil

Catatan:

## 2.2 Simpan Draft KRS

Langkah uji:
1. Pilih satu atau lebih kelas.
2. Simpan draft.
3. Refresh halaman.

Checklist:
- `[ ]` kelas bisa dipilih
- `[ ]` draft tersimpan
- `[ ]` draft tetap ada setelah refresh

Catatan:

## 2.3 Ajukan KRS

Langkah uji:
1. Ajukan draft KRS.
2. Periksa status akhir.

Checklist:
- `[ ]` KRS bisa diajukan
- `[ ]` status berubah menjadi `diajukan` bila workflow aktif

Catatan:

## 2.4 Lock Periode KRS

Langkah uji:
1. Uji akses KRS saat periode ditutup jika tersedia skenarionya.
2. Coba simpan atau ubah KRS.

Checklist:
- `[ ]` perubahan KRS ditolak saat periode tutup
- `[ ]` pesan yang muncul jelas

Catatan:

## 2.5 Validasi Aturan KRS

Checklist:
- `[ ]` kelas duplikat tidak bisa dipilih ganda
- `[ ]` kelas penuh tidak bisa dipilih
- `[ ]` aturan prodi atau aturan sistem lain berjalan

Catatan:

## Bagian 3. Ruang Kelas

## 3.1 Daftar Kelas

Langkah uji:
1. Buka `Ruang Kelas`.
2. Cocokkan daftar kelas dengan KRS mahasiswa.

Checklist:
- `[ ]` hanya kelas milik mahasiswa yang tampil
- `[ ]` tidak ada kelas asing

Catatan:

## 3.2 Detail Kelas

Langkah uji:
1. Buka satu kelas.
2. Periksa identitas dosen pengampu.
3. Periksa kontak akademik atau profil ringkas dosen bila ada.

Checklist:
- `[ ]` detail kelas terbuka
- `[ ]` identitas dosen tampil
- `[ ]` profil ringkas dosen tampil bila fitur aktif

Catatan:

## Bagian 4. Materi Kuliah

## 4.1 Lihat Materi

Langkah uji:
1. Masuk ke kelas.
2. Buka `Materi`.
3. Periksa daftar materi.
4. Buka salah satu materi.

Checklist:
- `[ ]` daftar materi tampil
- `[ ]` judul dan deskripsi materi tampil

Catatan:

## 4.2 Akses File, Video, dan Referensi

Langkah uji:
1. Unduh satu file materi jika ada.
2. Coba buka video pembelajaran jika ada.
3. Coba buka link referensi jika ada.

Checklist:
- `[ ]` file materi bisa diakses
- `[ ]` video pembelajaran bisa diakses
- `[ ]` link referensi bisa dibuka

Catatan:

## Bagian 5. Tugas

## 5.1 Lihat Tugas

Langkah uji:
1. Buka `Tugas`.
2. Pilih salah satu tugas.
3. Baca deskripsi dan deadline.

Checklist:
- `[ ]` daftar tugas tampil
- `[ ]` deadline tampil jelas
- `[ ]` instruksi tugas tampil jelas

Catatan:

## 5.2 Kumpul Tugas

Langkah uji:
1. Siapkan file jawaban.
2. Upload file.
3. Simpan.
4. Refresh halaman.

Checklist:
- `[ ]` upload file berhasil
- `[ ]` status pengumpulan berubah
- `[ ]` data tetap ada setelah refresh

Catatan:

## 5.3 Upload Ulang Tugas

Langkah uji:
1. Upload ulang dengan file baru jika sistem mengizinkan.
2. Simpan.

Checklist:
- `[ ]` upload ulang berhasil
- `[ ]` status tetap konsisten

Catatan:

## 5.4 Validasi Error Tugas

Checklist:
- `[ ]` file tidak valid ditolak dengan pesan jelas
- `[ ]` pengumpulan kosong ditolak bila diwajibkan

Catatan:

## Bagian 6. Presensi

## 6.1 Lihat Presensi

Langkah uji:
1. Buka menu presensi atau presensi di kelas.
2. Periksa riwayat presensi.

Checklist:
- `[ ]` riwayat presensi tampil
- `[ ]` status hadir, izin, atau alpa mudah dibaca

Catatan:

## 6.2 Isi Presensi

Langkah uji:
1. Saat sesi dibuka, isi presensi.
2. Simpan.
3. Refresh halaman.

Checklist:
- `[ ]` presensi bisa diisi jika sesi aktif
- `[ ]` hasil presensi tersimpan
- `[ ]` data tetap ada setelah refresh

Catatan:

## Bagian 7. KHS

## 7.1 Tampilkan KHS

Langkah uji:
1. Buka `KHS`.
2. Pilih semester bila perlu.
3. Tampilkan hasil.

Checklist:
- `[ ]` halaman KHS terbuka
- `[ ]` data semester tampil
- `[ ]` daftar nilai tampil
- `[ ]` IPS tampil bila ada

Catatan:

## 7.2 Cetak KHS

Checklist:
- `[ ]` cetak KHS berhasil
- `[ ]` PDF dapat dibuka

Catatan:

## Bagian 8. Transkrip

## 8.1 Tampilkan Transkrip

Langkah uji:
1. Buka `Transkrip`.
2. Periksa daftar mata kuliah lulus.
3. Periksa total SKS dan IPK.

Checklist:
- `[ ]` halaman transkrip terbuka
- `[ ]` daftar mata kuliah tampil
- `[ ]` total SKS tampil
- `[ ]` IPK tampil

Catatan:

## 8.2 Cetak Transkrip

Checklist:
- `[ ]` cetak transkrip berhasil
- `[ ]` PDF dapat dibuka

Catatan:

## Bagian 9. Profil dan Akun

## 9.1 Profil

Langkah uji:
1. Buka `Profil`.
2. Periksa identitas akun.
3. Periksa biodata yang ditampilkan.

Checklist:
- `[ ]` halaman profil terbuka
- `[ ]` data akun tampil
- `[ ]` biodata tampil

Catatan:

## 9.2 Edit Profil dan Ganti Password

Checklist:
- `[ ]` edit profil berhasil bila diizinkan
- `[ ]` ganti password berhasil
- `[ ]` logout berhasil

Catatan:

## Bagian 10. Direktori dan Kontak Kampus

Langkah uji:
1. Klik profil dosen wali atau kontak akademik jika ada.
2. Klik profil BAAK jika ada.
3. Klik profil superadmin atau kontak sistem jika ada.

Checklist:
- `[ ]` profil internal yang dibuka sesuai
- `[ ]` kontak yang tampil relevan
- `[ ]` data sensitif yang tidak semestinya tidak terlihat

Catatan:

## Bagian 11. UI Desktop dan Mobile

Checklist:
- `[ ]` tampilan desktop rapi
- `[ ]` upload tugas nyaman dilakukan
- `[ ]` tampilan mobile masih nyaman dipakai

Catatan:

## Ringkasan Temuan

### Bug atau Kendala
- 1.
- 2.
- 3.

### Dampak Pengguna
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
