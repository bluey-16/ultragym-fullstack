<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreezeResume extends Model
{
    use HasUuids;

    protected $fillable = [
        'membership_id',
        'action',
        'triggered_at',
        'status',
    ];

    protected $casts = [
        'triggered_at' => 'datetime',
    ];

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }
}
