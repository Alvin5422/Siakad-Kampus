# Struktur API SIAKAD STIKS

Dokumen ini menjadi acuan integrasi untuk mobile app, portal eksternal, dan layanan kampus internal. Formatnya sengaja dibuat ringkas, konsisten, dan langsung bisa dipakai tim frontend/mobile.

## 1. Standar Dasar

- base path: `/api/v1`
- format respons: `JSON`
- auth: `Bearer Token`
- role access: dipisahkan per endpoint
- list data besar: wajib `pagination`
- filter aktif: dikembalikan lagi ke client

Contoh respons sukses standar:

```json
{
  "success": true,
  "message": "OK",
  "data": {}
}
```

Contoh respons list standar:

```json
{
  "success": true,
  "message": "OK",
  "data": {
    "items": [],
    "meta": {
      "pagination": {
        "current_page": 1,
        "per_page": 15,
        "total": 120,
        "last_page": 8,
        "from": 1,
        "to": 15
      },
      "filters": {
        "search": "api",
        "status": "aktif"
      }
    }
  }
}
```

## 2. Autentikasi

### Login
- `POST /api/v1/auth/login`

Request:

```json
{
  "email": "mahasiswa@kampus.ac.id",
  "password": "Password123!",
  "device_name": "Android Mahasiswa"
}
```

Response:

```json
{
  "success": true,
  "message": "Login berhasil.",
  "data": {
    "token": "plain-text-token",
    "token_type": "Bearer",
    "user": {
      "id": 12,
      "name": "Mahasiswa API",
      "email": "mahasiswa@kampus.ac.id",
      "role": "mahasiswa"
    }
  }
}
```

### Profil token aktif
- `GET /api/v1/auth/me`

### Logout
- `POST /api/v1/auth/logout`

## 3. Endpoint per Role

### Public
- `GET /api/v1/public/overview`

### Reference
- `GET /api/v1/reference/program-studi`
- `GET /api/v1/reference/tahun-akademik/active`
- `GET /api/v1/reference/notifications`

### Mahasiswa
- `GET /api/v1/mahasiswa/dashboard`
- `GET /api/v1/mahasiswa/krs`
- `GET /api/v1/mahasiswa/khs`
- `GET /api/v1/mahasiswa/transkrip`
- `GET /api/v1/mahasiswa/kelas`
- `GET /api/v1/mahasiswa/tugas`
- `GET /api/v1/mahasiswa/presensi`
- `POST /api/v1/mahasiswa/presensi`
- `POST /api/v1/mahasiswa/tugas/submit`

### Dosen
- `GET /api/v1/dosen/dashboard`
- `GET /api/v1/dosen/kelas`
- `GET /api/v1/dosen/materi`
- `POST /api/v1/dosen/materi`
- `GET /api/v1/dosen/tugas`
- `POST /api/v1/dosen/tugas`
- `GET /api/v1/dosen/tugas/{tugas}/pengumpulan`
- `POST /api/v1/dosen/tugas/{tugas}/pengumpulan/{pengumpulan}/nilai`
- `GET /api/v1/dosen/presensi`
- `POST /api/v1/dosen/presensi/open`
- `GET /api/v1/dosen/nilai`
- `POST /api/v1/dosen/nilai`

### BAAK
- `GET /api/v1/baak/dashboard`
- `GET /api/v1/baak/laporan/summary`
- `GET /api/v1/baak/krs/approvals`
- `PATCH /api/v1/baak/krs/{krs}/approve`
- `POST /api/v1/baak/krs/approvals/batch`
- `GET /api/v1/baak/laporan/detail`

### Superadmin
- `GET /api/v1/superadmin/dashboard`
- `GET /api/v1/superadmin/users/summary`
- `GET /api/v1/superadmin/users`
- `PATCH /api/v1/superadmin/users/{user}/status`
- `POST /api/v1/superadmin/users/{user}/reset-link`
- `GET /api/v1/superadmin/backups`
- `POST /api/v1/superadmin/backups/logical`

### Operator Informasi
- `GET /api/v1/operator-informasi/dashboard`

## 4. Resource Formatter per Entitas

Agar field stabil dan tidak berubah-ubah antar endpoint, formatter sekarang dipusatkan di `app/Http/Resources/Api/V1`.

Entitas yang sudah memakai resource:
- `MahasiswaKrsResource`
- `MahasiswaAcademicRecordResource`
- `MahasiswaClassResource`
- `MahasiswaTaskResource`
- `MahasiswaAttendanceResource`
- `DosenClassResource`
- `DosenMaterialResource`
- `DosenTaskResource`
- `DosenTaskSubmissionResource`
- `DosenAttendanceSessionResource`
- `DosenGradeResource`
- `BaakProgramStudiSummaryResource`
- `BaakKrsApprovalResource`
- `SuperadminUserResource`
- `BackupLogResource`

Prinsip field:
- nama key pakai `snake_case`
- tanggal/waktu pakai `ISO-8601`
- nested object dipakai untuk kelompok data seperti `nilai`, `jadwal`, `pengumpulan`
- field yang tidak tersedia dikirim sebagai `null`, bukan dihilangkan diam-diam

## 5. Query Parameter yang Didukung

### Pagination umum
- `per_page=15`

### Filter umum yang sudah aktif

Mahasiswa:
- `/mahasiswa/khs?tahun_akademik_id=1`
- `/mahasiswa/kelas?search=pemrograman`
- `/mahasiswa/tugas?search=api&submission_status=submitted`
- `/mahasiswa/presensi?session_status=dibuka`

