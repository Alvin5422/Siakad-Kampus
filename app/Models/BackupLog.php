<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupLog extends Model
{
    public const TYPE_LOGICAL = 'logical';
    public const TYPE_FULL = 'full';

    public const STATUS_READY = 'ready';
    public const STATUS_FAILED = 'failed';
    public const STATUS_RESTORED = 'restored';

    protected $fillable = [
        'created_by',
        'label',
        'backup_type',
        'status',
        'error_message',
        'file_path',
        'file_size',
        'tables',
        'generated_at',
        'restored_by',
        'restored_at',
    ];

    protected function casts(): array
    {
        return [
            'tables' => 'array',
            'generated_at' => 'datetime',
            'restored_at' => 'datetime',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function restorer()
    {
        return $this->belongsTo(User::class, 'restored_by');
    }
}
