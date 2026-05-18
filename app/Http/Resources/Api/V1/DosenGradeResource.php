<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenGradeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mahasiswa' => $this->krs?->mahasiswa?->nama,
            'nim' => $this->krs?->mahasiswa?->nim,
            'kelas' => $this->kelasKuliah?->nama_kelas,
            'mata_kuliah' => $this->kelasKuliah?->mataKuliah?->nama_mk,
            'nilai' => [
                'tugas' => $this->nilai?->nilai_tugas,
                'uts' => $this->nilai?->nilai_uts,
                'uas' => $this->nilai?->nilai_uas,
                'akhir' => $this->nilai?->nilai_akhir,
                'huruf' => $this->nilai?->nilai_huruf,
            ],
        ];
    }
}