Dosen:
- `/dosen/kelas?search=api`
- `/dosen/materi?search=laravel`
- `/dosen/tugas?kelas_kuliah_id=10&search=quiz`
- `/dosen/presensi?kelas_kuliah_id=10&status=dibuka`
- `/dosen/nilai?kelas_kuliah_id=10&search=20260001`

BAAK:
- `/baak/krs/approvals?status=diajukan&tahun_akademik_id=1&search=2026`
- `/baak/laporan/summary?search=sistem`
- `/baak/laporan/detail?type=nilai&tahun_akademik_id=1&program_studi_id=2`

Superadmin:
- `/superadmin/users?search=andi&role=mahasiswa&status=aktif`
- `/superadmin/backups?backup_type=logical&status=ready`

## 6. Contoh Response Penting

### Mahasiswa - KHS

`GET /api/v1/mahasiswa/khs?tahun_akademik_id=1`

```json
{
  "success": true,
  "message": "OK",
  "data": {
    "items": [
      {
        "id": 14,
        "mata_kuliah": "Pemrograman API",
        "kode_mk": "MK001",
        "kelas": "API-A",
        "sks": 3,
        "nilai_akhir": 84.6,
        "nilai_huruf": "A-",
        "tahun_akademik": "2026/2027"
      }
    ],
    "meta": {
      "pagination": {
        "current_page": 1,
        "per_page": 15,
        "total": 1,
        "last_page": 1,
        "from": 1,
        "to": 1
      },
      "filters": {
        "tahun_akademik_id": "1"
      }
    },
    "summary": {
      "total_sks": 3,
      "ips": 3.7
    }
  }
}
```

### Mahasiswa - Submit Presensi

`POST /api/v1/mahasiswa/presensi`

Request:

```json
{
  "kelas_kuliah_id": 10,
  "presensi_pertemuan_id": 3
}
```

Response:

```json
{
  "success": true,
  "message": "Presensi berhasil disimpan.",
  "data": {
    "item": {
      "id": 55,
      "status": "hadir",
      "waktu_presensi": "2026-05-02T04:30:00+08:00"
    }
  }
}
```

### Dosen - Daftar Pengumpulan Tugas

`GET /api/v1/dosen/tugas/21/pengumpulan?search=20260001`

```json
{
  "success": true,
  "message": "OK",
  "data": {
    "task": {
      "id": 21,
      "judul": "Tugas API Dosen",
      "kelas": "API-A",
      "mata_kuliah": "Pemrograman API",
      "deadline": "2026-05-03T00:00:00+08:00"
    },
    "items": [
      {
        "id": 9,
        "mahasiswa": "Mahasiswa API",
        "nim": "20260001",
        "submitted_at": "2026-05-02T04:00:00+08:00",
        "catatan": "Sudah dikumpulkan",
        "link_url": null,
        "file_path": null,
        "nilai": 88,
        "feedback": "Bagus"
      }
    ]
  }
}
```

### Dosen - Nilai Pengumpulan Tugas

`POST /api/v1/dosen/tugas/{tugas}/pengumpulan/{pengumpulan}/nilai`

Request:

```json
{
  "nilai": 88,
  "feedback": "Bagus"
}
```

### BAAK - Approval Batch KRS

`POST /api/v1/baak/krs/approvals/batch`

Request:

```json
{
  "krs_ids": [12, 13, 14],
  "status": "disetujui",
  "approval_note": "Batch approve dari mobile backoffice"
}
```

Response:

```json
{
  "success": true,
  "message": "Approval batch KRS selesai diproses.",
  "data": {
    "processed": [
      {
        "id": 12,
        "status": "disetujui"
      },
      {
        "id": 13,
        "status": "disetujui"
      }
    ],
    "skipped": [
      {
        "id": 14,
        "status": "ditolak",
        "reason": "Hanya KRS berstatus diajukan yang dapat diproses."
      }
    ]
  }
}
```

### Superadmin - Users

`GET /api/v1/superadmin/users?role=mahasiswa&status=aktif`

```json
{
  "success": true,
  "message": "OK",
  "data": {
    "items": [
      {
        "id": 6,
        "name": "Mahasiswa API",
        "email": "mahasiswa-api@example.com",
        "role": "mahasiswa",
        "status": "aktif",
        "is_active": true,
        "profile_label": "Mahasiswa API - 20260001",
        "last_login_at": null
      }
    ],
    "meta": {
      "pagination": {
        "current_page": 1,
        "per_page": 15,
        "total": 1,
        "last_page": 1,
        "from": 1,
        "to": 1
      },
      "filters": {
        "role": "mahasiswa",
        "status": "aktif"
      }
    }
  }
}
```

## 7. Prinsip Implementasi

- semua endpoint baru masuk ke `v1`
- semua endpoint write wajib pakai auth token
- role harus dibatasi di route middleware
- field sensitif tidak boleh diekspos
- gunakan resource formatter, jangan array acak per controller
- gunakan pagination untuk data list
- endpoint write penting sebaiknya memicu audit log/notifikasi bila relevan

## 8. Langkah Lanjut

Urutan penguatan berikutnya yang paling aman:

1. tambah `API Resource` untuk endpoint public/reference/operator informasi
2. tambah dokumentasi error response standar `401/403/422`
3. tambahkan `OpenAPI/Swagger` atau Postman collection dari struktur ini
4. tambahkan versioning `v2` jika nanti ada kebutuhan breaking change
