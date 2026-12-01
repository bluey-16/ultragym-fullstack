<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\MembershipPlan;
use App\Models\PlanEntitlement;
use App\Models\User;
use App\Models\Membership;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class Phase2Seeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();

        // 1. Create Premium Plan
        $premium = MembershipPlan::create([
            'branch_id' => $branch->id,
            'name' => 'Premium Gym + Spa',
            'description' => 'Unlimited gym access + 4 spa sessions per month',
            'price' => 150.00,
            'duration_type' => 'monthly',
            'duration_count' => 1,
            'is_auto_renewing' => true,
        ]);

        // 2. Add Entitlements
        PlanEntitlement::create([
            'membership_plan_id' => $premium->id,
            'service_type' => 'gym',
            'limit' => null, // unlimited
        ]);

        PlanEntitlement::create([
            'membership_plan_id' => $premium->id,
            'service_type' => 'spa_massage',
            'limit' => 4,
            'reset_period' => 'monthly',
        ]);

        // 3. Create a member
        $user = User::create([
            'name' => 'Regular Member',
            'email' => 'member@example.com',
            'password' => Hash::make('password'),
        ]);

        $membership = Membership::create([
            'user_id' => $user->id,
            'branch_id' => $branch->id,
            'membership_plan_id' => $premium->id,
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addMonth(),
        ]);
    }
}
