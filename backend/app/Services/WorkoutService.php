<?php

namespace App\Services;

use App\Models\WorkoutProgram;
use App\Models\WorkoutTemplate;
use App\Models\WorkoutLog;
use App\Models\User;
use Carbon\Carbon;
use Exception;

class WorkoutService
{
    /**
     * Create a workout template.
     */
    public function createTemplate(User $trainer, string $name, array $structure, ?string $branchId = null): WorkoutTemplate
    {
        return WorkoutTemplate::create([
            'trainer_id' => $trainer->id,
            'branch_id' => $branchId,
            'name' => $name,
            'structure' => $structure,
        ]);
    }

    /**
     * Assign a program to a member.
     */
    public function assignProgram(User $trainer, User $member, string $name, Carbon $startDate, Carbon $endDate): WorkoutProgram
    {
        return WorkoutProgram::create([
            'trainer_id' => $trainer->id,
            'member_id' => $member->id,
            'name' => $name,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'active',
        ]);
    }

    /**
     * Log a workout exercise set.
     */
    public function logSet(User $member, string $programId, string $exerciseId, int $setNumber, float $weight, int $reps, ?int $rpe = null): WorkoutLog
    {
        // Verify program belongs to member
        $program = WorkoutProgram::findOrFail($programId);
        if ($program->member_id !== $member->id) {
            throw new Exception("Unauthorized access to program.");
        }

        return WorkoutLog::create([
            'program_id' => $programId,
            'member_id' => $member->id,
            'exercise_id' => $exerciseId,
            'set_number' => $setNumber,
            'weight_kg' => $weight,
            'reps' => $reps,
            'rpe' => $rpe,
            'completed_at' => now(),
        ]);
    }

    /**
     * Get weekly adherence stats.
     */
    public function getWeeklyAdherence(User $member): array
    {
        // Simple metric: Days with at least one log in the last 7 days
        $logs = WorkoutLog::where('member_id', $member->id)
            ->where('completed_at', '>=', now()->subDays(7))
            ->get()
            ->groupBy(function ($log) {
                return $log->completed_at->format('Y-m-d');
            });

        return [
            'days_active' => $logs->count(),
            'total_sets' => $logs->flatten()->count(),
        ];
    }
}
