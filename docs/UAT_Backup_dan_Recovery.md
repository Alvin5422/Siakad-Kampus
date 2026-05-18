# UAT Backup dan Recovery SIAKAD STIKS

Dokumen ini dipakai untuk menguji modul `Superadmin > Backup Sistem` dan memastikan proses backup serta recovery benar-benar bisa dipakai operasional kampus.

## Informasi Pengujian

- Tanggal Uji:
- Nama Penguji:
- Environment:
- Database yang diuji:
- File backup yang dipakai:

## Aturan Pengujian

- Gunakan database UAT atau database salinan, bukan database produksi aktif.
- Jangan menjalankan restore di produksi saat UAT.
- Isi hasil dengan `Lulus`, `Gagal`, atau `Perlu Dicek`.
- Catat pesan error jika ada.

## A. Uji Halaman Backup Sistem

### 1. Membuka halaman backup
- Login sebagai `superadmin`
- Buka `Superadmin > Backup Sistem`
- Pastikan halaman tampil tanpa error
- Pastikan daftar riwayat backup muncul

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

## B. Uji Backup Logis JSON

### 2. Membuat backup logis
- Klik `Backup Logis JSON`
- Tunggu sampai ada pesan sukses
- Pastikan riwayat backup bertambah
- Pastikan jenis backup tampil sebagai `Logis JSON`

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

### 3. Mengunduh backup logis
- Klik `Unduh` pada backup logis terbaru
- Pastikan file berhasil terunduh
- Pastikan file berformat `.json`

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

## C. Uji Backup Database Penuh SQL

### 4. Membuat backup database penuh
- Klik `Backup Database Penuh`
- Tunggu proses selesai
- Pastikan pesan sukses muncul
- Pastikan riwayat backup bertambah
- Pastikan jenis backup tampil sebagai `Database Penuh`
- Pastikan status backup `READY`

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

### 5. Mengunduh backup SQL penuh
- Klik `Unduh` pada backup SQL terbaru
- Pastikan file berhasil terunduh
- Pastikan file berformat `.sql`
- Pastikan ukuran file masuk akal dan tidak kosong

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

## D. Uji Restore Aman

### 6. Validasi proteksi restore
- Pada salah satu backup SQL, coba klik `Restore SQL`
- Isi konfirmasi dengan teks yang salah
- Pastikan sistem menolak restore

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

### 7. Restore ke database salinan/UAT
- Siapkan database uji/salinan
- Pastikan file backup SQL sudah ada
- Isi konfirmasi dengan `RESTORE DATABASE`
- Jalankan restore
- Pastikan muncul pesan sukses
- Pastikan status backup berubah menjadi `RESTORED`

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

## E. Verifikasi Data Setelah Restore

### 8. Login ulang setelah restore
- Login sebagai `superadmin`
- Login sebagai `baak`
- Login sebagai `dosen`
- Login sebagai `mahasiswa`

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

### 9. Cek data inti
- Program studi tampil
- Tahun akademik tampil
- Mahasiswa tampil
- Dosen tampil
- Mata kuliah tampil
- Kelas kuliah tampil

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

### 10. Cek data akademik
- KRS bisa dibuka
- Status approval KRS masih benar
- Nilai tampil
- KHS tampil
- Transkrip tampil

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

## F. Uji Audit dan Log

### 11. Cek activity log
- Buka `Superadmin > Activity Log`
- Pastikan ada log:
  - backup dibuat
  - backup diunduh
  - restore dijalankan

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

### 12. Cek riwayat backup
- Pastikan backup yang baru dibuat masih terlihat
- Pastikan label, jenis, status, dan waktu tampil benar
- Jika restore dilakukan, pastikan waktu restore tercatat

Hasil:
- [ ] Lulus
- [ ] Gagal

Catatan:

## Ringkasan Bug

- Bug 1:
- Bug 2:
- Bug 3:

## Keputusan UAT

- [ ] Siap dipakai di UAT internal kampus
- [ ] Perlu perbaikan kecil
- [ ] Belum aman untuk recovery operasional
