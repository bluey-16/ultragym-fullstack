<?php

namespace App\Services;

use App\Models\TrainerAssignment;
use App\Models\TrainerProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Exception;

class TrainerService
{
    /**
     * Assign a trainer to a member.
     */
    public function assignTrainer(User $member, User $trainer, string $branchId, string $type = 'primary'): TrainerAssignment
    {
        if (!$trainer->hasRole('trainer')) {
            throw new Exception("User is not a trainer.");
        }

        // Check if already assigned
        $existing = TrainerAssignment::where('member_id', $member->id)
            ->where('trainer_id', $trainer->id)
            ->where('status', 'active')
            ->first();

        if ($existing) {
            return $existing;
        }

        return TrainerAssignment::create([
            'branch_id' => $branchId,
            'member_id' => $member->id,
            'trainer_id' => $trainer->id,
            'type' => $type,
            'status' => 'active',
        ]);
    }

    /**
     * Remove a trainer assignment.
     */
    public function removeTrainer(User $member, User $trainer): void
    {
        $assignment = TrainerAssignment::where('member_id', $member->id)
            ->where('trainer_id', $trainer->id)
            ->where('status', 'active')
            ->first();

        if ($assignment) {
            $assignment->update([
                'status' => 'ended',
                'ended_at' => now(),
            ]);
        }
    }

    /**
     * Get all active students for a trainer.
     */
    public function getActiveStudents(User $trainer)
    {
        return $trainer->activeTrainerAssignments()->with('member')->get()->pluck('member');
    }

    /**
     * Create or update a trainer profile.
     */
    public function updateProfile(User $trainer, array $data): TrainerProfile
    {
        if (!$trainer->hasRole('trainer')) {
            throw new Exception("User is not a trainer.");
        }

        return TrainerProfile::updateOrCreate(
            ['user_id' => $trainer->id],
            $data
        );
    }
}
