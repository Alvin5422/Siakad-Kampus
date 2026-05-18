# UAT Manajemen User Superadmin

Dokumen ini dipakai untuk pengujian manual modul `Superadmin > Manajemen User`.

## Akun Tester

- Email: `tester.superadmin@stiks.local`
- Password: `Superadmin123!`

## Informasi Pengujian

- Tanggal:
- Nama Penguji:
- Lingkungan:
- URL Aplikasi:
- Browser:
- Catatan Umum:

## Status Hasil

- `[ ]` Lulus
- `[ ]` Gagal
- `[ ]` Perlu Perbaikan
- `[ ]` Tidak Diuji

## 1. Akses Halaman

### 1.1 Buka Menu Manajemen User
- `[ ]` Superadmin berhasil login
- `[ ]` Menu `Manajemen User` tampil di sidebar
- `[ ]` Halaman daftar user berhasil dibuka
- `[ ]` Ringkasan total user tampil
- `[ ]` Tab `Semua User`, `User Aktif`, `User Nonaktif`, `User Pending`, `User Suspended`, `Belum Terhubung` tampil
- `[ ]` Tombol `Tambah User`
- `[ ]` Tombol `Export Excel`
- `[ ]` Tombol `Activity Log User`

Catatan:

## 2. Tambah User

### 2.1 Tambah User Superadmin
- `[ ]` Form tambah user bisa dibuka
- `[ ]` Nama bisa diisi
- `[ ]` Email bisa diisi
- `[ ]` Password dan konfirmasi bisa diisi
- `[ ]` Role `superadmin` bisa dipilih
- `[ ]` Status bisa dipilih
- `[ ]` User berhasil disimpan
- `[ ]` User baru muncul di daftar
- `[ ]` Detail user bisa dibuka

### 2.2 Tambah User BAAK
- `[ ]` Role `baak` tersimpan benar
- `[ ]` User BAAK muncul di daftar

### 2.3 Tambah User Dosen
- `[ ]` Role `dosen` tersimpan benar
- `[ ]` User dosen bisa dibuat tanpa error

### 2.4 Tambah User Mahasiswa
- `[ ]` Role `mahasiswa` tersimpan benar
- `[ ]` User mahasiswa bisa dibuat tanpa error

### 2.5 Validasi Form
- `[ ]` Email duplikat ditolak
- `[ ]` Password dan konfirmasi yang berbeda ditolak
- `[ ]` Field wajib tidak boleh kosong

Catatan:

## 3. Detail User

### 3.1 Informasi Detail
- `[ ]` Nama tampil benar
- `[ ]` Email tampil benar
- `[ ]` Role tampil benar
- `[ ]` Status tampil benar
- `[ ]` Login terakhir tampil
- `[ ]` Tanggal dibuat tampil
- `[ ]` Catatan internal tampil
- `[ ]` IP login terakhir tampil

### 3.2 Relasi Profil Akademik
- `[ ]` User mahasiswa bisa dihubungkan ke data mahasiswa
- `[ ]` User dosen bisa dihubungkan ke data dosen
- `[ ]` Relasi yang terhubung tampil benar
- `[ ]` Relasi bisa dilepas kembali

Catatan:

## 4. Ubah Status Satuan

### 4.1 Dari Halaman Daftar
- `[ ]` Tombol `Aktifkan/Nonaktifkan` berfungsi
- `[ ]` Tombol `Pending` berfungsi
- `[ ]` Tombol `Suspend` berfungsi
- `[ ]` Badge status langsung berubah sesuai aksi

### 4.2 Dari Halaman Detail
- `[ ]` Tombol `Aktifkan/Nonaktifkan Akun` berfungsi
- `[ ]` Tombol `Ubah ke Pending` berfungsi
- `[ ]` Tombol `Suspend Akun` berfungsi

### 4.3 Validasi Operasional
- `[ ]` User `nonaktif` tidak bisa login
- `[ ]` User `pending` tidak bisa login
- `[ ]` User `suspended` tidak bisa login
- `[ ]` User aktif bisa login kembali
- `[ ]` Superadmin terakhir tidak bisa dinonaktifkan

Catatan:

## 5. Bulk Action

### 5.1 Pilih Banyak User
- `[ ]` Checkbox per baris berfungsi
- `[ ]` Checkbox pilih semua berfungsi

