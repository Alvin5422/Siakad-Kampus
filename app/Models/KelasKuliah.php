<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KelasKuliah extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'tahun_akademik_id',
        'program_studi_id',
        'mata_kuliah_id',
        'dosen_id',
        'nama_kelas',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'ruangan',
        'kuota',
        'is_active',
        'mode_pertemuan',
        'platform_online',
        'link_online',
        'catatan_online',
    ];

    public function tahunAkademik()
    {
        return $this->belongsTo(TahunAkademik::class);
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function materiKuliahs()
    {
        return $this->hasMany(MateriKuliah::class);
    }

    public function tugasKuliahs()
    {
        return $this->hasMany(TugasKuliah::class);
    }

    public function presensiPertemuans()
    {
        return $this->hasMany(PresensiPertemuan::class);
    }

    public function details()
    {
        return $this->hasMany(KrsDetail::class);
    }
    
}
