<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenMaterialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi,
            'kelas' => $this->kelasKuliah?->nama_kelas,
            'mata_kuliah' => $this->kelasKuliah?->mataKuliah?->nama_mk,
            'file_materi' => $this->file_materi,
            'video_materi' => $this->video_materi,
            'link_video' => $this->link_video,
            'link_referensi' => $this->link_referensi,
        ];
    }
}
