<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasBranchContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccessEvent extends Model
{
    use HasUuids, HasBranchContext;

    protected $fillable = [
        'branch_id',
        'user_id',
        'resource_type',
        'resource_id',
        'is_granted',
        'deny_reason',
        'context',
    ];

    protected $casts = [
        'is_granted' => 'boolean',
        'context' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
