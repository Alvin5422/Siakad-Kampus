# UAT Dosen SIAKAD STIKS

Dokumen ini dipakai untuk pengujian manual role `Dosen` dengan pendekatan kerja nyata dosen pengampu. Penguji harus benar-benar membuat materi, tugas, presensi, dan nilai, lalu memeriksa hasilnya dari sudut pandang kelas yang benar.

## Tujuan UAT Role Dosen

Pastikan dosen dapat:
- login dan masuk ke dashboard dosen
- melihat hanya kelas yang memang diampu
- mengunggah materi, video, file, dan referensi
- membuat tugas dan memantau pengumpulan
- membuka dan mengelola presensi
- mengisi nilai sesuai aturan periode
- tidak bisa mengakses kelas dosen lain atau modul yang bukan haknya

## Akun Tester

- Email: `tester.dosen@stiks.local`
- Password: `Dosen12345!`

## Identitas Pengujian

- Tanggal:
- Nama Penguji:
- Lingkungan:
- URL Aplikasi:
- Browser:
- Catatan Awal:

## Aturan Pengujian

1. Jangan hanya membuka halaman.
2. Buat data nyata lalu cek hasil akhirnya.
3. Setelah simpan, refresh halaman atau buka ulang detail.
4. Jika fitur tergantung periode nilai, catat status periodenya.
5. Catat bila ada kelas yang tidak sesuai relasi dosen.

## Status Hasil

- `[ ]` Lulus
- `[ ]` Gagal
- `[ ]` Perlu Perbaikan
- `[ ]` Tidak Diuji

## Bagian 1. Login, Dashboard, dan Hak Akses

## 1.1 Login Dosen

Langkah uji:
1. Buka halaman login.
2. Masukkan email dosen.
3. Masukkan password.
4. Klik `Login`.

Checklist:
- `[ ]` login berhasil
- `[ ]` redirect ke dashboard dosen benar
- `[ ]` sidebar dosen tampil

Catatan:

## 1.2 Dashboard Dosen

Langkah uji:
1. Periksa statistik dashboard.
2. Periksa kelas hari ini.
3. Periksa deadline tugas.
4. Periksa status input nilai.
5. Klik salah satu shortcut kerja.

Checklist:
- `[ ]` statistik tampil
- `[ ]` kelas hari ini tampil
- `[ ]` deadline tugas tampil
- `[ ]` status nilai tampil
- `[ ]` shortcut bekerja

Catatan:

## 1.3 Proteksi Role

Checklist:
- `[ ]` dosen tidak bisa membuka halaman superadmin
- `[ ]` dosen tidak bisa membuka halaman BAAK
- `[ ]` dosen tidak bisa melihat kelas milik dosen lain

Catatan:

## Bagian 2. Ruang Kelas

## 2.1 Daftar Kelas

Langkah uji:
1. Buka `Ruang Kelas`.
2. Periksa daftar kelas yang muncul.
3. Cocokkan dengan kelas dosen yang seharusnya diampu.

Checklist:
- `[ ]` halaman ruang kelas terbuka
- `[ ]` daftar kelas tampil
- `[ ]` hanya kelas dosen itu yang tampil

Catatan:

## 2.2 Detail Kelas

Langkah uji:
1. Buka salah satu kelas.
2. Periksa identitas kelas, mata kuliah, dan mahasiswa.
3. Pastikan menu materi, tugas, presensi, dan nilai bisa diakses.

Checklist:
- `[ ]` detail kelas terbuka
- `[ ]` identitas kelas tampil benar
- `[ ]` menu turunan kelas tampil

Catatan:

## Bagian 3. Materi Kuliah

## 3.1 Tambah Materi Dasar

Langkah uji:
1. Buka kelas.
2. Buka menu `Materi`.
3. Klik `Tambah Materi`.
4. Isi judul.
5. Isi deskripsi.
6. Simpan.

Checklist:
- `[ ]` form materi terbuka
- `[ ]` materi berhasil disimpan
- `[ ]` materi muncul di daftar

Catatan:

## 3.2 Upload File Materi

Langkah uji:
1. Tambah materi baru.
2. Upload file PDF/Word/PPT.
3. Simpan.
4. Buka kembali materi.
5. Coba unduh atau akses file.

Checklist:
- `[ ]` file materi berhasil diupload
- `[ ]` file bisa diakses lagi

Catatan:

## 3.3 Upload Video dan Link Referensi

