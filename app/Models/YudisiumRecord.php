<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YudisiumRecord extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'tahun_akademik_id',
        'wisuda_period_id',
        'status',
        'eligibility_snapshot',
        'yudisium_at',
        'wisuda_at',
        'approved_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'eligibility_snapshot' => 'array',
            'yudisium_at' => 'datetime',
            'wisuda_at' => 'datetime',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function wisudaPeriod()
    {
        return $this->belongsTo(WisudaPeriod::class, 'wisuda_period_id');
    }
}
