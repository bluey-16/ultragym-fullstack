<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasBranchContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GatewayStatus extends Model
{
    use HasUuids, HasBranchContext;

    protected $fillable = [
        'branch_id',
        'last_sync_at',
        'status',
        'pending_sync_count',
    ];

    protected $casts = [
        'last_sync_at' => 'datetime',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