Langkah uji:
1. Tambah materi baru.
2. Upload video pembelajaran jika fitur tersedia.
3. Masukkan link video YouTube.
4. Masukkan link referensi buku, artikel, atau jurnal.
5. Simpan.

Checklist:
- `[ ]` video upload berhasil
- `[ ]` link video tersimpan
- `[ ]` link referensi tersimpan
- `[ ]` materi tampil rapi setelah disimpan

Catatan:

## Bagian 4. Tugas Kuliah

## 4.1 Tambah Tugas

Langkah uji:
1. Buka kelas.
2. Buka menu `Tugas`.
3. Klik `Tambah Tugas`.
4. Isi judul, deskripsi, dan deadline.
5. Simpan.

Checklist:
- `[ ]` form tugas terbuka
- `[ ]` tugas berhasil disimpan
- `[ ]` tugas muncul di daftar

Catatan:

## 4.2 Edit dan Hapus Tugas

Langkah uji:
1. Edit satu tugas.
2. Simpan perubahan.
3. Jika aman untuk diuji, hapus tugas uji.

Checklist:
- `[ ]` edit tugas berhasil
- `[ ]` hapus tugas berhasil

Catatan:

## 4.3 Pengumpulan Tugas

Langkah uji:
1. Buka detail tugas.
2. Buka daftar pengumpulan mahasiswa.
3. Periksa nama mahasiswa dan file yang masuk.
4. Bila ada pengumpulan, buka salah satunya.

Checklist:
- `[ ]` daftar pengumpulan bisa dibuka
- `[ ]` data mahasiswa pengumpul tampil
- `[ ]` file atau link pengumpulan tampil

Catatan:

## Bagian 5. Presensi

## 5.1 Buka Sesi Presensi

Langkah uji:
1. Buka kelas.
2. Masuk ke menu `Presensi`.
3. Buka atau buat sesi pertemuan.

Checklist:
- `[ ]` halaman presensi terbuka
- `[ ]` daftar mahasiswa tampil
- `[ ]` sesi presensi bisa dibuka

Catatan:

## 5.2 Isi Presensi

Langkah uji:
1. Pilih beberapa mahasiswa.
2. Isi status `hadir`.
3. Isi status `izin`.
4. Isi status `alpa`.
5. Simpan.
6. Refresh halaman.

Checklist:
- `[ ]` status hadir bisa dipilih
- `[ ]` status izin bisa dipilih
- `[ ]` status alpa bisa dipilih
- `[ ]` simpan presensi berhasil
- `[ ]` data tetap ada setelah refresh

Catatan:

## Bagian 6. Nilai

## 6.1 Buka Halaman Nilai

Checklist:
- `[ ]` halaman nilai terbuka
- `[ ]` daftar kelas atau nilai tampil

Catatan:

## 6.2 Input Nilai

Langkah uji:
1. Pilih satu kelas.
2. Pilih satu mahasiswa.
3. Isi nilai.
4. Simpan.
5. Periksa perubahan nilainya.

Checklist:
- `[ ]` nilai bisa diisi
- `[ ]` nilai bisa disimpan
- `[ ]` hasil nilai tampil setelah simpan

Catatan:

## 6.3 Edit Nilai

Checklist:
- `[ ]` nilai yang sudah ada bisa diperbarui
- `[ ]` perubahan nilai tersimpan

Catatan:

## 6.4 Lock Periode Nilai

Langkah uji:
1. Uji saat periode nilai tertutup.
2. Coba simpan nilai.

Checklist:
- `[ ]` simpan nilai ditolak saat periode tertutup
- `[ ]` pesan penolakan jelas

Catatan:

## Bagian 7. Search, Filter, dan Navigasi

Periksa:
- search kelas bila tersedia
- filter pengumpulan bila tersedia
- tombol kembali bekerja
- tidak ada link buntu

Checklist:
- `[ ]` search berjalan
- `[ ]` filter berjalan
- `[ ]` tombol kembali bekerja
- `[ ]` tidak ada link buntu

Catatan:

## Bagian 8. UI Desktop dan Mobile

Checklist:
- `[ ]` tampilan desktop rapi
- `[ ]` form materi dan tugas nyaman dipakai
- `[ ]` tampilan mobile masih bisa dipakai

Catatan:

## Ringkasan Temuan

### Bug atau Kendala
- 1.
- 2.
- 3.

### Dampak Operasional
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
