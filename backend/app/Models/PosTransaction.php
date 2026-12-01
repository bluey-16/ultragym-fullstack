<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasBranchContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PosTransaction extends Model
{
    use HasUuids, HasBranchContext;

    protected $fillable = [
        'branch_id',
        'user_id',
        'staff_id',
        'total_amount',
        'tax_amount',
        'status',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(PosItem::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
