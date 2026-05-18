<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MataKuliah extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'program_studi_id',
        'kode_mk',
        'nama_mk',
        'sks',
    ];

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function kelasKuliahs()
    {
        return $this->hasMany(KelasKuliah::class);
    }
}
