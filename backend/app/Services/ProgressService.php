<?php

namespace App\Services;

use App\Models\BodyMeasurement;
use App\Models\User;
use App\Models\WorkoutLog;
use Carbon\Carbon;
use Exception;

class ProgressService
{
    /**
     * Record a body measurement.
     */
    public function recordMeasurement(User $member, User $recorder, string $type, float $value, string $unit): BodyMeasurement
    {
        return BodyMeasurement::create([
            'member_id' => $member->id,
            'recorded_by_id' => $recorder->id,
            'type' => $type,
            'value' => $value,
            'unit' => $unit,
            'recorded_at' => now(),
        ]);
    }

    /**
     * Get measurement history for a specific type.
     */
    public function getMeasurementHistory(User $member, string $type)
    {
        return BodyMeasurement::where('member_id', $member->id)
            ->where('type', $type)
            ->orderBy('recorded_at', 'asc')
            ->get();
    }

    /**
     * Get member consistency score (last 30 days).
     */
    public function getConsistencyScore(User $member): float
    {
        $daysInPeriod = 30;
        $logs = WorkoutLog::where('member_id', $member->id)
            ->where('completed_at', '>=', now()->subDays($daysInPeriod))
            ->get()
            ->groupBy(function ($log) {
                return $log->completed_at->format('Y-m-d');
            });

        // Simple metric: Active days / Total days (normalized to expected freq of 3x/week = ~12 days)
        $activeDays = $logs->count();
        $expectedDays = 12; // 3 workouts per week

        $consistency = ($activeDays / $expectedDays) * 100;
        return min(round($consistency, 1), 100);
    }
}
