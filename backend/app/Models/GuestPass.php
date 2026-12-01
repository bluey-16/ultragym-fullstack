<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasBranchContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestPass extends Model
{
    use HasUuids, HasBranchContext;

    protected $fillable = [
        'branch_id',
        'host_user_id',
        'guest_name',
        'guest_email',
        'code',
        'expires_at',
        'consumed_at',
        'status',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'consumed_at' => 'datetime',
    ];

    public function host(): BelongsTo
    {
        return $this->belongsTo(User::class, 'host_user_id');
    }
}
