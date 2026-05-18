# UAT Superadmin Operasional SIAKAD STIKS

Dokumen ini dipakai untuk pengujian manual seluruh modul `Superadmin` yang berhubungan dengan operasional sistem kampus. Dokumen ini sengaja dibuat rinci agar penguji tidak hanya membuka halaman, tetapi benar-benar melakukan aksi, memeriksa hasil, dan mencatat masalah bila ada.

Dokumen ini melengkapi:
- [UAT Superadmin - Manajemen User](./UAT_Manajemen_User_Superadmin.md)
- [UAT Backup dan Recovery](./UAT_Backup_dan_Recovery.md)
- [UAT Import Mahasiswa dan Dosen](./UAT_Import_Mahasiswa_Dosen.md)
- [UAT Profil Terintegrasi dan Direktori](./UAT_Profil_Terintegrasi_dan_Direktori.md)

## Tujuan UAT Superadmin

Pastikan superadmin dapat:
- login dan bekerja stabil di dashboard
- menyiapkan semester aktif dan aturan operasional akademik
- mengelola master data inti
- mengelola akun, akses, dan role pengguna
- mengelola KRS, nilai, KHS, transkrip, yudisium, dan wisuda
- menjaga sistem tetap aman melalui backup, log, dan pengaturan

## Akun Tester

- Email: `tester.superadmin@stiks.local`
- Password: `Superadmin123!`

## Identitas Pengujian

- Tanggal:
- Nama Penguji:
- Lingkungan:
- URL Aplikasi:
- Browser:
- Catatan Awal:

## Aturan Pengujian

1. Jangan hanya membuka halaman.
2. Lakukan aksi nyata sampai data berubah atau sistem memberi hasil.
3. Setelah menekan tombol, selalu cek hasil akhirnya.
4. Jika ada bug, catat halaman, langkah, hasil seharusnya, hasil aktual, dan screenshot.
5. Jika bug memengaruhi modul berikutnya, perbaiki dulu sebelum lanjut.

## Status Hasil

- `[ ]` Lulus
- `[ ]` Gagal
- `[ ]` Perlu Perbaikan
- `[ ]` Tidak Diuji

## Bagian 1. Login, Dashboard, dan Navigasi

## 1.1 Login Superadmin

Langkah uji:
1. Buka halaman login.
2. Masukkan email superadmin.
3. Masukkan password yang benar.
4. Klik `Login`.

Yang harus dicek:
- masuk ke dashboard superadmin
- tidak muncul error validasi
- sidebar superadmin tampil lengkap
- bar bantuan role tampil

Checklist:
- `[ ]` login berhasil
- `[ ]` redirect ke dashboard benar
- `[ ]` menu superadmin tampil lengkap

Catatan:

## 1.2 Dashboard Superadmin

Langkah uji:
1. Buka dashboard superadmin.
2. Periksa kartu statistik utama.
3. Periksa status periode KRS dan periode nilai.
4. Periksa antrean approval KRS.
5. Periksa activity log terbaru.
6. Periksa backup terbaru.

Yang harus dicek:
- semester aktif tampil
- angka ringkasan masuk akal
- status operasional mengikuti pengaturan sistem
- link aksi cepat mengarah ke halaman yang benar

Checklist:
- `[ ]` semester aktif tampil
- `[ ]` status KRS tampil
- `[ ]` status input nilai tampil
- `[ ]` antrean approval tampil
- `[ ]` backup terbaru tampil
- `[ ]` aktivitas terbaru tampil

Catatan:

## 1.3 Laporan Eksekutif

Langkah uji:
1. Buka menu `Laporan Eksekutif`.
2. Periksa tren KRS.
3. Periksa distribusi status mahasiswa.
4. Periksa distribusi nilai.
5. Periksa ringkasan kesehatan akun dan backup.

Yang harus dicek:
- chart tidak kosong jika data tersedia
- angka konsisten dengan data sistem
- catatan kritis eksekutif tampil logis

