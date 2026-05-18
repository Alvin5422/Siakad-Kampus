<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenAttendanceSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kelas' => $this->kelasKuliah?->nama_kelas,
            'mata_kuliah' => $this->kelasKuliah?->mataKuliah?->nama_mk,
            'pertemuan' => $this->pertemuan,
            'tanggal' => $this->tanggal?->toDateString(),
            'topik' => $this->topik,
            'status' => $this->status,
            'jumlah_presensi' => $this->presensiMahasiswas->count(),
        ];
    }
}
