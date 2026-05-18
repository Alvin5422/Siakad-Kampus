# UAT BAAK SIAKAD STIKS

Dokumen ini dipakai untuk pengujian manual role `BAAK` dari sudut pandang operasional akademik harian. Fokus pengujian bukan hanya membuka halaman, tetapi memastikan staf BAAK benar-benar bisa memeriksa data, memproses KRS, memeriksa nilai, membuka KHS dan transkrip, serta menggunakan laporan akademik dengan aman.

## Tujuan UAT Role BAAK

Pastikan BAAK dapat:
- login dan masuk ke dashboard BAAK
- melihat data akademik inti yang dibutuhkan layanan kampus
- memproses approval KRS sesuai aturan sistem
- memeriksa nilai, KHS, dan transkrip
- menggunakan laporan akademik dan export
- bekerja tanpa masuk ke area yang hanya boleh diakses superadmin

## Akun Tester

- Email: `tester.baak@stiks.local`
- Password: `Baak12345!`

## Identitas Pengujian

- Tanggal:
- Nama Penguji:
- Lingkungan:
- URL Aplikasi:
- Browser:
- Catatan Awal:

## Aturan Pengujian

1. Jangan hanya membuka menu.
2. Lakukan aksi nyata lalu cek hasil akhirnya.
3. Setelah simpan atau approve, buka ulang halaman atau refresh.
4. Jika ada bug, catat halaman, langkah, hasil yang diharapkan, dan hasil yang muncul.
5. Jika ada bug besar pada KRS atau laporan, perbaiki dulu sebelum melanjutkan.

## Status Hasil

- `[ ]` Lulus
- `[ ]` Gagal
- `[ ]` Perlu Perbaikan
- `[ ]` Tidak Diuji

## Bagian 1. Login, Dashboard, dan Navigasi

## 1.1 Login BAAK

Langkah uji:
1. Buka halaman login.
2. Masukkan email akun BAAK.
3. Masukkan password.
4. Klik `Login`.

Yang harus dicek:
- berhasil masuk
- redirect ke dashboard BAAK
- tidak dilempar ke dashboard role lain
- sidebar BAAK tampil

Checklist:
- `[ ]` login berhasil
- `[ ]` redirect benar
- `[ ]` sidebar BAAK tampil

Catatan:

## 1.2 Dashboard BAAK

Langkah uji:
1. Buka dashboard.
2. Periksa statistik utama.
3. Periksa status periode KRS.
4. Periksa status input nilai.
5. Periksa antrean KRS.
6. Klik satu aksi cepat.

Yang harus dicek:
- statistik tampil
- status operasional tampil
- angka terasa masuk akal
- aksi cepat mengarah ke halaman yang benar

Checklist:
- `[ ]` statistik tampil
- `[ ]` status KRS tampil
- `[ ]` status input nilai tampil
- `[ ]` antrean KRS tampil
- `[ ]` aksi cepat bekerja

Catatan:

## 1.3 Hak Akses dan Sidebar

Yang harus dicek:
- menu yang relevan untuk BAAK tampil
- BAAK tidak bisa membuka halaman superadmin
- BAAK tidak bisa membuka dashboard dosen
- BAAK tidak bisa membuka dashboard mahasiswa

Checklist:
- `[ ]` menu BAAK tampil lengkap
- `[ ]` proteksi ke halaman superadmin berjalan
- `[ ]` proteksi ke halaman dosen berjalan
- `[ ]` proteksi ke halaman mahasiswa berjalan

Catatan:

## Bagian 2. Data Mahasiswa

## 2.1 Daftar Mahasiswa

Langkah uji:
1. Buka menu `Mahasiswa`.
2. Cari 1 mahasiswa berdasarkan nama.
3. Cari lagi berdasarkan NIM.
4. Pindah halaman bila pagination ada.

Yang harus dicek:
- daftar tampil
- search nama bekerja
- search NIM bekerja
- pagination berjalan

