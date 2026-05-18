# Panduan Import Akademik SIAKAD STIKS

Dokumen ini menjadi panduan resmi operator kampus untuk menyiapkan, mengimpor, memeriksa, dan menindaklanjuti data mahasiswa dan dosen dari file spreadsheet ke dalam SIAKAD.

Panduan ini ditulis untuk dipakai secara operasional, bukan hanya saat demo. Karena itu isi di bawah berfokus pada urutan kerja nyata, pengecekan hasil, dan keputusan yang harus diambil operator saat data tidak sempurna.

## Tujuan Panduan

Panduan ini membantu operator kampus untuk:
- memahami kapan harus memakai import massal dan kapan harus input manual
- menyiapkan file sesuai format yang benar
- menghindari data ganda, salah prodi, atau akun login yang salah
- mengetahui apa yang harus dicek setelah import selesai
- mengetahui langkah koreksi bila import gagal

## Modul Yang Terkait

Panduan ini berkaitan langsung dengan modul:
- `Program Studi`
- `Data Mahasiswa`
- `Data Dosen`
- `Manajemen User`
- `KRS`
- `Pusat Bantuan Role`

## Kapan Pakai Import dan Kapan Pakai Input Manual

Gunakan `import` jika:
- memasukkan data awal mahasiswa satu angkatan
- memasukkan data dosen dari file kampus lama
- migrasi data dari sistem lama
- menambah data dalam jumlah banyak

Gunakan `input manual` jika:
- hanya ada 1 sampai 5 data baru
- ada mahasiswa pindahan atau susulan
- ada dosen praktisi baru yang datanya belum lengkap
- operator ingin sekaligus unggah dokumen satu per satu

## Siapa Yang Boleh Melakukan Import

Import akademik sebaiknya hanya dilakukan oleh:
- `superadmin`
- atau petugas yang diberi otorisasi langsung oleh superadmin

BAAK boleh ikut memeriksa hasil import, tetapi import awal tetap lebih aman dilakukan oleh superadmin agar masalah data master bisa langsung ditangani.

## File Template Resmi

Gunakan template resmi berikut:
- Template mahasiswa: [import_mahasiswa_template.csv](./templates/import_mahasiswa_template.csv)
- Template dosen: [import_dosen_template.csv](./templates/import_dosen_template.csv)

Jika operator memakai Excel, sangat disarankan:
1. isi data dulu di `.xlsx`
2. cek ulang semua kolom
3. simpan salinan akhir sebagai `CSV UTF-8`
4. gunakan file itu untuk import

## Format File Yang Didukung

Sistem mendukung:
- `.csv`
- `.txt`
- `.xlsx`

Saran operasional:
- gunakan `.csv` untuk import rutin
- gunakan `.xlsx` hanya jika operator benar-benar menjaga struktur kolom tetap bersih
- hindari file dengan merge cell, formula rumit, atau karakter tersembunyi

## Persiapan Wajib Sebelum Import

Sebelum mengimpor data apa pun, operator wajib memastikan:

1. `Program Studi` yang dipakai di file sudah ada di sistem.
2. kode prodi di file sama persis dengan kode prodi di SIAKAD.
3. tidak ada duplikasi `NIM`, `NIDN`, atau `kode_dosen`.
4. tahun angkatan mahasiswa masuk akal dan sesuai data kampus.
5. jika ingin membuat akun login otomatis, kolom email dan password sudah dipikirkan polanya.
6. file sumber sudah disimpan sebagai arsip sebelum import dilakukan.

## Keputusan Akun Login Saat Import

Saat import, operator harus menentukan apakah sistem hanya membuat `profil akademik`, atau sekaligus membuat `akun login`.

### Opsi 1. Hanya Buat Profil

Gunakan opsi ini jika:
- kampus ingin memeriksa data dulu sebelum akun dibuka
- email mahasiswa atau dosen belum final
- akun login akan dibuat bertahap

