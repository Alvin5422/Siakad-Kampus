<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MateriKuliah extends Model
{
    protected $fillable = [
        'kelas_kuliah_id',
        'dosen_id',
        'judul',
        'deskripsi',
        'file_materi',
        'video_materi',
        'link_video',
        'link_referensi',
        'is_published',
    ];

    protected $casts = [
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

    public function materiKuliahs()
    {
        return $this->hasMany(MateriKuliah::class);
    }
}
