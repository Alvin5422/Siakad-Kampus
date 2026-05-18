# SOP Penggunaan SIAKAD Per Role

Dokumen ini adalah pedoman operasional resmi untuk penggunaan SIAKAD setelah sistem dinyatakan layak dipakai. Fokus dokumen ini bukan testing, tetapi tata cara kerja harian, mingguan, semesteran, serta alur eskalasi bila terjadi masalah.

Dokumen ini dipakai oleh:
- superadmin
- BAAK
- dosen
- mahasiswa
- operator informasi

## Tujuan SOP

SOP ini menjelaskan:
- fungsi utama setiap role
- batas kewenangan tiap role
- urutan kerja yang benar
- cara menangani masalah akun dan akses
- siapa yang harus dihubungi bila terjadi kendala

## Prinsip Umum Penggunaan SIAKAD

Semua role harus mengikuti prinsip berikut:

1. Gunakan akun masing-masing, jangan berbagi akun.
2. Jangan mengubah data yang bukan tanggung jawab role Anda.
3. Setiap perubahan penting harus dicek hasilnya sebelum pindah halaman.
4. Bila terjadi masalah, catat halaman, tindakan yang dilakukan, dan hasil yang muncul.
5. Masalah akademik dan masalah sistem harus dibedakan agar eskalasinya tepat.

---

# 1. SOP Superadmin

## Fungsi Utama Superadmin

Superadmin bertanggung jawab atas:
- pengaturan sistem
- master data akademik
- manajemen user dan role
- backup dan restore
- monitoring log dan audit
- kontrol periode KRS dan nilai
- pengawasan yudisium dan wisuda
- dokumentasi masalah sistem

## Kewenangan Superadmin

Superadmin boleh:
- membuat dan mengubah user
- mengaktifkan atau menonaktifkan akun
- menghubungkan akun ke profil mahasiswa atau dosen
- menambah dan mengubah program studi, mata kuliah, kelas, dan tahun akademik
- membuka dan menutup periode KRS serta nilai
- menjalankan backup
- melakukan restore sesuai SOP recovery

Superadmin tidak boleh:
- restore database produksi tanpa backup baru
- menghapus data penting tanpa cek dampak
- mengubah permission tanpa catatan administrasi singkat
- membuat lebih dari satu tahun akademik aktif

## Tugas Harian Superadmin

1. Login ke dashboard superadmin.
2. Cek status semester aktif.
3. Cek status periode KRS dan input nilai.
4. Cek notifikasi sistem.
5. Cek activity log untuk perubahan penting.
6. Cek backup terbaru.
7. Cek antrean approval bila sistem memakai approver gabungan.

## Tugas Mingguan Superadmin

1. Cek data user aktif, nonaktif, suspended, dan belum lengkap.
2. Cek data mahasiswa dan dosen yang belum punya akun.
3. Cek konsistensi kelas kuliah dan dosen pengampu.
4. Cek log backup dan hasil uji unduh file backup.
5. Cek laporan eksekutif.

## Tugas Semesteran Superadmin

1. Buat atau aktifkan tahun akademik baru.
2. Atur tanggal buka dan tutup KRS.
3. Atur tanggal buka dan tutup input nilai.
4. Verifikasi kelas kuliah yang akan dibuka.
5. Verifikasi akun dosen dan mahasiswa yang akan aktif semester ini.
6. Siapkan backup sebelum perubahan besar semester.

## SOP Login, Lupa Password, dan Masalah Akun

1. Login memakai email superadmin resmi.
2. Jika lupa password, gunakan `Lupa Password`.
3. Reset password lewat email resmi superadmin.
4. Jika email reset tidak masuk:
   - cek spam
   - cek alamat email akun
   - cek mail server
5. Jika akun utama gagal total, gunakan akun cadangan resmi.
6. Jika seluruh akun gagal, jalankan SOP recovery.

## SOP Menyiapkan Semester Baru

1. Buka menu `Tahun Akademik`.
2. Tambah atau aktifkan periode yang benar.
3. Pastikan hanya satu periode aktif.
4. Buka `Pengaturan Sistem`.
5. Isi tanggal buka dan tutup KRS.
6. Isi tanggal buka dan tutup input nilai.
7. Tentukan role approval KRS.
8. Simpan.
9. Buka dashboard dan pastikan status sudah berubah.

## SOP Membuat Akses Mahasiswa Sampai Bisa KRS

