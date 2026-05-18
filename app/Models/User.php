<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\StaffProfile;
use App\Models\UserAudit;
use App\Models\SystemNotification;
use App\Models\ApiAccessToken;

#[Fillable([
    'name',
    'username',
    'email',
    'phone',
    'profile_photo_path',
    'recovery_email',
    'recovery_phone',
    'two_factor_enabled',
    'password',
    'is_active',
    'status',
    'last_login_at',
    'last_login_ip',
    'admin_notes',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{

    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class, 'user_id');
    }

    public function dosen()
    {
        return $this->hasOne(Dosen::class, 'user_id');
    }

    public function staffProfile()
    {
        return $this->hasOne(StaffProfile::class);
    }

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, LogsActivity, SoftDeletes;

    public const STATUS_ACTIVE = 'aktif';
    public const STATUS_INACTIVE = 'nonaktif';
    public const STATUS_PENDING = 'pending';
    public const STATUS_SUSPENDED = 'suspended';

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'status', 'is_active'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function audits()
    {
        return $this->hasMany(UserAudit::class, 'target_user_id');
    }

    public function systemNotifications()
    {
        return $this->hasMany(SystemNotification::class)->latest();
    }

    public function apiAccessTokens()
    {
        return $this->hasMany(ApiAccessToken::class);
    }

    public function getPrimaryRoleAttribute(): ?string
    {
        return $this->roles->pluck('name')->first();
    }

    public function getProfileLabelAttribute(): string
    {
        if ($this->mahasiswa) {
            return 'Mahasiswa';
        }

        if ($this->dosen) {
            return 'Dosen';
        }

        return 'Staff';
    }

    public function getProfilePhotoAttribute(): ?string
    {
        if ($this->mahasiswa?->foto_path) {
            return $this->mahasiswa->foto_path;
        }

        if ($this->dosen?->foto_path) {
            return $this->dosen->foto_path;
        }

        if ($this->staffProfile?->photo_path) {
            return $this->staffProfile->photo_path;
        }

        return $this->profile_photo_path;
    }

    public function getCanLoginAttribute(): bool
    {
        return $this->is_active && $this->status === self::STATUS_ACTIVE;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }
}