Checklist:
- `[ ]` daftar mahasiswa tampil
- `[ ]` search nama berjalan
- `[ ]` search NIM berjalan
- `[ ]` pagination berjalan

Catatan:

## 2.2 Detail Mahasiswa

Langkah uji:
1. Buka detail satu mahasiswa.
2. Periksa nama, NIM, prodi, dan status.
3. Periksa apakah informasi akademik yang dibutuhkan BAAK tampil.

Checklist:
- `[ ]` detail mahasiswa terbuka
- `[ ]` data identitas tampil benar
- `[ ]` status akademik tampil benar

Catatan:

## Bagian 3. Data Dosen

## 3.1 Daftar Dosen

Langkah uji:
1. Buka menu `Dosen`.
2. Cari 1 dosen berdasarkan nama.
3. Cari dosen berdasarkan NIDN atau kode dosen.

Yang harus dicek:
- daftar tampil
- search berfungsi
- prodi atau homebase terlihat

Checklist:
- `[ ]` daftar dosen tampil
- `[ ]` search nama berjalan
- `[ ]` search NIDN/kode dosen berjalan

Catatan:

## 3.2 Detail Dosen

Checklist:
- `[ ]` detail dosen terbuka
- `[ ]` identitas dosen tampil benar
- `[ ]` prodi atau homebase tampil benar

Catatan:

## Bagian 4. Program Studi, Mata Kuliah, dan Kelas Kuliah

## 4.1 Program Studi

Langkah uji:
1. Buka menu `Program Studi`.
2. Periksa beberapa data.
3. Pastikan kode, nama, dan jenjang tampil.

Checklist:
- `[ ]` halaman prodi terbuka
- `[ ]` data prodi tampil

Catatan:

## 4.2 Mata Kuliah

Langkah uji:
1. Buka menu `Mata Kuliah`.
2. Cari 1 mata kuliah berdasarkan nama.
3. Cari 1 mata kuliah berdasarkan kode.
4. Periksa jumlah SKS.

Checklist:
- `[ ]` halaman mata kuliah terbuka
- `[ ]` search nama berjalan
- `[ ]` search kode berjalan
- `[ ]` SKS tampil benar

Catatan:

## 4.3 Kelas Kuliah

Langkah uji:
1. Buka menu `Kelas Kuliah`.
2. Periksa daftar kelas.
3. Cocokkan mata kuliah, dosen, prodi, dan jadwal.

Checklist:
- `[ ]` halaman kelas kuliah terbuka
- `[ ]` relasi mata kuliah tampil benar
- `[ ]` relasi dosen tampil benar
- `[ ]` jadwal tampil benar

Catatan:

## Bagian 5. KRS

## 5.1 Daftar dan Detail KRS

Langkah uji:
1. Buka menu `KRS`.
2. Cari 1 KRS.
3. Buka detail.
4. Periksa mahasiswa, semester, kelas yang diambil, dan total SKS.

Checklist:
- `[ ]` halaman KRS terbuka
- `[ ]` daftar KRS tampil
- `[ ]` detail KRS terbuka
- `[ ]` total SKS tampil

Catatan:

## 5.2 Approval KRS

Langkah uji:
1. Filter KRS dengan status `diajukan`.
2. Buka detail KRS.
3. Periksa data KRS.
4. Klik `Setujui`.
5. Periksa perubahan status.
6. Uji satu data lain dengan `Tolak` jika tersedia.

Yang harus dicek:
- status berubah sesuai keputusan
- reviewer tercatat
- catatan approval tersimpan bila field tersedia
- notifikasi terkait masuk

Checklist:
- `[ ]` KRS bisa disetujui
- `[ ]` KRS bisa ditolak
- `[ ]` reviewer tercatat
- `[ ]` catatan approval tercatat

Catatan:

## 5.3 Pembatasan Approval

