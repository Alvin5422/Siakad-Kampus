<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffProfile extends Model
{
    protected $fillable = [
        'user_id',
        'staff_code',
        'display_name',
        'photo_path',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'jabatan',
        'unit_kerja',
        'status_kepegawaian',
        'contact_email',
        'contact_phone',
        'is_primary_contact',
        'is_public_contact',
        'profile_data',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'is_primary_contact' => 'boolean',
            'is_public_contact' => 'boolean',
            'profile_data' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
