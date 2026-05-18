<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProgramStudi extends Model
{
    use SoftDeletes;

    protected $table = 'program_studis';

    protected $fillable = [
        'kode_prodi',
        'nama_prodi',
        'fakultas',
        'kaprodi_dosen_id',
        'jenjang',
        'is_active',
    ];

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class);
    }

    public function dosens()
    {
        return $this->hasMany(Dosen::class);
    }

    public function kaprodi()
    {
        return $this->belongsTo(Dosen::class, 'kaprodi_dosen_id');
    }

    public function mataKuliahs()
    {
        return $this->hasMany(MataKuliah::class);
    }

    public function kelasKuliahs()
    {
        return $this->hasMany(KelasKuliah::class);
    }
}
