<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Device;
use App\Models\Branch;
use App\Services\Testing\HardwareSimulationService;
use App\Services\BookingService;
use App\Services\MembershipService;

class Phase10TestSeeder extends Seeder
{
    public function run(): void
    {
        $simulation = app(HardwareSimulationService::class);
        $bookingService = app(BookingService::class);

        $branch = Branch::first();
        $turnstile = Device::where('type', 'turnstile')->first();

        // 1. Create a "Test Walker" Member
        $member = User::create([
            'name' => 'QA Walker',
            'email' => 'qa_walker_' . time() . '@test.com',
            'password' => bcrypt('password'),
            'role' => 'member',
            'branch_id' => $branch->id
        ]);

        // 2. Buy Membership
        // Mocking the payment flow roughly
        // In real test, would use PricingService
        $member->memberships()->create([
            'branch_id' => $branch->id,
            'status' => 'active',
            'start_date' => now(),
            'end_date' => now()->addMonth(),
            'membership_plan_id' => 'gold_plan_id' // simplified
        ]);

        // 3. Simulate Entry (Hardware Test)
        try {
            if ($turnstile) {
                $simulation->simulateScan($turnstile->id, 'MOCK_CARD_' . $member->id);
                $this->command->info("Simulated Turnstile Entry: SUCCESS");
            }
        } catch (\Exception $e) {
            $this->command->warn("Simulated Turnstile Entry: FAILED - " . $e->getMessage());
        }

        // 4. Book Class (Functional Test)
        // ... (Would require valid Resource/Class schedule)

        $this->command->info("Phase 10 Automated Test Flow Complete.");
    }
}
