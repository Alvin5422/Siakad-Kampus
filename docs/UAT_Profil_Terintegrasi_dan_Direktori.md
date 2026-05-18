# UAT Profil Terintegrasi dan Direktori Kontak Kampus

Dokumen ini dipakai untuk menguji:
- biodata terintegrasi per role
- upload dokumen pendukung
- direktori kontak kampus
- profil publik internal dosen, mahasiswa, BAAK, superadmin, dan pimpinan kampus

## Identitas Pengujian

- Tanggal:
- Penguji:
- Environment:
- Browser:

## Status Hasil

- [ ] Lulus
- [ ] Lulus dengan catatan
- [ ] Gagal

## 1. Uji Profil Mahasiswa

- [ ] Login sebagai `tester.mahasiswa@stiks.local`
- [ ] Buka menu `Profil`
- [ ] Ubah nama panggilan, tempat lahir, agama, dan email kampus
- [ ] Pilih dosen wali lalu simpan
- [ ] Upload minimal 1 dokumen mahasiswa, misalnya `Scan KTP`
- [ ] Pastikan notifikasi sukses muncul
- [ ] Buka ulang halaman profil dan cek data tetap tersimpan
- [ ] Klik link dokumen yang sudah diupload dan pastikan file bisa dibuka

Catatan:

## 2. Uji Profil Dosen

- [ ] Login sebagai `tester.dosen@stiks.local`
- [ ] Buka menu `Profil`
- [ ] Isi gelar depan/belakang, status kepegawaian, jabatan akademik, dan bidang keahlian
- [ ] Upload minimal 1 dokumen dosen, misalnya `Sertifikat Dosen`
- [ ] Simpan profil
- [ ] Pastikan data tampil kembali setelah reload halaman

Catatan:

## 3. Uji Profil BAAK / Superadmin

- [ ] Login sebagai `tester.baak@stiks.local`
- [ ] Buka menu `Profil`
- [ ] Lengkapi jabatan, unit kerja, dan kontak publik
- [ ] Upload minimal 1 dokumen pendukung
- [ ] Simpan dan cek hasilnya
- [ ] Ulangi langkah inti yang sama untuk `tester.superadmin@stiks.local`

Catatan:

## 4. Uji Direktori Kontak dari Portal Mahasiswa

- [ ] Login sebagai `tester.mahasiswa@stiks.local`
- [ ] Buka `KRS Online`
- [ ] Pastikan kartu kontak akademik tampil
- [ ] Klik nama `Dosen Wali`
- [ ] Pastikan halaman profil dosen terbuka
- [ ] Kembali ke `KRS Online`, klik `Ketua Program Studi`
- [ ] Pastikan halaman profil dosen/kaprodi terbuka
- [ ] Klik `Kontak BAAK`
- [ ] Pastikan halaman profil staff BAAK terbuka
- [ ] Klik `Kontak Sistem`
- [ ] Pastikan halaman profil superadmin terbuka
- [ ] Klik `Pimpinan Kampus`
- [ ] Pastikan halaman profil pimpinan kampus terbuka

Catatan:

## 5. Uji Direktori dari Kelas, Materi, dan Tugas

- [ ] Buka `Ruang Kelas`
- [ ] Pastikan kartu dosen pengampu tampil di setiap kelas
- [ ] Klik nama dosen pengampu
- [ ] Pastikan halaman profil dosen terbuka
- [ ] Buka halaman `Materi`
- [ ] Klik nama dosen pada salah satu materi
- [ ] Pastikan profil dosen terbuka
- [ ] Buka halaman `Tugas`
- [ ] Klik nama dosen di bagian header
- [ ] Pastikan profil dosen terbuka

Catatan:

## 6. Uji Input Dokumen dari Superadmin

### Mahasiswa
- [ ] Login sebagai `tester.superadmin@stiks.local`
- [ ] Buka `Data Mahasiswa`
- [ ] Tambah mahasiswa baru dengan minimal 1 dokumen pendukung
- [ ] Pastikan data mahasiswa tersimpan
- [ ] Edit mahasiswa yang sama dan upload dokumen lain
- [ ] Pastikan perubahan tersimpan
- [ ] Klik nama mahasiswa di tabel
- [ ] Pastikan halaman profil publik internal mahasiswa terbuka

### Dosen
- [ ] Buka `Data Dosen`
- [ ] Tambah dosen baru dengan minimal 1 dokumen pendukung
- [ ] Pastikan data dosen tersimpan
- [ ] Edit dosen yang sama dan upload dokumen lain
- [ ] Pastikan perubahan tersimpan
- [ ] Klik nama dosen di tabel
- [ ] Pastikan halaman profil publik dosen terbuka

Catatan:

## 7. Uji Import dengan Metadata Dokumen

- [ ] Siapkan file template mahasiswa yang memuat kolom dokumen referensi
- [ ] Import file mahasiswa
- [ ] Pastikan import sukses
- [ ] Buka salah satu profil mahasiswa hasil import dan cek data referensi dokumen tercatat
- [ ] Ulangi langkah yang sama untuk import dosen

Catatan:

## Ringkasan Bug

- Halaman:
- Langkah:
- Hasil seharusnya:
- Hasil yang muncul:
- Screenshot:

## Keputusan Akhir

- [ ] Modul profil terintegrasi siap UAT lanjutan
- [ ] Modul profil terintegrasi perlu revisi
