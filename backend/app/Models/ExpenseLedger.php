<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\HasBranchContext;

class ExpenseLedger extends Model
{
    use HasUuids, HasBranchContext;

    protected $table = 'expense_ledger';

    protected $fillable = [
        'branch_id',
        'category',
        'description',
        'amount',
        'tax_amount',
        'entry_date',
    ];

    protected $casts = [
        'entry_date' => 'datetime',
        'amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
    ];
}
