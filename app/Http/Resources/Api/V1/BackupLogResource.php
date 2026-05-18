<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BackupLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'label' => $this->label,
            'backup_type' => $this->backup_type,
            'status' => $this->status,
            'file_path' => $this->file_path,
            'file_size' => $this->file_size,
            'generated_at' => $this->generated_at?->toIso8601String(),
            'created_by' => $this->creator?->name,
        ];
    }
}
