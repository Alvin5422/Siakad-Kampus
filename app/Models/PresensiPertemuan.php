<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresensiPertemuan extends Model
{
    protected $fillable = [
        'kelas_kuliah_id',
        'pertemuan',
        'tanggal',
        'topik',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function kelasKuliah()
    {
        return $this->belongsTo(KelasKuliah::class);
    }

    public function presensiMahasiswas()
    {
        return $this->hasMany(PresensiMahasiswa::class);
    }
}