Checklist:
- `[ ]` halaman terbuka
- `[ ]` grafik tampil
- `[ ]` ringkasan eksekutif tampil

Catatan:

## Bagian 2. Manajemen User, Profil, dan Akses

Gunakan dokumen pendamping [UAT Manajemen User Superadmin](./UAT_Manajemen_User_Superadmin.md) sebagai acuan utama. Di bagian ini fokusnya pada alur akses dan hubungan ke modul akademik.

## 2.1 Pembuatan Akun User

Langkah uji:
1. Buka `Manajemen User`.
2. Tambah 1 akun `mahasiswa`.
3. Tambah 1 akun `dosen`.
4. Tambah 1 akun `baak` bila perlu.
5. Tambah 1 akun `operator_informasi` bila perlu.

Yang harus dicek:
- akun tersimpan
- role tersimpan benar
- status aktif/nonaktif sesuai pilihan
- akun bisa dilihat di daftar user

Checklist:
- `[ ]` akun mahasiswa bisa dibuat
- `[ ]` akun dosen bisa dibuat
- `[ ]` akun role lain bisa dibuat
- `[ ]` role user benar

Catatan:

## 2.2 Hubungkan Akun ke Profil Akademik

Langkah uji:
1. Siapkan 1 profil mahasiswa tanpa akun.
2. Buat akun login lalu hubungkan ke profil mahasiswa itu.
3. Siapkan 1 profil dosen tanpa akun.
4. Buat akun login lalu hubungkan ke profil dosen itu.

Yang harus dicek:
- hanya profil yang belum terhubung yang bisa dipilih
- sistem menolak hubungan ganda
- setelah disimpan, profil menampilkan akun terkait

Checklist:
- `[ ]` akun bisa dihubungkan ke mahasiswa
- `[ ]` akun bisa dihubungkan ke dosen
- `[ ]` profil ganda ditolak

Catatan:

## 2.3 Akses KRS Setelah Akun Dibuat

Langkah uji:
1. Buat atau siapkan 1 mahasiswa dengan akun login aktif.
2. Pastikan mahasiswa itu punya profil, role benar, dan prodi benar.
3. Pastikan semester aktif sudah ada.
4. Pastikan periode KRS dibuka.
5. Pastikan kelas kuliah sudah tersedia.
6. Login sebagai mahasiswa sampel itu.
7. Buka `KRS Online`.

Yang harus dicek:
- menu KRS bisa dibuka
- kelas yang sesuai bisa tampil
- mahasiswa tidak error karena data profil/akun belum lengkap

Checklist:
- `[ ]` akun mahasiswa bisa membuka KRS
- `[ ]` data kelas tampil
- `[ ]` tidak ada konflik profil dan akun

Catatan:

## Bagian 3. Program Studi

## 3.1 Tambah Program Studi

Langkah uji:
1. Buka `Program Studi`.
2. Klik `Tambah Program Studi`.
3. Isi kode prodi.
4. Isi nama prodi.
5. Isi jenjang bila tersedia.
6. Simpan.

Yang harus dicek:
- data tampil di daftar
- kode unik
- pencarian menemukan data baru

Checklist:
- `[ ]` tambah prodi berhasil
- `[ ]` data tersimpan benar

Catatan:

## 3.2 Edit Program Studi

Langkah uji:
1. Cari prodi yang baru dibuat.
2. Klik `Edit`.
3. Ubah nama atau keterangannya.
4. Simpan.

Yang harus dicek:
- perubahan muncul di daftar
- tidak memecah relasi data lama

Checklist:
- `[ ]` edit prodi berhasil

Catatan:

## 3.3 Arsip dan Pulihkan Program Studi

Langkah uji:
1. Pilih 1 prodi yang aman diuji.
2. Klik `Arsipkan`.
3. Pindah ke filter `Data Terarsip`.
4. Klik `Pulihkan`.