### 5.2 Eksekusi Bulk Action
- `[ ]` Bulk `Aktifkan Akun` berfungsi
- `[ ]` Bulk `Nonaktifkan Akun` berfungsi
- `[ ]` Bulk `Ubah ke Pending` berfungsi
- `[ ]` Bulk `Suspend Akun` berfungsi
- `[ ]` Bulk `Ubah Role` berfungsi
- `[ ]` Bulk `Kirim Reset Password` berfungsi

### 5.3 Validasi Bulk Action
- `[ ]` Role tujuan wajib dipilih untuk bulk ubah role
- `[ ]` Pesan sukses tampil setelah bulk action
- `[ ]` User yang tidak boleh diubah dilewati aman
- `[ ]` Superadmin terakhir tidak ikut rusak

Catatan:

## 6. Search dan Filter

### 6.1 Search
- `[ ]` Cari berdasarkan nama berhasil
- `[ ]` Cari berdasarkan email berhasil
- `[ ]` Cari berdasarkan NIM berhasil
- `[ ]` Cari berdasarkan NIDN berhasil

### 6.2 Filter
- `[ ]` Filter role berfungsi
- `[ ]` Filter status berfungsi
- `[ ]` Filter login state berfungsi
- `[ ]` Filter relasi `Belum Terhubung` berfungsi
- `[ ]` Tombol reset filter berfungsi

Catatan:

## 7. Tab Status

### 7.1 Semua User
- `[ ]` Semua user tampil

### 7.2 User Aktif
- `[ ]` Hanya user aktif yang tampil

### 7.3 User Nonaktif
- `[ ]` Hanya user nonaktif yang tampil

### 7.4 User Pending
- `[ ]` Hanya user pending yang tampil

### 7.5 User Suspended
- `[ ]` Hanya user suspended yang tampil

### 7.6 Belum Terhubung
- `[ ]` Hanya user dosen/mahasiswa yang belum terhubung yang tampil

Catatan:

## 8. Reset Password

### 8.1 Reset Password Per User
- `[ ]` Tombol reset password di daftar berfungsi
- `[ ]` Tombol reset password di detail berfungsi
- `[ ]` Pesan sukses tampil

### 8.2 Validasi
- `[ ]` Tidak ada error sistem saat kirim reset link

Catatan:

## 9. Export Excel

### 9.1 Unduh File
- `[ ]` Tombol `Export Excel` bisa diklik
- `[ ]` File `.xlsx` berhasil terunduh
- `[ ]` Nama file sesuai format export

### 9.2 Isi File
- `[ ]` Kolom `Nama` ada
- `[ ]` Kolom `Email` ada
- `[ ]` Kolom `Role` ada
- `[ ]` Kolom `Status` ada
- `[ ]` Kolom `Relasi Profil` ada
- `[ ]` Kolom `Login Terakhir` ada
- `[ ]` Kolom `Dibuat Pada` ada

### 9.3 Validasi File
- `[ ]` File bisa dibuka di Microsoft Excel
- `[ ]` File bisa dibuka tanpa rusak
- `[ ]` Data dalam file sesuai daftar user

Catatan:

## 10. Audit Log User

### 10.1 Halaman Audit Log
- `[ ]` Halaman `Activity Log User` bisa dibuka
- `[ ]` Daftar log tampil
- `[ ]` Nama admin tampil
- `[ ]` Nama user terdampak tampil
- `[ ]` Jenis aksi tampil
- `[ ]` Waktu aksi tampil

### 10.2 Filter Audit
- `[ ]` Filter berdasarkan aksi berfungsi
- `[ ]` Filter berdasarkan user terdampak berfungsi
- `[ ]` Search audit berfungsi

### 10.3 Validasi Isi Audit
- `[ ]` Audit `create` tercatat
- `[ ]` Audit `update` tercatat
- `[ ]` Audit `activate/deactivate` tercatat
- `[ ]` Audit `pending/suspend` tercatat
- `[ ]` Audit `bulk action` tercatat
- `[ ]` Audit `reset password` tercatat
- `[ ]` Audit `link/unlink profile` tercatat

Catatan:

## 11. UI dan Kenyamanan Pakai

### 11.1 Desktop
- `[ ]` Tampilan rapi di desktop
- `[ ]` Tabel tidak pecah
- `[ ]` Tombol mudah dibaca

### 11.2 Mobile
- `[ ]` Halaman masih bisa dipakai di mobile
- `[ ]` Tombol masih bisa diklik
- `[ ]` Tabel masih bisa discroll

Catatan:

## 12. Ringkasan Temuan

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
  - `[ ]` Siap dipakai`
  - `[ ]` Perlu revisi kecil`
  - `[ ]` Belum layak dipakai`
