<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $fillable = [
        'user_id',
        'program_studi_id',
        'kode_dosen',
        'nidn',
        'nama',
        'foto_path',
        'gelar_depan',
        'gelar_belakang',
        'nama_tanpa_gelar',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'status_kepegawaian',
        'jabatan_akademik',
        'pangkat_golongan',
        'status_aktif',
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

    public function kaprodiPadaProgramStudi()
    {
        return $this->hasMany(ProgramStudi::class, 'kaprodi_dosen_id');
    }

    public function getNamaLengkapDenganGelarAttribute(): string
    {
        return trim(collect([$this->gelar_depan, $this->nama, $this->gelar_belakang])
            ->filter()
            ->implode(' '));
    }
}
