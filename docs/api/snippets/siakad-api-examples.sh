#!/usr/bin/env bash

# Ganti BASE_URL sesuai environment:
BASE_URL="http://127.0.0.1:8000"

echo "1. Login dan ambil token"
LOGIN_RESPONSE=$(curl -sS -X POST "$BASE_URL/api/v1/auth/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "mahasiswa-api@example.com",
    "password": "Password123!",
    "device_name": "CLI Tester"
  }')

echo "$LOGIN_RESPONSE"

# Jika jq tersedia:
TOKEN=$(echo "$LOGIN_RESPONSE" | jq -r '.data.token')
echo "TOKEN=$TOKEN"

echo "2. Ambil KHS Mahasiswa"
curl -sS "$BASE_URL/api/v1/mahasiswa/khs?per_page=10" \
  -H "Authorization: Bearer $TOKEN"

echo
echo "3. Submit Presensi Mahasiswa"
curl -sS -X POST "$BASE_URL/api/v1/mahasiswa/presensi" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "kelas_kuliah_id": 10,
    "presensi_pertemuan_id": 3
  }'

echo
echo "4. Approval Batch KRS oleh BAAK"
curl -sS -X POST "$BASE_URL/api/v1/baak/krs/approvals/batch" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "krs_ids": [12, 13],
    "status": "disetujui",
    "approval_note": "Batch approve dari curl"
  }'
