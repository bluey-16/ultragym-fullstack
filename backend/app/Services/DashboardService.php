<?php

namespace App\Services;

use App\Models\DashboardWidget;
use App\Models\User;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\TrainerAssignment;
use App\Models\WorkoutProgram;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    /**
     * Get the list of allowed widgets for a user.
     */
    public function getLayout(User $user): array
    {
        // 1. Get all system widgets
        $allWidgets = DashboardWidget::all();

        // 2. Filter by permission/role
        $allowedWidgets = $allWidgets->filter(function ($widget) use ($user) {
            $allowedRoles = $widget->default_permissions ?? [];
            if (empty($allowedRoles))
                return true; // Public widget (rare)

            // Check if user has ANY of the allowed roles
            foreach ($allowedRoles as $role) {
                // Assuming simple role check for now like in phase 8.5
                if ($user->role === $role)
                    return true;
                // Or if using Entrust/Spatie: if ($user->hasRole($role)) return true;
            }
            return false;
        });

        // 3. User personalized order (if config exists, not implemented in UI yet but backend ready)
        // $config = $user->dashboardConfig;

        return $allowedWidgets->values()->toArray();
    }

    /**
     * Get data metrics for requested widgets.
     */
    public function getMetrics(User $user, array $widgetKeys): array
    {
        $data = [];

        foreach ($widgetKeys as $key) {
            $data[$key] = $this->fetchMetric($user, $key);
        }

        return $data;
    }

    private function fetchMetric(User $user, string $key)
    {
        // Branch Scoping
        $branchId = $user->branch_id; // Assuming user belongs to branch context

        switch ($key) {
            case 'KPI_REVENUE':
                if (!$user->hasRole('admin') && !$user->hasRole('super_admin'))
                    return null;
                // Cache for 10 mins
                return Cache::remember("revenue_{$branchId}", 600, function () use ($branchId) {
                    return Payment::where('status', 'completed')
                        ->where('created_at', '>=', now()->startOfDay())
                        ->sum('amount');
                });

            case 'STAFF_ATTENDANCE':
                if (!$user->hasRole('admin'))
                    return null;
                // Mock: Active staff checkins
                return User::where('role', 'staff')->count(); // Placeholder

            case 'MY_SCHEDULE_TODAY':
                return Booking::where('user_id', $user->id)
                    ->whereDate('start_time', today())
                    ->get();

            case 'ASSIGNED_CLIENTS_ALERT':
                if (!$user->hasRole('trainer'))
                    return null;
                // Clients with no workout in 7 days
                return app(TrainerService::class)->getActiveStudents($user)->count();

            case 'MEMBERSHIP_STATUS':
                if (!$user->hasRole('member'))
                    return null;
                return $user->activeMembership;

            default:
                return null;
        }
    }
}
