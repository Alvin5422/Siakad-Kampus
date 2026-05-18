<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BaakKrsApprovalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mahasiswa' => $this->mahasiswa?->nama,
            'nim' => $this->mahasiswa?->nim,
            'program_studi' => $this->mahasiswa?->programStudi?->nama_prodi,
            'tahun_akademik' => $this->tahunAkademik?->nama,
            'semester' => $this->tahunAkademik?->semester,
            'status' => $this->status,
            'approval_note' => $this->approval_note,
            'total_sks' => $this->details->sum('sks'),
            'reviewed_at' => $this->reviewed_at?->toIso8601String(),
            'reviewer' => $this->reviewer?->name,
        ];
    }
}
