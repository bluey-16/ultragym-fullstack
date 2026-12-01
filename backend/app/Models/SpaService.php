<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasBranchContext;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpaService extends Model
{
    use HasUuids, SoftDeletes, HasBranchContext;

    protected $fillable = [
        'branch_id',
        'name',
        'type',
        'duration_minutes',
        'member_price',
        'non_member_price',
        'guest_price',
        'is_active',
        'required_resource_types',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'required_resource_types' => 'array',
        'member_price' => 'decimal:2',
        'non_member_price' => 'decimal:2',
        'guest_price' => 'decimal:2',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'spa_service_id');
    }
}
