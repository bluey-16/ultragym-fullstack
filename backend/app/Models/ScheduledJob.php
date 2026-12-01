<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasBranchContext;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScheduledJob extends Model
{
    use HasUuids, HasBranchContext;

    protected $fillable = [
        'branch_id',
        'name',
        'payload',
        'next_run_at',
        'is_active',
    ];

    protected $casts = [
        'payload' => 'array',
        'next_run_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function history(): HasMany
    {
        return $this->hasMany(JobHistory::class);
    }
}
