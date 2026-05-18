<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WisudaPeriod extends Model
{
    protected $fillable = [
        'tahun_akademik_id',
        'nama',
        'tanggal_wisuda',
        'lokasi',
        'status',
        'kuota',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_wisuda' => 'date',
        ];
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class);
    }

    public function yudisiumRecords()
    {
        return $this->hasMany(YudisiumRecord::class, 'wisuda_period_id');
    }
}
