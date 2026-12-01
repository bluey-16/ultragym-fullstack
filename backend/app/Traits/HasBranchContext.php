<?php

namespace App\Traits;

use App\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Model;

trait HasBranchContext
{
    public static function bootHasBranchContext(): void
    {
        static::addGlobalScope(new BranchScope);

        static::creating(function (Model $model) {
            if (!$model->branch_id) {
                $model->branch_id = session('active_branch_id') ?? request()->header('X-Branch-Id');
            }
        });
    }
}
