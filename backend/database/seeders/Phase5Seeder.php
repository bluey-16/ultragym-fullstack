<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\User;
use App\Models\SpaService;
use App\Models\Resource;
use App\Models\Membership;
use App\Models\MembershipPlan;
use App\Models\PlanEntitlement;
use App\Models\GuestPass;
use App\Services\SpaBookingService;
use App\Services\WaitlistService;
use Carbon\Carbon;

class Phase5Seeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first() ?? Branch::create(['name' => 'Spa Branch']);

        // 1. Create Spa Service
        $service = SpaService::create([
            'branch_id' => $branch->id,
            'name' => 'Luxury Massage',
            'type' => 'massage',
            'duration_minutes' => 60,
            'member_price' => 50.00,
            'non_member_price' => 120.00,
            'guest_price' => 80.00,
            'is_active' => true,
            'required_resource_types' => ['room', 'therapist'],
        ]);

        // 2. Create Resources
        $room = Resource::create([
            'branch_id' => $branch->id,
            'name' => 'Spa Room 1',
            'type' => 'room',
            'capacity' => 1,
        ]);

        $therapist = Resource::create([
            'branch_id' => $branch->id,
            'name' => 'Therapist John',
            'type' => 'staff_therapist',
            'capacity' => 1,
        ]);

        // 3. Create Users
        $memberUser = User::create([
            'name' => 'Member Spa User',
            'email' => 'member_spa@example.com',
            'password' => bcrypt('password'),
        ]);

        $guestUser = User::create([
            'name' => 'Guest Spa User',
            'email' => 'guest_spa@example.com',
            'password' => bcrypt('password'),
        ]);

        $nonMemberUser = User::create([
            'name' => 'Non-Member Spa User',
            'email' => 'non_member_spa@example.com',
            'password' => bcrypt('password'),
        ]);

        // 4. Setup Host & Entitlements
        $plan = MembershipPlan::create([
            'branch_id' => $branch->id,
            'name' => 'Elite Spa Plan',
            'price' => 200,
            'currency' => 'USD',
            'duration_type' => 'month',
            'duration_count' => 1,
            'is_active' => true,
        ]);

        PlanEntitlement::create([
            'membership_plan_id' => $plan->id,
            'name' => 'spa_sessions',
            'value' => 4,
        ]);

        Membership::create([
            'user_id' => $memberUser->id,
            'branch_id' => $branch->id,
            'membership_plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => Carbon::now()->subMonth(),
            'ends_at' => Carbon::now()->addMonth(),
        ]);

        // 5. Create Guest Pass
        GuestPass::create([
            'branch_id' => $branch->id,
            'host_user_id' => $memberUser->id,
            'guest_name' => 'Guest Spa User',
            'guest_email' => 'guest_spa@example.com',
            'code' => 'GUEST_SPA_101',
            'status' => 'active',
            'expires_at' => Carbon::now()->addMonth(),
        ]);

        // 6. Test Booking Logic (via Service)
        $spaBookingService = app(SpaBookingService::class);
        $waitlistService = app(WaitlistService::class);

        // a. Create a booking that fills the resource
        $booking = $spaBookingService->bookService(
            $memberUser,
            $service,
            Carbon::now()->addDay()->setHour(10)->setMinute(0),
            [$room->id, $therapist->id],
            'member'
        );

        // b. Test Waitlist Priority
        // User 1: Non-member (Priority 0)
        $waitlistService->addToWaitlist($booking, $nonMemberUser, 0);
        // User 2: Guest (Priority 1)
        $waitlistService->addToWaitlist($booking, $guestUser, 1);
        // User 3: Member (Priority 2)
        $waitlistUser = User::create([
            'name' => 'Waitlist Member',
            'email' => 'member_wait@example.com',
            'password' => bcrypt('password'),
        ]);
        $waitlistService->addToWaitlist($booking, $waitlistUser, 2);

        // c. Test Promotion (Should promote 'Waitlist Member' first)
        $promoted = $waitlistService->promoteNext($booking);
        // Logic: Member (Priority 2) is promoted over Guest and Non-member.
    }
}
