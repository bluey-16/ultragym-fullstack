<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasBranchContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    use HasUuids, SoftDeletes, HasBranchContext;

    protected $fillable = [
        'branch_id',
        'name',
        'type',
        'ip_address',
        'mac_address',
        'firmware_version',
        'status',
        'last_heartbeat',
    ];

    protected $casts = [
        'last_heartbeat' => 'datetime',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function heartbeats(): HasMany
    {
        return $this->hasMany(DeviceHeartbeat::class);
    }
}