Yang harus dicek:
- data hilang dari daftar aktif
- data muncul di daftar terarsip
- data kembali ke daftar aktif setelah dipulihkan

Checklist:
- `[ ]` arsip prodi berhasil
- `[ ]` restore prodi berhasil

Catatan:

## Bagian 4. Tahun Akademik dan Pengaturan Semester

## 4.1 Tambah Tahun Akademik

Langkah uji:
1. Buka `Tahun Akademik`.
2. Tambah 1 periode baru.
3. Isi semester, tahun, tanggal mulai, tanggal selesai.
4. Simpan.

Yang harus dicek:
- periode tampil di daftar
- format periode jelas
- data tanggal benar

Checklist:
- `[ ]` tambah periode berhasil

Catatan:

## 4.2 Aktivasi Tahun Akademik

Langkah uji:
1. Pilih salah satu periode.
2. Klik aksi `Aktifkan`.

Yang harus dicek:
- hanya satu periode aktif
- dashboard ikut berubah
- data turunan memakai periode aktif terbaru

Checklist:
- `[ ]` aktivasi periode berhasil
- `[ ]` hanya satu yang aktif

Catatan:

## 4.3 Pengaturan Periode KRS dan Nilai

Langkah uji:
1. Buka `Pengaturan Sistem`.
2. Ubah tanggal buka dan tutup KRS.
3. Ubah status input nilai.
4. Ubah role approver KRS.
5. Simpan.

Yang harus dicek:
- nilai pengaturan tersimpan
- dashboard ikut berubah
- modul KRS dan nilai mengikuti aturan baru

Checklist:
- `[ ]` pengaturan KRS bisa disimpan
- `[ ]` pengaturan nilai bisa disimpan
- `[ ]` role approver bisa disimpan

Catatan:

## Bagian 5. Mata Kuliah dan Kelas Kuliah

## 5.1 Tambah Mata Kuliah

Langkah uji:
1. Buka `Mata Kuliah`.
2. Tambah 1 mata kuliah.
3. Isi kode, nama, SKS, prodi.
4. Simpan.

Yang harus dicek:
- data muncul di daftar
- relasi prodi benar
- kode unik

Checklist:
- `[ ]` tambah mata kuliah berhasil

Catatan:

## 5.2 Tambah Kelas Kuliah

Langkah uji:
1. Buka `Kelas Kuliah`.
2. Tambah 1 kelas.
3. Pilih mata kuliah.
4. Pilih dosen pengampu.
5. Pilih tahun akademik.
6. Isi jadwal, kuota, dan kelas.
7. Simpan.

Yang harus dicek:
- relasi mata kuliah benar
- relasi dosen benar
- relasi tahun akademik benar
- kuota terbaca

Checklist:
- `[ ]` tambah kelas berhasil
- `[ ]` relasi data benar

Catatan:

## 5.3 Edit dan Arsip Kelas

Langkah uji:
1. Edit jadwal kelas.
2. Edit kuota kelas.
3. Arsipkan kelas uji jika aman.
4. Pulihkan kembali.

Yang harus dicek:
- perubahan tersimpan
- arsip dan pulih berjalan

Checklist:
- `[ ]` edit kelas berhasil
- `[ ]` arsip kelas berhasil
- `[ ]` restore kelas berhasil

Catatan:

## Bagian 6. Mahasiswa dan Dosen

## 6.1 Tambah Profil Mahasiswa Manual

Langkah uji:
1. Buka `Data Mahasiswa`.
2. Tambah 1 profil mahasiswa manual.
3. Isi identitas minimal.
4. Simpan.
5. Jika fitur tersedia, generate akun login.

Yang harus dicek:
- profil tersimpan
- akun login bisa dibuat
- relasi akun ke profil benar

Checklist:
- `[ ]` tambah profil mahasiswa berhasil
- `[ ]` generate akun mahasiswa berhasil

Catatan:

