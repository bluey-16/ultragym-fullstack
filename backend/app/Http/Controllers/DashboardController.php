<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function getLayout(Request $request)
    {
        $user = Auth::user();
        // Fallback for dev if no auth
        if (!$user)
            $user = \App\Models\User::first();

        $layout = $this->dashboardService->getLayout($user);
        return response()->json($layout);
    }

    public function getMetrics(Request $request)
    {
        $user = Auth::user();
        if (!$user)
            $user = \App\Models\User::first();

        $keys = $request->input('keys', []);
        $data = $this->dashboardService->getMetrics($user, $keys);

        return response()->json($data);
    }
}