Hasilnya:
- data mahasiswa/dosen masuk ke database
- akun login belum dibuat
- akun bisa dibuat nanti dari tombol `Generate Akun Login`

### Opsi 2. Buat Profil dan Akun Login Otomatis

Gunakan opsi ini jika:
- data email sudah valid
- kampus ingin langsung membuka akses sistem
- proses onboarding sedang dilakukan serentak

Hasilnya:
- profil akademik dibuat
- akun login dibuat
- role user langsung dipasang sesuai jenis profil

## Bagian 1. Import Mahasiswa

## Struktur Data Mahasiswa

### Kolom Wajib

- `nim`
- `nama`
- `program_studi_kode`
- `angkatan`

### Kolom Opsional Yang Disarankan

- `status`
- `jenis_mahasiswa`
- `email`
- `password`
- `email_pribadi`
- `asal_sekolah`
- `ktp_scan`
- `kk_scan`
- `ijazah_terakhir`
- `sertifikat_pendukung`

### Arti Kolom Penting

- `nim`
  - identitas utama mahasiswa
  - harus unik
- `program_studi_kode`
  - harus cocok dengan kode prodi di menu `Program Studi`
- `angkatan`
  - dipakai untuk pelacakan akademik dan cohort mahasiswa
- `status`
  - disarankan memakai nilai: `aktif`, `cuti`, `lulus`, `nonaktif`
- `jenis_mahasiswa`
  - disarankan memakai nilai: `reguler`, `rpl`, atau istilah resmi kampus yang sudah disepakati

### Contoh Data Mahasiswa

```csv
nim,nama,program_studi_kode,angkatan,status,jenis_mahasiswa,email,password,email_pribadi,asal_sekolah,ktp_scan,kk_scan,ijazah_terakhir,sertifikat_pendukung
20260010,Contoh Mahasiswa SI,SI,2026,aktif,reguler,mahasiswa.si10@kampus.ac.id,Mhs0010!,mahasiswa.si10@gmail.com,SMAN 1 Makassar,docs/mahasiswa/20260010-ktp.pdf,docs/mahasiswa/20260010-kk.pdf,docs/mahasiswa/20260010-ijazah.pdf,docs/mahasiswa/20260010-sertifikat.pdf
```

## Langkah Import Mahasiswa

1. Login sebagai `superadmin`.
2. Buka menu `Data Mahasiswa`.
3. Pastikan daftar `Program Studi` sudah benar.
4. Siapkan file mahasiswa sesuai template resmi.
5. Periksa 5 sampai 10 baris pertama file secara manual.
6. Cari apakah ada NIM ganda di file.
7. Pada panel `Import Mahasiswa dari Spreadsheet`, pilih file yang akan dipakai.
8. Tentukan apakah akan mencentang `Buat akun login otomatis`.
9. Jika dicentang, pastikan pola email dan password kampus sudah disepakati.
10. Klik `Import Mahasiswa`.
11. Tunggu notifikasi hasil import.
12. Setelah selesai, cek jumlah data yang masuk.
13. Cari 3 mahasiswa acak dan buka detailnya.
14. Pastikan prodi, angkatan, dan status sesuai.
15. Jika akun login dibuat otomatis, pastikan role `mahasiswa` juga terbentuk.

## Pengecekan Setelah Import Mahasiswa

Operator wajib memeriksa:
- jumlah mahasiswa yang masuk
- kesesuaian NIM
- kesesuaian program studi
- status akademik default
- ada atau tidaknya akun login
- apakah mahasiswa sudah muncul di modul yang relevan

Sampel pemeriksaan minimum:
- 1 mahasiswa urut awal file
- 1 mahasiswa di tengah file
- 1 mahasiswa di akhir file

## Kapan Mahasiswa Bisa Mengakses KRS

