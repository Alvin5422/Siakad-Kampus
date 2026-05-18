# UAT Import Mahasiswa dan Dosen

Dokumen ini dipakai untuk pengujian manual fitur import data akademik dari spreadsheet.

## Informasi Pengujian

- Tanggal:
- Nama Penguji:
- Lingkungan:
- URL Aplikasi:
- Browser:
- Catatan Umum:

## Akun Tester

- Email: `tester.superadmin@stiks.local`
- Password: `Superadmin123!`

## Status Hasil

- `[ ]` Lulus
- `[ ]` Gagal
- `[ ]` Perlu Perbaikan
- `[ ]` Tidak Diuji

## 1. Download Template

### 1.1 Template Mahasiswa
- `[ ]` Tombol `Download Template CSV` di halaman `Data Mahasiswa` bisa diklik
- `[ ]` File CSV berhasil terunduh
- `[ ]` Tombol `Download Template XLSX` bisa diklik
- `[ ]` File XLSX berhasil terunduh
- `[ ]` Header file sesuai template

### 1.2 Template Dosen
- `[ ]` Tombol `Download Template CSV` di halaman `Data Dosen` bisa diklik
- `[ ]` File CSV berhasil terunduh
- `[ ]` Tombol `Download Template XLSX` bisa diklik
- `[ ]` File XLSX berhasil terunduh
- `[ ]` Header file sesuai template

Catatan:

## 2. Import Mahasiswa

### 2.1 Import Profil Saja
- `[ ]` Operator membuka halaman `Data Mahasiswa`
- `[ ]` Operator memilih file template yang sudah diisi
- `[ ]` Checkbox `Buat akun login otomatis` tidak dicentang
- `[ ]` Tombol `Import Mahasiswa` bisa diklik
- `[ ]` Notifikasi sukses tampil
- `[ ]` Data mahasiswa masuk ke tabel
- `[ ]` Kolom akun login menunjukkan `Belum punya akun`

### 2.2 Import Profil + Akun Login
- `[ ]` Operator memilih file mahasiswa yang berisi email/password atau membiarkan sistem membuat otomatis
- `[ ]` Checkbox `Buat akun login otomatis` dicentang
- `[ ]` Import berhasil
- `[ ]` Data mahasiswa masuk ke tabel
- `[ ]` Kolom akun login menunjukkan akun sudah terhubung

### 2.3 Validasi Mahasiswa
- `[ ]` Import gagal jika `program_studi_kode` tidak dikenal
- `[ ]` Import gagal jika `nim` kosong
- `[ ]` Import gagal jika format file salah

Catatan:

## 3. Import Dosen

### 3.1 Import Profil Saja
- `[ ]` Operator membuka halaman `Data Dosen`
- `[ ]` Operator memilih file template yang sudah diisi
- `[ ]` Checkbox `Buat akun login otomatis` tidak dicentang
- `[ ]` Tombol `Import Dosen` bisa diklik
- `[ ]` Notifikasi sukses tampil
- `[ ]` Data dosen masuk ke tabel
- `[ ]` Kolom akun login menunjukkan `Belum punya akun`

### 3.2 Import Profil + Akun Login
- `[ ]` Checkbox `Buat akun login otomatis` dicentang
- `[ ]` Import berhasil
- `[ ]` Data dosen masuk ke tabel
- `[ ]` Kolom akun login menunjukkan akun sudah terhubung

### 3.3 Validasi Dosen
- `[ ]` Import tetap bisa berjalan jika dosen belum punya NIDN tetapi memiliki `kode_dosen`
- `[ ]` Import gagal jika `nidn` dan `kode_dosen` sama-sama kosong
- `[ ]` Import gagal jika `program_studi_kode` tidak dikenal

Catatan:

## 4. Generate Akun Dari Profil Yang Sudah Ada

### 4.1 Mahasiswa
- `[ ]` Data mahasiswa tanpa akun menampilkan tombol `Buat Akun`
- `[ ]` Tombol `Buat Akun` bisa dipakai
- `[ ]` Notifikasi sukses menampilkan email dan password awal
- `[ ]` Setelah dibuat, status berubah menjadi sudah punya akun

### 4.2 Dosen
- `[ ]` Data dosen tanpa akun menampilkan tombol `Buat Akun`
- `[ ]` Tombol `Buat Akun` bisa dipakai
- `[ ]` Notifikasi sukses menampilkan email dan password awal
- `[ ]` Setelah dibuat, status berubah menjadi sudah punya akun

Catatan:

## 5. UI dan Kenyamanan Pakai

- `[ ]` Panel import mudah ditemukan
- `[ ]` Tombol download template mudah dipahami
- `[ ]` Pesan sukses/gagal jelas
- `[ ]` Operator tidak bingung membedakan profil akademik dan akun login

Catatan:

## 6. Ringkasan Temuan

### Bug/Kendala
- 1.
- 2.
- 3.

### Saran Perbaikan
- 1.
- 2.
- 3.

## Persetujuan

- Penguji:
- Tanggal:
- Status akhir modul:
  - `[ ]` Siap dipakai
  - `[ ]` Perlu revisi kecil
  - `[ ]` Belum layak dipakai
