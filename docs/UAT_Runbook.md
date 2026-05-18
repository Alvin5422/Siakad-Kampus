# Runbook UAT SIAKAD STIKS

Dokumen ini menjadi panduan urutan pengujian manual agar UAT berjalan rapi, tidak melompat-lompat, dan mudah dilacak hasilnya.

## UAT Itu Ngapain Sebenarnya?

UAT bukan sekadar membuka halaman lalu melihat tampilannya.

Saat UAT, penguji harus:
- login dengan akun role yang sesuai
- membuka menu yang diuji
- melakukan aksi nyata
- melihat apakah hasilnya sesuai harapan
- mencatat bug kalau hasilnya salah

Contoh:
- bukan hanya buka halaman `KRS`
- tapi klik `Tambah KRS`, pilih mahasiswa, pilih tahun akademik, pilih kelas, simpan, lalu cek apakah KRS benar-benar muncul dan statusnya sesuai

## Cara Mengisi Checklist

Untuk setiap butir UAT:
- centang jika fitur benar-benar berhasil
- jangan centang kalau hanya halaman berhasil dibuka tetapi fungsi utamanya belum diuji
- isi bagian `Catatan` jika ada error, tampilan aneh, data tidak tersimpan, atau hasil tidak sesuai

Format catatan bug yang disarankan:
- Halaman:
- Langkah:
- Hasil seharusnya:
- Hasil yang muncul:
- Screenshot:

## Urutan UAT Yang Disarankan

1. `Superadmin`
2. `BAAK`
3. `Dosen`
4. `Mahasiswa`

## Kenapa Urutannya Begini

- `Superadmin` harus diuji lebih dulu karena role ini menyiapkan data dasar: user, program studi, tahun akademik, mata kuliah, kelas kuliah, KRS, nilai, KHS, dan transkrip.
- `BAAK` diuji setelah data akademik dasar siap, karena modul BAAK bergantung pada data yang dibuat oleh superadmin.
- `Dosen` diuji setelah kelas kuliah dan relasi dosen sudah benar, supaya dosen langsung punya kelas untuk diuji.
- `Mahasiswa` diuji paling akhir karena pengalaman mahasiswa bergantung pada KRS, materi, tugas, presensi, nilai, KHS, dan transkrip yang sudah disiapkan sebelumnya.

## Akun Tester Aktif

- `Superadmin`
  - Email: `tester.superadmin@stiks.local`
  - Password: `Superadmin123!`
- `BAAK`
  - Email: `tester.baak@stiks.local`
  - Password: `Baak12345!`
- `Dosen`
  - Email: `tester.dosen@stiks.local`
  - Password: `Dosen12345!`
- `Mahasiswa`
  - Email: `tester.mahasiswa@stiks.local`
  - Password: `Mahasiswa123!`

## Skenario UAT Yang Aman

### Tahap 0. Backup dan Recovery
- login sebagai superadmin
- buka `Backup Sistem`, lalu:
  - buat 1 backup logis JSON
  - buat 1 backup database penuh SQL
  - unduh file backup
  - cek riwayat backup dan statusnya
- uji restore hanya di database salinan/UAT:
  - masukkan konfirmasi `RESTORE DATABASE`
  - jalankan restore
  - verifikasi login dan data inti setelah restore
- buka `Activity Log`, lalu:
  - pastikan aktivitas backup dan restore tercatat

### Tahap 1. Superadmin
- login sebagai superadmin
- buka `Manajemen User`, lalu:
  - tambah 1 user uji
  - ubah status user
  - uji bulk action
  - uji export Excel
- buka `Program Studi`, lalu:
  - tambah 1 prodi
  - edit nama prodi
  - uji nonaktifkan/hapus sesuai aturan
- buka `Tahun Akademik`, lalu:
  - tambah 1 periode baru
  - edit periodenya
  - aktifkan salah satu periode
- buka `Mata Kuliah`, lalu:
  - tambah 1 mata kuliah
  - edit datanya
