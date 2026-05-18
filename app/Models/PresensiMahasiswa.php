<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PresensiMahasiswa extends Model
{
    protected $fillable = [
        'presensi_pertemuan_id',
        'mahasiswa_id',
        'status',
        'keterangan',
        'waktu_presensi',
    ];

    protected $casts = [
        'waktu_presensi' => 'datetime',
    ];

    public function pertemuan()
    {
        return $this->belongsTo(PresensiPertemuan::class, 'presensi_pertemuan_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}