1. Pastikan `Program Studi` sudah ada.
2. Tambah profil mahasiswa manual atau import mahasiswa.
3. Jika akun login belum ada, buat akun dari `Manajemen User` atau generate dari profil mahasiswa.
4. Hubungkan akun ke profil mahasiswa yang benar.
5. Pastikan role akun adalah `mahasiswa`.
6. Pastikan akun aktif.
7. Pastikan kelas kuliah semester aktif sudah tersedia.
8. Pastikan periode KRS dibuka.
9. Uji login satu akun mahasiswa.
10. Uji buka `KRS Online`.

## SOP Membuat Akses Dosen Sampai Bisa Mengajar

1. Tambah profil dosen manual atau import dosen.
2. Pastikan dosen punya `NIDN` atau `kode_dosen`.
3. Buat akun login dosen.
4. Hubungkan akun ke profil dosen.
5. Pastikan role `dosen` benar.
6. Tambahkan dosen ke `Kelas Kuliah`.
7. Uji login dosen.
8. Pastikan dosen bisa membuka `Ruang Kelas`.

## SOP Menangani Masalah Sistem

1. Cek apakah masalah terjadi pada satu user atau banyak user.
2. Cek activity log.
3. Cek apakah masalah terkait data, role, atau pengaturan periode.
4. Jika perlu, lakukan backup sebelum koreksi besar.
5. Lakukan perbaikan paling kecil yang menyelesaikan masalah.
6. Catat tindakan perbaikan.

---

# 2. SOP BAAK

## Fungsi Utama BAAK

BAAK bertanggung jawab atas operasional akademik harian:
- memeriksa dan menyetujui KRS
- memantau data mahasiswa dan dosen
- memeriksa hasil nilai
- menyiapkan KHS dan transkrip
- menyusun laporan akademik
- menjadi penghubung awal mahasiswa dan dosen untuk masalah akademik

## Kewenangan BAAK

BAAK boleh:
- memproses KRS
- memeriksa status mahasiswa
- memeriksa nilai
- membuka KHS dan transkrip
- mengunduh atau mencetak dokumen yang diizinkan
- memantau laporan akademik

BAAK tidak boleh:
- mengubah pengaturan inti sistem tanpa izin
- mengubah role user sembarangan
- melakukan restore database
- menghapus data master inti

## Tugas Harian BAAK

1. Login ke dashboard BAAK.
2. Cek status periode KRS.
3. Cek antrean KRS yang diajukan.
4. Cek ringkasan mahasiswa aktif, dosen, dan kelas.
5. Cek pemberitahuan dari superadmin.

## Tugas Mingguan BAAK

1. Review KRS yang tertunda.
2. Review data mahasiswa yang bermasalah.
3. Review data nilai yang belum lengkap.
4. Review laporan rekap KRS, nilai, dan presensi.

## SOP Login dan Reset Password BAAK

1. Login menggunakan email BAAK resmi.
2. Jika lupa password, gunakan `Lupa Password`.
3. Reset melalui email.
4. Jika email reset gagal, hubungi superadmin.
5. Jika akun nonaktif atau suspended, hanya superadmin yang boleh memulihkan.

## SOP Approval KRS

1. Buka menu `KRS`.
2. Filter status `diajukan`.
3. Buka detail KRS.
4. Periksa:
   - mahasiswa
   - program studi
   - tahun akademik
   - kelas yang dipilih
   - total SKS
5. Jika benar, setujui.
6. Jika ada masalah, tolak dan isi catatan yang jelas.
7. Pastikan status berubah.

## SOP Pemeriksaan Nilai

1. Buka menu `Nilai`.
2. Pastikan periode nilai sedang dibuka.
3. Periksa kelengkapan nilai.
4. Jika ada koreksi administratif yang diizinkan, lakukan sesuai kebijakan kampus.
5. Pastikan hasil tersimpan.

## SOP Cetak KHS dan Transkrip

1. Buka menu `KHS` atau `Transkrip`.
2. Cari mahasiswa yang dimaksud.
3. Tampilkan data.
4. Verifikasi identitas dan isi dokumen.
5. Cetak PDF bila dibutuhkan.

## SOP Eskalasi BAAK

Hubungi `superadmin` jika:
- akun user rusak
- role user salah
- data tidak muncul karena dugaan masalah sistem
- periode KRS atau nilai tidak sinkron

