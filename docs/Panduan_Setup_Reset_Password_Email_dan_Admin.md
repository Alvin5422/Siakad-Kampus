# Panduan Setup Reset Password Email dan Fallback Admin

Panduan ini dipakai agar fitur:

- verifikasi email profil
- reset password via email OTP
- reset password via fallback admin

siap dipakai secara aman di lingkungan kampus.

## 1. Konfigurasi Email

Isi variabel berikut di file `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=akun-email-kampus@domain.ac.id
MAIL_PASSWORD=password-atau-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=akun-email-kampus@domain.ac.id
MAIL_FROM_NAME="SIAKAD STIKS"
```

Catatan:

- Untuk Gmail, gunakan `App Password`, bukan password login biasa.
- Untuk produksi, jangan gunakan `MAIL_MAILER=log`.
- Setelah mengubah `.env`, jalankan:

```bash
php artisan config:clear
```

atau di server produksi:

```bash
php artisan config:cache
```

## 2. Jalur Reset Password yang Aktif

Sistem saat ini memakai dua jalur resmi:

1. `Email OTP`
   - user memasukkan identitas kampus
   - user memilih jalur email
   - sistem mengirim OTP ke email utama yang sudah diverifikasi

2. `Fallback Admin`
   - dipakai jika user tidak bisa mengakses email
   - superadmin membuat OTP manual dari detail user
   - OTP diberikan langsung setelah identitas user diverifikasi di kampus

Nomor WhatsApp tetap boleh disimpan pada profil, tetapi tidak dipakai sebagai jalur reset password aktif.

## 3. Checklist Siap Pakai

Sebelum publish, pastikan:

1. `MAIL_*` sudah benar.
2. `MAIL_FROM_ADDRESS` menggunakan email resmi kampus.
3. Satu akun mahasiswa diuji verifikasi email.
4. Satu akun dosen diuji verifikasi email.
5. Uji reset password via email OTP.
6. Uji jalur fallback `ketemu admin` dengan OTP manual dari superadmin.
7. SOP verifikasi identitas user sudah disiapkan untuk reset manual.

## 4. Tempat Cek Status Kesiapan

Masuk ke:

- `Superadmin > Pengaturan Sistem`

Lalu lihat panel:

- `Kesiapan Reset Password`

Panel itu akan menunjukkan:

- email OTP siap atau belum
- fallback admin aktif sebagai jalur cadangan
- bagian `.env` yang masih harus dilengkapi
