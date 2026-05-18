<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaAcademicRecordResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mata_kuliah' => $this->kelasKuliah?->mataKuliah?->nama_mk,
            'kode_mk' => $this->kelasKuliah?->mataKuliah?->kode_mk,
            'kelas' => $this->kelasKuliah?->nama_kelas,
            'sks' => $this->sks,
            'nilai_akhir' => $this->nilai?->nilai_akhir,
            'nilai_huruf' => $this->nilai?->nilai_huruf,
            'tahun_akademik' => $this->krs?->tahunAkademik?->nama,
        ];
    }
}
