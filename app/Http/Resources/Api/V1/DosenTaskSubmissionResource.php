<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DosenTaskSubmissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mahasiswa' => $this->mahasiswa?->nama,
            'nim' => $this->mahasiswa?->nim,
            'submitted_at' => $this->submitted_at?->toIso8601String(),
            'catatan' => $this->catatan,
            'link_url' => $this->link_url,
            'file_path' => $this->file_path,
            'nilai' => $this->nilai,
            'feedback' => $this->feedback,
        ];
    }
}
