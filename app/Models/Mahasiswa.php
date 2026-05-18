<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'user_id',
        'program_studi_id',
        'nim',
        'nama',
        'foto_path',
        'nama_panggilan',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'angkatan',
        'status',
        'jenis_mahasiswa',
        'email_kampus',
        'dosen_wali_id',
        'profile_data',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'profile_data' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class);
    }

    public function dosenWali()
    {
        return $this->belongsTo(Dosen::class, 'dosen_wali_id');
    }

    public function yudisiumRecord()
    {
        return $this->hasOne(YudisiumRecord::class);
    }

    public function wisudaPeriod()
    {
        return $this->hasOneThrough(
            WisudaPeriod::class,
            YudisiumRecord::class,
            'mahasiswa_id',
            'id',
            'id',
            'wisuda_period_id'
        );
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class);
    }

    public function presensiMahasiswas()
    {
        return $this->hasMany(PresensiMahasiswa::class);
    }
}