Hubungi `kaprodi/dosen wali` jika:
- masalahnya terkait keputusan akademik
- ada kasus lintas mata kuliah atau lintas program studi

---

# 3. SOP Dosen

## Fungsi Utama Dosen

Dosen memakai sistem untuk:
- mengelola kelas yang diampu
- mengunggah materi kuliah
- mengunggah video pembelajaran
- membagikan referensi file dan link
- membuat tugas
- memantau pengumpulan tugas
- membuka dan mengelola presensi
- memberi nilai

## Kewenangan Dosen

Dosen boleh:
- mengelola materi pada kelasnya sendiri
- mengelola tugas pada kelasnya sendiri
- membuka sesi presensi kelasnya
- memberi nilai pada kelas yang diampu

Dosen tidak boleh:
- mengakses kelas dosen lain
- memberi nilai di luar periode yang dibuka
- mengubah pengaturan sistem

## Tugas Harian Dosen

1. Login ke dashboard dosen.
2. Cek kelas hari ini.
3. Cek deadline tugas.
4. Cek status periode nilai.
5. Buka kelas yang sedang aktif.

## Tugas Mingguan Dosen

1. Upload materi baru.
2. Periksa pengumpulan tugas.
3. Review presensi mahasiswa.
4. Lengkapi penilaian bila ada tugas yang belum dinilai.

## SOP Login dan Reset Password Dosen

1. Login memakai email dosen.
2. Jika lupa password, gunakan `Lupa Password`.
3. Reset lewat email.
4. Jika reset gagal, cek spam.
5. Jika kelas tidak muncul atau role salah, hubungi BAAK lalu superadmin.

## SOP Mengelola Kelas

1. Buka `Ruang Kelas`.
2. Pilih kelas.
3. Periksa apakah mahasiswa dan jadwal tampil benar.

## SOP Upload Materi, Video, dan Referensi

1. Masuk ke kelas.
2. Buka menu `Materi`.
3. Klik `Tambah Materi`.
4. Isi judul dan deskripsi.
5. Gunakan:
   - upload file untuk PDF/Word/PPT
   - upload video untuk video pembelajaran yang ingin ditonton langsung
   - link video untuk YouTube
   - link referensi untuk artikel, jurnal, modul, atau buku digital
6. Simpan.
7. Buka kembali materi tersebut dan cek apakah semua sumber dapat diakses.

## SOP Membuat Tugas

1. Buka kelas.
2. Masuk ke menu `Tugas`.
3. Klik `Tambah Tugas`.
4. Isi judul, deskripsi, dan deadline.
5. Simpan.
6. Buka daftar pengumpulan secara berkala.

## SOP Presensi

1. Buka kelas.
2. Masuk ke menu `Presensi`.
3. Buka sesi pertemuan.
4. Isi status mahasiswa.
5. Simpan.
6. Periksa hasilnya setelah tersimpan.

## SOP Nilai

1. Buka menu `Nilai`.
2. Pastikan periode nilai sedang terbuka.
3. Isi nilai mahasiswa.
4. Simpan.
5. Periksa hasil akhir.

---

# 4. SOP Mahasiswa

## Fungsi Utama Mahasiswa

Mahasiswa memakai sistem untuk:
- login dan memperbarui profil
- mengajukan KRS
- mengakses ruang kelas
- melihat materi dan video pembelajaran
- mengumpulkan tugas
- mengisi presensi
- melihat KHS dan transkrip

## Kewenangan Mahasiswa

Mahasiswa boleh:
- mengakses data miliknya sendiri
- mengubah profil dasar yang diizinkan
- mengajukan KRS
- mengumpulkan tugas
- mengisi presensi

Mahasiswa tidak boleh:
- mengakses data mahasiswa lain
- memakai akun orang lain
- mengubah data akademik inti

## Tugas Harian Mahasiswa

1. Login ke portal.
2. Cek dashboard.
3. Cek tugas terdekat.
4. Cek kelas hari ini.
5. Jika ada sesi presensi, isi tepat waktu.

## SOP Login dan Reset Password Mahasiswa

1. Login memakai email akun mahasiswa.
2. Jika lupa password, klik `Lupa Password`.
3. Cek inbox dan spam.
4. Reset password melalui email.
5. Jika tidak berhasil, hubungi BAAK untuk verifikasi identitas.
6. Jika akun bisa login tetapi menu KRS atau kelas tidak tampil, minta BAAK memeriksa data akademik.

## SOP Mengambil KRS

