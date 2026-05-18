<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TugasKuliah extends Model
{
    protected $fillable = [
        'kelas_kuliah_id',
        'dosen_id',
        'judul',
        'deskripsi',
        'file_tugas',
        'deadline',
        'is_published',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function kelasKuliah()
    {
        return $this->belongsTo(KelasKuliah::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function tugasKuliahs()
    {
        return $this->hasMany(TugasKuliah::class);
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class);
    }
}