## 6.2 Import Mahasiswa

Langkah uji:
1. Siapkan file import mahasiswa.
2. Import melalui panel import.
3. Periksa hasil.

Yang harus dicek:
- data masuk
- prodi benar
- akun terbentuk bila dipilih

Checklist:
- `[ ]` import mahasiswa berhasil

Catatan:

## 6.3 Tambah Profil Dosen Manual

Langkah uji:
1. Buka `Data Dosen`.
2. Tambah 1 profil dosen.
3. Isi NIDN atau kode dosen.
4. Simpan.
5. Generate akun login bila perlu.

Yang harus dicek:
- profil tersimpan
- dosen tanpa NIDN bisa dibuat bila kode internal diisi
- akun login tersambung benar

Checklist:
- `[ ]` tambah profil dosen berhasil
- `[ ]` dosen tanpa NIDN bisa dibuat
- `[ ]` generate akun dosen berhasil

Catatan:

## 6.4 Import Dosen

Langkah uji:
1. Siapkan file import dosen.
2. Import lewat panel.
3. Periksa sampel hasil.

Checklist:
- `[ ]` import dosen berhasil

Catatan:

## 6.5 Arsip dan Pulihkan Profil

Checklist:
- `[ ]` arsip mahasiswa berhasil
- `[ ]` restore mahasiswa berhasil
- `[ ]` arsip dosen berhasil
- `[ ]` restore dosen berhasil

Catatan:

## Bagian 7. KRS

## 7.1 Pembuatan KRS

Langkah uji:
1. Buka `KRS`.
2. Buat 1 KRS untuk mahasiswa yang valid.
3. Tambahkan kelas yang sesuai.
4. Simpan.

Yang harus dicek:
- mahasiswa benar
- kelas benar
- total SKS masuk akal

Checklist:
- `[ ]` KRS bisa dibuat

Catatan:

## 7.2 Validasi KRS

Lakukan uji:
- pilih kelas ganda
- pilih kelas penuh
- pilih kondisi yang tidak sesuai aturan

Yang harus dicek:
- sistem menolak data yang salah
- pesan validasi jelas

Checklist:
- `[ ]` kelas ganda ditolak
- `[ ]` kelas penuh ditolak
- `[ ]` konflik aturan ditolak

Catatan:

## 7.3 Approval KRS

Langkah uji:
1. Ubah status KRS menjadi `diajukan`.
2. Approve KRS.
3. Uji juga penolakan KRS lain.

Yang harus dicek:
- status berubah
- reviewer tercatat
- catatan approval tersimpan
- notifikasi terkait masuk

Checklist:
- `[ ]` approval berhasil
- `[ ]` penolakan berhasil
- `[ ]` catatan approval tercatat

Catatan:

## Bagian 8. Nilai, KHS, dan Transkrip

## 8.1 Input Nilai

Langkah uji:
1. Buka modul `Nilai`.
2. Isi nilai 1 mahasiswa.
3. Simpan.
4. Ubah nilai itu sekali lagi.

Yang harus dicek:
- nilai tersimpan
- pembaruan nilai berjalan
- nilai akhir atau huruf tampil

Checklist:
- `[ ]` input nilai berhasil
- `[ ]` edit nilai berhasil

Catatan:

## 8.2 Lock Periode Nilai

Langkah uji:
1. Tutup periode nilai dari pengaturan.
2. Coba simpan nilai.
3. Buka lagi periode nilai.
4. Coba simpan nilai.

Yang harus dicek:
- saat tutup, simpan ditolak
- saat buka, simpan berhasil

Checklist:
- `[ ]` lock nilai berjalan
- `[ ]` unlock nilai berjalan

Catatan:

## 8.3 KHS

Langkah uji:
1. Buka `KHS`.
2. Pilih mahasiswa.
3. Tampilkan hasil.
4. Cetak PDF.

Checklist:
- `[ ]` KHS tampil
- `[ ]` PDF KHS bisa dicetak