1. Buka `KRS Online`.
2. Pastikan periode KRS sedang dibuka.
3. Pilih kelas yang sesuai.
4. Cek total SKS.
5. Simpan draft jika belum final.
6. Ajukan KRS jika pilihan sudah benar.
7. Pantau status KRS sampai disetujui.

## SOP Mengakses Kelas

1. Buka `Ruang Kelas`.
2. Pilih kelas yang muncul.
3. Buka `Materi`.
4. Baca deskripsi materi.
5. Unduh file atau tonton video jika tersedia.

## SOP Mengumpulkan Tugas

1. Buka kelas.
2. Buka `Tugas`.
3. Pilih tugas.
4. Baca instruksi.
5. Upload file jawaban atau masukkan link jika diminta.
6. Simpan.
7. Cek status pengumpulan.

## SOP Presensi

1. Buka kelas atau menu presensi.
2. Pastikan sesi presensi sedang dibuka dosen.
3. Isi presensi.
4. Simpan.
5. Cek riwayat presensi.

## SOP Melihat KHS dan Transkrip

1. Buka `KHS`.
2. Periksa nilai per semester.
3. Buka `Transkrip`.
4. Periksa total SKS dan IPK.
5. Cetak PDF jika diperlukan.

---

# 5. SOP Operator Informasi

## Fungsi Utama Operator Informasi

Operator informasi bertanggung jawab atas:
- homepage kampus
- banner
- kategori artikel
- berita atau artikel
- pengumuman
- galeri kampus

## Kewenangan Operator Informasi

Operator informasi boleh:
- menulis dan mengubah konten publik
- mengatur draft, scheduled, dan published
- mengisi slug dan meta konten
- mengelola banner dan galeri

Operator informasi tidak boleh:
- mengubah data akademik inti
- mengubah role user
- mengubah pengaturan sistem akademik

## Tugas Harian Operator Informasi

1. Login ke dashboard operator informasi.
2. Cek banner aktif.
3. Cek artikel yang akan tayang.
4. Cek pengumuman aktif.
5. Cek hasil di website publik.

## SOP Login dan Reset Password Operator Informasi

1. Login menggunakan email operator informasi.
2. Jika lupa password, gunakan `Lupa Password`.
3. Reset lewat email.
4. Jika gagal, hubungi superadmin.

## SOP Kelola Homepage

1. Buka `Kelola Beranda`.
2. Ubah bagian hero, deskripsi, statistik, CTA, atau footer sesuai kebutuhan.
3. Simpan.
4. Buka website publik dan cek hasil.

## SOP Kelola Banner

1. Buka `Banner`.
2. Tambah atau edit banner.
3. Pastikan ukuran gambar sesuai standar.
4. Atur status publish.
5. Cek hasil di homepage.

## SOP Kelola Artikel

1. Buka `Artikel`.
2. Pilih kategori.
3. Isi judul, slug, isi, meta title, meta description.
4. Pilih status `draft`, `scheduled`, atau `published`.
5. Simpan.
6. Cek hasil di website publik bila dipublish.

## SOP Kelola Pengumuman

1. Buka `Pengumuman`.
2. Tambah pengumuman.
3. Isi judul, isi, tanggal, dan prioritas bila ada.
4. Publish sesuai kebutuhan.

## SOP Kelola Galeri

1. Buka `Galeri`.
2. Upload foto sesuai standar rasio.
3. Isi judul dan deskripsi.
4. Simpan.
5. Cek tampilan publik.

---

# 6. Ringkasan Eskalasi Masalah

## Hubungi BAAK Jika

- mahasiswa tidak bisa KRS
- data akademik mahasiswa tidak sesuai
- kelas atau nilai tidak muncul dari sisi layanan akademik

## Hubungi Superadmin Jika

- akun tidak bisa diakses
- role user salah
- pengaturan periode bermasalah
- ada dugaan bug sistem
- backup atau restore bermasalah

## Hubungi Dosen Wali atau Kaprodi Jika

- masalah menyangkut keputusan akademik mahasiswa
- ada konflik pengambilan mata kuliah
- ada kebijakan akademik yang perlu persetujuan

---

# 7. Penutup

SOP ini harus dipakai bersama:
- dokumen UAT
- panduan import
- panduan reset password
- pusat bantuan di dalam sistem

Kalau ada perubahan fitur, SOP ini juga harus diperbarui agar penggunaan di kampus tetap konsisten dan aman.
