<?php

namespace App\Models;

use App\Traits\HasBranchContext;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkoutTemplate extends Model
{
    use HasFactory, HasUuids, HasBranchContext;

    protected $fillable = [
        'branch_id',
        'trainer_id',
        'name',
        'structure',
    ];

    protected $casts = [
        'structure' => 'array',
    ];

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }
}
