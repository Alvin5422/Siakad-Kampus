<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MahasiswaKrsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'tahun_akademik' => $this->tahunAkademik?->nama,
            'semester' => $this->tahunAkademik?->semester,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
