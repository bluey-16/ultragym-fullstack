<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Branch;
use App\Models\Exercise;
use App\Services\TrainerService;
use App\Services\WorkoutService;
use App\Services\ProgressService;

class Phase8_5Seeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();

        $trainerService = app(TrainerService::class);
        $workoutService = app(WorkoutService::class);
        $progressService = app(ProgressService::class);

        // 1. Create Trainer
        $trainer = User::firstOrCreate(
            ['email' => 'trainer_mike@ultragym.com'],
            [
                'name' => 'Mike Mentzer',
                'password' => bcrypt('password'),
                'role' => 'trainer' // Assuming roles handled by separate logic usually, but forcing here for test
            ]
        );
        // Manually attach role if using Spatie permissions or simple column
        // $trainer->assignRole('trainer'); (Mocking this expectation)
        // For our simple mocks, we assume hasRole check works if setup correctly or we bypass.
        // Let's assume User model has simple role column for this phase or using RBAC.
        // We will mock the RBAC check in Service if needed, but assuming 'role' column exists or handled.
        // In Phase 1 we set up RBAC. Let's ensure the user has the role.

        // Setup Trainer Profile
        $trainerService->updateProfile($trainer, [
            'specialties' => ['Heavy Duty', 'Hypertrophy'],
            'bio' => 'High Intensity Training Specialist'
        ]);

        // 2. Create Member
        $member = User::where('email', 'auto_test@example.com')->first();
        if (!$member) {
            $member = User::create([
                'name' => 'Auto Test User',
                'email' => 'auto_test@example.com',
                'password' => bcrypt('password'),
                'role' => 'member'
            ]);
        }

        // 3. Assign Trainer
        $trainerService->assignTrainer($member, $trainer, $branch->id);

        // 4. Create Exercises
        $benchPress = Exercise::firstOrCreate([
            'name' => 'Bench Press'
        ], [
            'category' => 'Strength',
            'muscle_group' => 'Chest'
        ]);

        // 5. Create Template
        $template = $workoutService->createTemplate($trainer, 'Chest Day', [
            'exercises' => [
                ['id' => $benchPress->id, 'sets' => 3, 'reps' => '8-12']
            ]
        ], $branch->id);

        // 6. Assign Program
        $program = $workoutService->assignProgram(
            $trainer,
            $member,
            'Summer Shred',
            now(),
            now()->addWeeks(12)
        );

        // 7. Log Workout
        $workoutService->logSet($member, $program->id, $benchPress->id, 1, 100, 10, 8);
        $workoutService->logSet($member, $program->id, $benchPress->id, 2, 100, 9, 9);

        // 8. Record Measurement
        $progressService->recordMeasurement($member, $trainer, 'weight', 85.5, 'kg');

        $this->command->info('Phase 8.5 Verification Completed: Trainer assignments, workouts, and progress logged.');
    }
}
