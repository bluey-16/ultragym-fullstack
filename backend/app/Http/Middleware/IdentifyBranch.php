<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyBranch
{
    public function handle(Request $request, Closure $next): Response
    {
        $branchId = $request->header('X-Branch-Id') ?? session('active_branch_id');

        if ($branchId) {
            // Set the Spatie teams context
            setPermissionsTeamId($branchId);

            // Store in application instance for global scope
            app()->instance('active_branch_id', $branchId);
        }

        return $next($request);
    }
}
