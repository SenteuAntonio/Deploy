<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeploymentTarget extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_FAILED = 'failed';
    public const STATUS_DISABLED = 'disabled';

    protected $fillable = [
        'name',
        'host',
        'port',
        'username',
        'private_key',
        'passphrase',
        'created_by',
    ];

    protected $hidden = [
        'private_key',
        'passphrase',
        'discovered_host_fingerprint',
        'host_fingerprint',
    ];

    protected function casts(): array
    {
        return [
            'private_key' => 'encrypted',
            'passphrase' => 'encrypted',
            'port' => 'integer',
            'last_checked_at' => 'datetime',
            'host_fingerprint_confirmed_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
