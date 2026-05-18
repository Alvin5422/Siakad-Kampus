<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaClassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_kelas' => $this->nama_kelas,
            'mata_kuliah' => $this->mataKuliah?->nama_mk,
            'kode_mk' => $this->mataKuliah?->kode_mk,
            'dosen' => $this->dosen?->nama_lengkap_dengan_gelar ?: $this->dosen?->nama,
            'program_studi' => $this->programStudi?->nama_prodi,
            'tahun_akademik' => $this->tahunAkademik?->nama,
            'mode_pertemuan' => $this->mode_pertemuan,
            'link_online' => $this->link_online,
            'jadwal' => [
                'hari' => $this->hari,
                'jam_mulai' => $this->jam_mulai,
                'jam_selesai' => $this->jam_selesai,
                'ruangan' => $this->ruangan,
            ],
        ];
    }
}