Catatan:

## 8.4 Transkrip

Langkah uji:
1. Buka `Transkrip`.
2. Pilih mahasiswa.
3. Tampilkan transkrip.
4. Cetak PDF.

Checklist:
- `[ ]` transkrip tampil
- `[ ]` PDF transkrip bisa dicetak

Catatan:

## Bagian 9. Role, Permission, dan Pengaturan Sistem

## 9.1 Role dan Permission

Langkah uji:
1. Buka `Role & Permission`.
2. Ubah 1 permission role.
3. Simpan.
4. Kembalikan seperti semula jika perlu.

Yang harus dicek:
- perubahan tersimpan
- tidak ada error hak akses

Checklist:
- `[ ]` halaman role terbuka
- `[ ]` permission role bisa diubah

Catatan:

## 9.2 Pengaturan Sistem Umum

Langkah uji:
1. Ubah satu pengaturan identitas kampus.
2. Ubah satu pengaturan operasional umum.
3. Simpan.

Yang harus dicek:
- data tersimpan
- tampilan terkait ikut berubah jika relevan

Checklist:
- `[ ]` pengaturan umum bisa diubah

Catatan:

## Bagian 10. Activity Log dan Backup

## 10.1 Activity Log

Langkah uji:
1. Buka `Activity Log`.
2. Gunakan filter `actor`.
3. Gunakan filter `type`.
4. Gunakan search.
5. Buka hasil log terbaru.

Yang harus dicek:
- log aksi penting ada
- route atau konteks tampil
- IP tampil jika tersedia

Checklist:
- `[ ]` activity log terbuka
- `[ ]` filter berjalan
- `[ ]` log aksi penting ada

Catatan:

## 10.2 Backup Sistem

Langkah uji:
1. Buat backup logis JSON.
2. Buat backup SQL penuh bila tersedia.
3. Unduh file backup.
4. Periksa riwayat backup.

Yang harus dicek:
- backup berhasil
- file bisa diunduh
- log backup tercatat

Checklist:
- `[ ]` backup logis berhasil
- `[ ]` backup SQL berhasil
- `[ ]` download backup berhasil

Catatan:

## Bagian 11. Yudisium dan Wisuda

## 11.1 Yudisium

Langkah uji:
1. Buka `Yudisium & Wisuda`.
2. Periksa daftar kandidat.
3. Tetapkan 1 mahasiswa ke status `yudisium` jika syaratnya terpenuhi.

Yang harus dicek:
- kandidat tampil
- status berubah benar

Checklist:
- `[ ]` kandidat yudisium tampil
- `[ ]` status yudisium bisa ditetapkan

Catatan:

## 11.2 Wisuda

Langkah uji:
1. Buat 1 periode wisuda.
2. Pilih mahasiswa berstatus `wisuda`.
3. Assign ke periode wisuda.
4. Cetak rekap lulusan.

Yang harus dicek:
- periode tersimpan
- peserta masuk ke periode
- status mahasiswa menjadi lulus bila memang begitu alurnya
- rekap bisa dicetak

Checklist:
- `[ ]` periode wisuda bisa dibuat
- `[ ]` peserta bisa diassign
- `[ ]` rekap lulusan bisa dicetak

Catatan:

## Bagian 12. UI, Search, Filter, dan Konsistensi Panel

Lakukan pengecekan umum:
- search berjalan
- filter berjalan
- tidak ada tombol mati
- badge status konsisten
- layout masih nyaman di mobile

Checklist:
- `[ ]` search berjalan
- `[ ]` filter berjalan
- `[ ]` tombol tidak mati
- `[ ]` UI desktop rapi
- `[ ]` UI mobile masih bisa dipakai

Catatan:

## Ringkasan Temuan

### Bug atau Kendala
- 1.
- 2.
- 3.

### Dampak
- 1.
- 2.
- 3.

### Rekomendasi Perbaikan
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
