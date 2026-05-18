<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaTaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $pengumpulan = $this->pengumpulanTugas->first();

        return [
            'id' => $this->id,
            'judul' => $this->judul,
            'deskripsi' => $this->deskripsi,
            'deadline' => $this->deadline?->toIso8601String(),
            'kelas' => $this->kelasKuliah?->nama_kelas,
            'mata_kuliah' => $this->kelasKuliah?->mataKuliah?->nama_mk,
            'file_tugas' => $this->file_tugas,
            'status_pengumpulan' => $pengumpulan ? 'sudah_dikumpulkan' : 'belum_dikumpulkan',
            'pengumpulan' => $pengumpulan ? [
                'submitted_at' => $pengumpulan->submitted_at?->toIso8601String(),
                'nilai' => $pengumpulan->nilai,
                'feedback' => $pengumpulan->feedback,
                'link_url' => $pengumpulan->link_url,
                'file_path' => $pengumpulan->file_path,
            ] : null,
        ];
    }
}
