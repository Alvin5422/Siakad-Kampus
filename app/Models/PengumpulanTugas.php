<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    protected $table = 'pengumpulan_tugas';

    protected $fillable = [
        'tugas_kuliah_id',
        'mahasiswa_id',
        'catatan',
        'file_path',
        'link_url',
        'submitted_at',
        'nilai',
        'feedback',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'nilai' => 'decimal:2',
    ];

    public function tugasKuliah()
    {
        return $this->belongsTo(TugasKuliah::class);
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}