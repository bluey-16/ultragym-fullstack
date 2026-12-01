<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LockerAssignment extends Model
{
    use HasUuids;

    protected $fillable = [
        'locker_id',
        'user_id',
        'assigned_at',
        'released_at',
        'status',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function locker(): BelongsTo
    {
        return $this->belongsTo(Locker::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
