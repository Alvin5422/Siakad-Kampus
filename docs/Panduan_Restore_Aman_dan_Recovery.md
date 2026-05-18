# Panduan Restore Aman dan Recovery SIAKAD STIKS

Dokumen ini dipakai saat operator kampus ingin melakukan recovery data dari backup sistem. Fokus utamanya adalah **aman, terukur, dan tidak panik**.

## Prinsip Utama

- Jangan pernah menjalankan restore langsung di database produksi tanpa verifikasi.
- Selalu uji restore dulu di database salinan atau environment UAT.
- Restore database penuh akan **menimpa isi database aktif**.
- Backup logis JSON cocok untuk referensi data, tetapi recovery paling kuat memakai backup database penuh SQL.

## Jenis Backup di Sistem

### 1. Backup Logis JSON
- Berisi export tabel inti akademik dalam format JSON
- Cocok untuk arsip cepat dan inspeksi data
- Bukan jalur restore utama untuk bencana database

### 2. Backup Database Penuh SQL
- Berisi dump database penuh `.sql`
- Dipakai untuk recovery database yang rusak, rollback UAT, atau migrasi server
- Dibuat dari menu `Superadmin > Backup Sistem`

## Kapan Restore Boleh Dilakukan

Restore hanya dilakukan jika ada salah satu kondisi ini:
- data UAT sudah kacau dan harus dikembalikan ke titik bersih
- database produksi rusak
- ada perubahan besar yang gagal dan harus rollback
- proses migrasi server butuh pemulihan dari snapshot SQL

## Yang Harus Disiapkan Sebelum Restore

1. Pastikan siapa penanggung jawab restore:
   - superadmin utama
   - admin sistem kampus
   - teknisi database
2. Catat alasan restore.
3. Pastikan user lain tidak sedang aktif input data.
4. Aktifkan maintenance mode jika perlu.
5. Buat backup terbaru lagi sebelum restore:
   - ini penting kalau ternyata perlu kembali ke kondisi sebelum restore
6. Pastikan file backup `.sql` ada dan bisa diunduh.
7. Pastikan server punya `mysqldump` dan `mysql`.

## Jalur Restore yang Aman

### Opsi A. Restore Uji di Database Salinan

Ini yang paling disarankan sebelum produksi.

Langkah:
1. buat database salinan, misalnya `siakad_stiks_uat_restore`
2. copy file `.env` jika perlu ke environment uji
3. arahkan koneksi ke database salinan
4. jalankan restore pada database salinan
5. login ke aplikasi
6. cek:
   - user bisa login
   - data mahasiswa/dosen tampil
   - KRS, nilai, KHS, transkrip masih utuh
   - dashboard tidak error

Kalau hasilnya benar, baru pertimbangkan restore ke database utama.

### Opsi B. Restore dari Panel SIAKAD

Dipakai hanya oleh superadmin.

Langkah:
1. login sebagai `superadmin`
2. buka `Superadmin > Backup Sistem`
3. cari backup bertipe `Database Penuh`
4. pastikan label dan waktu backup benar
5. ketik `RESTORE DATABASE`
6. klik `Restore SQL`
7. tunggu proses selesai
8. cek pesan sukses/gagal
9. login ulang dan verifikasi data penting

Catatan:
- jangan jalankan restore dua kali berturut-turut tanpa evaluasi
- kalau gagal, cek `Activity Log` dan catatan error backup

## Checklist Verifikasi Setelah Restore

Setelah restore selesai, cek minimal ini:

### A. Akses Sistem
- login superadmin berhasil
- login baak berhasil
- login dosen berhasil
- login mahasiswa berhasil

### B. Data Inti
- program studi tampil
- tahun akademik aktif masih benar
- mata kuliah tampil
- kelas kuliah tampil
- mahasiswa tampil
- dosen tampil

### C. Data Akademik
- KRS masih ada
- status approval KRS tetap sesuai
- nilai masih ada
- KHS bisa dibuka
- transkrip bisa dibuka

### D. Fitur Operasional
- notifikasi masih tampil
- activity log masih bisa dibuka
- backup log tetap tercatat

## Langkah Darurat Jika Restore Gagal

1. jangan langsung ulang restore berkali-kali
2. catat pesan error
3. cek:
   - file backup rusak atau tidak
   - koneksi database benar atau tidak
   - `mysql`/`mysqldump` tersedia atau tidak
4. buat backup kondisi saat ini kalau masih memungkinkan
5. pindahkan recovery ke database salinan lebih dulu

## Saran SOP Kampus

- backup logis: sebelum perubahan data besar
- backup penuh: harian atau sebelum deployment/perubahan sistem
- uji restore: minimal 1 kali setiap periode akademik
- simpan file backup di lokasi terpisah dari server aplikasi

## Catatan Operasional

- Jangan gunakan restore saat jam sibuk akademik.
- Restore produksi idealnya dilakukan saat malam hari atau maintenance window resmi.
- Simpan daftar siapa yang berwenang melakukan restore.
- Setelah restore produksi, umumkan ke operator bahwa sesi lama perlu login ulang.
