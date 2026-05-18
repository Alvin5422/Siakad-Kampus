<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenTaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi,
            'kelas' => $this->kelasKuliah?->nama_kelas,
            'mata_kuliah' => $this->kelasKuliah?->mataKuliah?->nama_mk,
            'deadline' => $this->deadline?->toIso8601String(),
            'is_published' => (bool) $this->is_published,
            'total_pengumpulan' => $this->pengumpulanTugas->count(),
        ];
    }
}
