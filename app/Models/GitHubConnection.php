<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GitHubConnection extends Model
{
    protected $fillable = [
        'installation_id',
        'account_login',
        'account_type',
        'account_node_id',
        'permissions',
        'repository_selection',
        'status',
        'connected_by',
        'installed_at',
        'last_verified_at',
    ];

    protected function casts(): array
    {
        return [
            'installation_id' => 'integer',
            'permissions' => 'array',
            'connected_by' => 'integer',
            'installed_at' => 'datetime',
            'last_verified_at' => 'datetime',
        ];
    }

    public function connectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'connected_by');
    }
}