Mahasiswa baru bisa memakai `KRS Online` jika:
- profil mahasiswa sudah ada
- akun login sudah ada dan aktif
- role `mahasiswa` sudah benar
- tahun akademik aktif tersedia
- kelas kuliah sudah dibuat
- periode KRS sedang dibuka

Jadi import mahasiswa saja belum otomatis berarti mahasiswa langsung bisa ambil KRS. Superadmin tetap harus menyiapkan semester, kelas, dan aturan KRS lebih dulu.

## Bagian 2. Import Dosen

## Struktur Data Dosen

### Kolom Wajib

- `nama`
- `program_studi_kode`
- salah satu dari:
  - `nidn`
  - `kode_dosen`

### Kolom Opsional Yang Disarankan

- `email`
- `password`
- `bidang_keahlian`
- `ktp_scan`
- `npwp_scan`
- `ijazah_terakhir`
- `sertifikat_dosen`

### Aturan Identitas Dosen

- jika dosen memiliki `NIDN`, isi `nidn`
- jika dosen belum memiliki `NIDN`, isi `kode_dosen` internal kampus
- `nidn` dan `kode_dosen` harus unik
- jangan mengandalkan nama sebagai identitas utama

### Contoh Data Dosen

```csv
nama,program_studi_kode,nidn,kode_dosen,email,password,bidang_keahlian,ktp_scan,npwp_scan,ijazah_terakhir,sertifikat_dosen
Contoh Dosen Tetap,SI,1988000012,DSN-012,dosen.tetap12@kampus.ac.id,Dsn0012!,Sistem Informasi dan Basis Data,docs/dosen/DSN-012-ktp.pdf,docs/dosen/DSN-012-npwp.pdf,docs/dosen/DSN-012-ijazah.pdf,docs/dosen/DSN-012-sertifikat.pdf
Contoh Dosen Praktisi,SI,,DSN-PRK-01,dosen.praktisi01@kampus.ac.id,Dsn1001!,Praktik Industri dan Audit Sistem,docs/dosen/DSN-PRK-01-ktp.pdf,,docs/dosen/DSN-PRK-01-ijazah.pdf,
```

## Langkah Import Dosen

1. Login sebagai `superadmin`.
2. Buka menu `Data Dosen`.
3. Pastikan `Program Studi` tujuan sudah benar.
4. Siapkan file dosen sesuai template resmi.
5. Pastikan setiap baris punya `program_studi_kode`.
6. Pastikan tiap dosen memiliki `nidn` atau `kode_dosen`.
7. Pada panel `Import Dosen dari Spreadsheet`, pilih file dosen.
8. Tentukan apakah akan membuat akun login otomatis.
9. Klik `Import Dosen`.
10. Tunggu notifikasi hasil.
11. Cek 3 data dosen secara acak.
12. Pastikan identitas, prodi, dan bidang keahlian tampil benar.
13. Jika akun dibuat otomatis, cek role `dosen` dan status akun.

## Pengecekan Setelah Import Dosen

Periksa minimal:
- dosen dengan NIDN
- dosen tanpa NIDN tapi memakai kode internal
- dosen yang langsung dibuatkan akun

Yang harus dicek:
- identitas utama
- program studi homebase
- role login
- email akun
- status aktif/nonaktif

## Kapan Dosen Bisa Mengajar di Sistem

Dosen baru benar-benar bisa memakai portal dosen jika:
- profil dosen sudah ada
- akun login aktif
- role `dosen` benar
- kelas kuliah sudah dihubungkan ke dosen tersebut
- tahun akademik aktif sudah tersedia

Jadi import dosen tidak otomatis membuat kelas mengajar. Kelas tetap harus dibuat dari modul `Kelas Kuliah`.

## Bagian 3. Pembuatan Akun Setelah Import

## Jika Import Tanpa Akun Login

Jika saat import operator tidak mencentang `Buat akun login otomatis`, maka langkah lanjutannya:

1. buka daftar `Data Mahasiswa` atau `Data Dosen`
2. cari profil yang belum punya akun
3. klik `Generate Akun Login` atau tombol sejenis
4. pastikan email akun valid
5. simpan
6. uji login pada 1 akun sampel

## Jika Akun Ingin Dibuat Manual

Gunakan `Manajemen User` jika:
- akun kampus ingin memakai format khusus
- ada kebutuhan akses manual
- akun harus dibuat bertahap
- akun perlu catatan administratif tertentu

Urutan yang benar:
1. buat profil mahasiswa atau dosen dulu
2. buat akun login
3. hubungkan akun ke profil yang benar
4. cek role dan status akun
5. uji login

## Bagian 4. Checklist Wajib Setelah Import Selesai

Setelah import mahasiswa atau dosen selesai, operator wajib:

1. simpan file sumber sebagai arsip
2. catat tanggal import
3. catat siapa operator yang melakukan import
4. catat jumlah baris berhasil
5. catat jumlah baris gagal
6. cek 3 sampai 5 data sampel
7. uji 1 login mahasiswa jika akun dibuat
8. uji 1 login dosen jika akun dibuat
9. pastikan data tampil di modul turunannya

## Bagian 5. Masalah Umum dan Cara Menangani

## Program studi tidak ditemukan

Penyebab:
- kode prodi di file berbeda dengan kode prodi di sistem

Langkah penanganan:
1. buka menu `Program Studi`
2. cek kode prodi resmi di sistem
3. perbaiki file
4. ulangi import

## NIM sudah dipakai

Penyebab:
- mahasiswa sudah pernah diinput
- file berisi duplikasi

Langkah penanganan:
1. cari NIM di `Data Mahasiswa`
2. putuskan apakah data lama dipakai atau file diperbaiki
3. jangan memaksa import bila identitas utama bentrok

## NIDN atau kode dosen sudah dipakai

Penyebab:
- dosen lama sudah ada
- operator memakai identitas yang salah

Langkah penanganan:
1. cek `Data Dosen`
2. pastikan dosen memang orang yang sama
3. bila perlu perbaiki data lama, bukan menambah duplikasi baru

## Akun login tidak terbentuk

Penyebab umum:
- opsi `Buat akun login otomatis` tidak dicentang
- email kosong dan generator gagal membentuk akun sesuai aturan
- ada benturan email dengan user lain

Langkah penanganan:
1. buka profil yang gagal
2. cek apakah profil tetap berhasil dibuat
3. buat akun login manual atau generate ulang

## Mahasiswa tidak bisa masuk ke KRS

Penyebab umum:
- akun belum aktif
- role salah
- semester belum aktif
- periode KRS belum dibuka
- kelas kuliah belum tersedia

Langkah penanganan:
1. cek akun di `Manajemen User`
2. cek profil mahasiswa
3. cek `Tahun Akademik`
4. cek `Pengaturan Sistem`
5. cek `Kelas Kuliah`

## Bagian 6. SOP Singkat Operator Setelah Import

### Untuk Mahasiswa

Urutan aman:
1. import profil mahasiswa
2. buat akun login
3. cek role mahasiswa
4. uji login
5. pastikan mahasiswa muncul di daftar KRS dan modul akademik terkait

### Untuk Dosen

Urutan aman:
1. import profil dosen
2. buat akun login
3. cek role dosen
4. buat atau cek kelas kuliah dosen
5. uji login
6. pastikan dosen bisa membuka ruang kelas

## Ringkasan Operasional

Ingat urutan kerja berikut:

1. siapkan master data
2. siapkan file sesuai template
3. import data
4. cek hasil import
5. buat atau verifikasi akun login
6. uji login sampel
7. uji modul turunan seperti KRS atau ruang kelas
8. arsipkan file sumber dan catatan import

Dengan urutan ini, proses import kampus akan jauh lebih aman, mudah dilacak, dan siap dipakai untuk UAT maupun operasional nyata.
