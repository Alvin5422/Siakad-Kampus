<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaAttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $presensi = $this->presensiMahasiswas->first();

        return [
            'id' => $this->id,
            'kelas' => $this->kelasKuliah?->nama_kelas,
            'mata_kuliah' => $this->kelasKuliah?->mataKuliah?->nama_mk,
            'pertemuan' => $this->pertemuan,
            'tanggal' => $this->tanggal?->toDateString(),
            'topik' => $this->topik,
            'status_sesi' => $this->status,
            'presensi_mahasiswa' => $presensi ? [
                'status' => $presensi->status,
                'keterangan' => $presensi->keterangan,
                'waktu_presensi' => $presensi->waktu_presensi?->toIso8601String(),
            ] : null,
        ];
    }
}
