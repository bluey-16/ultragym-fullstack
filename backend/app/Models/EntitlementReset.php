<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasBranchContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EntitlementReset extends Model
{
    use HasUuids, HasBranchContext;

    protected $fillable = [
        'branch_id',
        'membership_id',
        'last_reset_at',
        'next_reset_at',
    ];

    protected $casts = [
        'last_reset_at' => 'datetime',
        'next_reset_at' => 'datetime',
    ];

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }
}
