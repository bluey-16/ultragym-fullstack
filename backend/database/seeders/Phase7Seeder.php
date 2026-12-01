<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\User;
use App\Models\Membership;
use App\Models\Booking;
use App\Models\Waitlist;
use App\Models\Invoice;
use App\Models\FreezeResume;
use App\Services\AutomationService;
use Carbon\Carbon;

class Phase7Seeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();

        $user = User::firstOrCreate(
            ['email' => 'auto_test@example.com'],
            ['name' => 'Auto Test User', 'password' => bcrypt('password')]
        );

        $elitePlan = \App\Models\MembershipPlan::firstOrCreate(
            ['name' => 'Elite Plan'],
            ['price' => 100.00, 'duration_type' => 'monthly', 'duration_count' => 1]
        );

        $basePlan = \App\Models\MembershipPlan::firstOrCreate(
            ['name' => 'Base Plan'],
            ['price' => 50.00, 'duration_type' => 'monthly', 'duration_count' => 1]
        );

        // 1. Setup Expiring Membership
        Membership::create([
            'branch_id' => $branch->id,
            'user_id' => $user->id,
            'membership_plan_id' => $elitePlan->id,
            'status' => 'active',
            'starts_at' => Carbon::now()->subMonth(),
            'ends_at' => Carbon::now()->subMinutes(10), // Expired
        ]);

        // 2. Setup Frozen Membership to Resume
        $frozenMembership = Membership::create([
            'branch_id' => $branch->id,
            'user_id' => $user->id,
            'membership_plan_id' => $basePlan->id,
            'status' => 'frozen',
            'starts_at' => Carbon::now()->subMonths(2),
            'ends_at' => Carbon::now()->addMonths(4),
        ]);

        FreezeResume::create([
            'membership_id' => $frozenMembership->id,
            'action' => 'resume',
            'triggered_at' => Carbon::now()->subHour(),
            'status' => 'pending',
        ]);

        // 3. Setup Overdue Invoice for Reminder
        Invoice::firstOrCreate(
            ['invoice_number' => 'INV-AUTO-001'],
            [
                'id' => \Illuminate\Support\Str::uuid(),
                'branch_id' => $branch->id,
                'user_id' => $user->id,
                'subtotal' => 50.00,
                'grand_total' => 57.50,
                'status' => 'pending',
                'due_at' => Carbon::now()->addDays(2),
            ]
        );

        // 4. Run Automations
        $automationService = app(AutomationService::class);

        echo "Processing Expirations...\n";
        $exp = $automationService->processExpirations();
        echo "Expired: $exp\n";

        echo "Processing Freeze Resumes...\n";
        $res = $automationService->processFreezeResumes();
        echo "Resumed: $res\n";

        echo "Processing Payment Reminders...\n";
        $rem = $automationService->processPaymentReminders();
        echo "Reminders: $rem\n";
    }
}
