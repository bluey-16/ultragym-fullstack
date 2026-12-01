<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class BranchScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        // Skip scoping for super admins
        if (Auth::check() && Auth::user()->is_super_admin) {
            return;
        }

        // Get the active branch from the request or session
        $branchId = session('active_branch_id') ?? request()->header('X-Branch-Id');

        if ($branchId) {
            $builder->where($model->getTable() . '.branch_id', $branchId);
        }
    }
}
