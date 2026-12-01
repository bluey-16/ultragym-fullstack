<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\User;
use App\Models\Device;
use App\Models\Locker;
use App\Models\AccessCredential;
use App\Models\Membership;
use App\Services\AccessValidationService;
use App\Services\HardwareService;
use App\Services\EntitlementService;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class Phase4Seeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        if (!$branch) {
            $branch = Branch::create(['name' => 'Main Branch']);
        }

        $entitlementService = new EntitlementService();
        $accessService = new AccessValidationService($entitlementService);
        $hardwareService = new HardwareService();

        // 1. Create Turnstile Device
        $device = Device::create([
            'branch_id' => $branch->id,
            'name' => 'Main Entry Turnstile',
            'type' => 'turnstile',
            'status' => 'online',
        ]);

        // 2. Create Lockers
        Locker::create([
            'branch_id' => $branch->id,
            'locker_number' => '101',
            'type' => 'dynamic',
            'status' => 'available',
        ]);

        Locker::create([
            'branch_id' => $branch->id,
            'locker_number' => '102',
            'type' => 'dynamic',
            'status' => 'available',
        ]);

        // 3. Create User & Credential
        $user = User::create([
            'name' => 'Hardware Tester',
            'email' => 'hardware@example.com',
            'password' => Hash::make('password'),
        ]);

        AccessCredential::create([
            'user_id' => $user->id,
            'type' => 'nfc',
            'token' => 'NFC_TAG_001',
            'is_active' => true,
        ]);

        // 4. Create Membership Plan and Active Membership
        $plan = \App\Models\MembershipPlan::first();
        if (!$plan) {
            $plan = \App\Models\MembershipPlan::create([
                'branch_id' => $branch->id,
                'name' => 'Test Plan',
                'price' => 99.99,
                'billing_period' => 'month',
                'is_active' => true,
            ]);
        }

        Membership::create([
            'user_id' => $user->id,
            'branch_id' => $branch->id,
            'membership_plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => Carbon::now()->subMonth(),
            'ends_at' => Carbon::now()->addMonth(),
        ]);

        // 5. Test Access Validation
        $result = $accessService->validateAccess('NFC_TAG_001', 'nfc', $branch->id);

        // 6. Test Locker Assignment
        $locker = $hardwareService->assignLocker($user, $branch->id);

        // 7. Test Heartbeat
        $hardwareService->recordHeartbeat($device, [
            'battery_level' => 85,
            'status' => 'online',
            'metrics' => ['wifi_strength' => -45]
        ]);
    }
}
