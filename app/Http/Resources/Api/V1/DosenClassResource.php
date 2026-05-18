<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenClassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_kelas' => $this->nama_kelas,
            'mata_kuliah' => $this->mataKuliah?->nama_mk,
            'program_studi' => $this->programStudi?->nama_prodi,
            'tahun_akademik' => $this->tahunAkademik?->nama,
            'hari' => $this->hari,
            'jam_mulai' => $this->jam_mulai,
            'jam_selesai' => $this->jam_selesai,
        ];
    }
}