Langkah uji:
1. Jika sistem sedang mengatur approver hanya superadmin, coba approval dari akun BAAK.
2. Periksa apakah sistem menolak aksi itu.

Checklist:
- `[ ]` pembatasan approval sesuai pengaturan berjalan

Catatan:

## Bagian 6. Nilai

## 6.1 Pemeriksaan Nilai

Langkah uji:
1. Buka menu `Nilai`.
2. Cari 1 mahasiswa atau 1 kelas.
3. Periksa data nilai yang tampil.
4. Jika BAAK diizinkan melihat detail, buka detail nilai.

Checklist:
- `[ ]` halaman nilai terbuka
- `[ ]` data nilai tampil
- `[ ]` relasi mahasiswa dan kelas benar

Catatan:

## 6.2 Aturan Lock Periode Nilai

Langkah uji:
1. Coba akses alur yang terkait perubahan nilai saat periode ditutup.
2. Periksa apakah sistem menolak tindakan di luar aturan.

Checklist:
- `[ ]` sistem menghormati lock periode nilai
- `[ ]` pesan peringatan jelas

Catatan:

## Bagian 7. KHS

## 7.1 Tampilkan KHS

Langkah uji:
1. Buka `KHS`.
2. Pilih 1 mahasiswa.
3. Pilih semester atau tahun akademik bila perlu.
4. Tampilkan hasil.

Yang harus dicek:
- identitas mahasiswa tampil
- daftar mata kuliah tampil
- nilai tampil
- IPS atau ringkasan semester tampil bila ada

Checklist:
- `[ ]` halaman KHS terbuka
- `[ ]` filter mahasiswa berjalan
- `[ ]` data KHS tampil benar

Catatan:

## 7.2 Cetak KHS

Checklist:
- `[ ]` cetak KHS berhasil
- `[ ]` PDF terbuka
- `[ ]` isi PDF sesuai layar

Catatan:

## Bagian 8. Transkrip

## 8.1 Tampilkan Transkrip

Langkah uji:
1. Buka `Transkrip`.
2. Pilih 1 mahasiswa.
3. Tampilkan data.

Yang harus dicek:
- total SKS tampil
- IPK tampil
- mata kuliah lulus tampil

Checklist:
- `[ ]` halaman transkrip terbuka
- `[ ]` data transkrip tampil
- `[ ]` total SKS tampil
- `[ ]` IPK tampil

Catatan:

## 8.2 Cetak Transkrip

Checklist:
- `[ ]` cetak transkrip berhasil
- `[ ]` PDF terbuka
- `[ ]` isi PDF sesuai data layar

Catatan:

## Bagian 9. Laporan dan Export

## 9.1 Halaman Laporan

Langkah uji:
1. Buka `Laporan`.
2. Pilih filter tahun akademik.
3. Pilih filter program studi.
4. Periksa grafik dan ringkasan.

Checklist:
- `[ ]` halaman laporan terbuka
- `[ ]` filter tahun akademik berjalan
- `[ ]` filter program studi berjalan
- `[ ]` grafik tampil

Catatan:

## 9.2 Export Laporan

Langkah uji:
1. Export rekap KRS.
2. Export rekap nilai.
3. Export rekap presensi.
4. Buka file hasil export.

Yang harus dicek:
- file berhasil diunduh
- file bisa dibuka
- kolom penting ada

Checklist:
- `[ ]` export KRS berhasil
- `[ ]` export nilai berhasil
- `[ ]` export presensi berhasil
- `[ ]` file hasil export bisa dibuka

Catatan:

## Bagian 10. UI, Search, Filter, dan Navigasi

Periksa:
- tombol kembali berjalan
- search tidak merusak filter
- pagination tetap stabil
- tidak ada link buntu

Checklist:
- `[ ]` tombol kembali bekerja
- `[ ]` search stabil
- `[ ]` filter stabil
- `[ ]` pagination stabil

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
