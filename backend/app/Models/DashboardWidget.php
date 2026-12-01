<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DashboardWidget extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'key',
        'name',
        'component_type',
        'default_permissions',
    ];

    protected $casts = [
        'default_permissions' => 'array',
    ];
}