- buka `Kelas Kuliah`, lalu:
  - tambah 1 kelas
  - edit jadwal
  - cek relasi dosen, prodi, dan tahun akademik
- buka `KRS`, lalu:
  - buat 1 KRS
  - ubah statusnya
  - cek detail mata kuliah
- buka `Nilai`, lalu:
  - isi nilai 1 mahasiswa
  - cek nilai akhir dan huruf
- buka `KHS` dan `Transkrip`, lalu:
  - pilih mahasiswa
  - tampilkan data
  - coba cetak PDF
- buka `Role & Permission`, lalu:
  - ubah 1 permission role
  - simpan
- buka `Pengaturan`, lalu:
  - ubah notifikasi atau periode KRS
  - simpan
- buka `Activity Log`, lalu:
  - pastikan aksi-aksi tadi tercatat

### Tahap 2. BAAK
- login sebagai BAAK
- buka dashboard dan pastikan statistik tampil
- buka data mahasiswa lalu uji search dan pagination
- buka data dosen lalu uji search
- buka program studi lalu cek data tampil
- buka mata kuliah lalu uji filter
- buka kelas kuliah lalu cek jadwal tampil benar
- buka laporan lalu:
  - filter tahun akademik
  - filter prodi
  - export rekap KRS
  - export rekap nilai
  - export rekap presensi

### Tahap 3. Dosen
- login sebagai dosen
- buka dashboard
- buka ruang kelas lalu masuk ke salah satu kelas
- tambah 1 materi lalu cek apakah materi tampil
- tambah 1 tugas lalu cek deadline dan deskripsi
- buka pengumpulan tugas lalu cek daftar mahasiswa
- buka presensi lalu isi status hadir/izin/alpa
- buka input nilai lalu isi atau edit nilai mahasiswa
- pastikan dosen tidak bisa melihat kelas dosen lain

### Tahap 4. Mahasiswa
- login sebagai mahasiswa
- buka dashboard
- buka `KRS Online`, lalu:
  - pilih kelas
  - simpan draft atau ajukan
- buka `Ruang Kelas`, lalu masuk ke kelas sendiri
- buka materi dan cek file bisa dibuka/diunduh
- buka tugas lalu:
  - lihat detail tugas
  - upload file tugas
  - upload ulang jika perlu
- buka presensi dan cek riwayat tampil
- buka `KHS` dan `Transkrip`, lalu pastikan hanya data miliknya yang muncul
- buka profil lalu uji update profil dan ganti password

## Aturan Selama UAT

- Gunakan dokumen UAT per role sebagai checklist utama.
- Catat setiap bug dengan halaman, langkah kejadian, dan hasil yang muncul.
- Jangan ganti data inti sembarangan setelah tahap superadmin selesai, kecuali memang bagian dari pengujian.
- Jika ada bug di role awal, perbaiki dulu sebelum lanjut ke role berikutnya.

## Dokumen Checklist

- [Panduan Restore Aman dan Recovery](./Panduan_Restore_Aman_dan_Recovery.md)
- [UAT Backup dan Recovery](./UAT_Backup_dan_Recovery.md)
- [UAT Superadmin - Operasional](./UAT_Superadmin_Operasional.md)
- [UAT Superadmin - Manajemen User](./UAT_Manajemen_User_Superadmin.md)
- [UAT Import Mahasiswa dan Dosen](./UAT_Import_Mahasiswa_Dosen.md)
- [UAT Profil Terintegrasi dan Direktori](./UAT_Profil_Terintegrasi_dan_Direktori.md)
- [UAT BAAK](./UAT_BAAK.md)
- [UAT Dosen](./UAT_Dosen.md)
- [UAT Mahasiswa](./UAT_Mahasiswa.md)
- [UAT Operator Informasi](./UAT_Operator_Informasi.md)
- [SOP Penggunaan Per Role](./SOP_Penggunaan_Per_Role.md)
