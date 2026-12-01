<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\Resource;
use App\Models\Booking;
use App\Models\User;
use App\Services\SchedulingService;
use App\Services\WaitlistService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class Phase3Seeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first();
        $scheduling = new SchedulingService();
        $waitlist = new WaitlistService();

        // 1. Create a Yoga Room
        $room = Resource::create([
            'branch_id' => $branch->id,
            'name' => 'Yoga Studio 1',
            'type' => 'room',
            'capacity' => 2, // Low capacity for testing waitlist
        ]);

        // 2. Create a Yoga Class
        $now = Carbon::now();
        $booking = $scheduling->createBooking([
            'branch_id' => $branch->id,
            'type' => 'class',
            'title' => 'Morning Yoga',
            'starts_at' => $now->copy()->addDay()->setHour(9)->setMinute(0),
            'ends_at' => $now->copy()->addDay()->setHour(10)->setMinute(0),
            'status' => 'confirmed',
        ], [$room->id]);

        // 3. Create test users
        $user1 = User::create([
            'name' => 'Member One',
            'email' => 'm1@example.com',
            'password' => Hash::make('password'),
        ]);

        $user2 = User::create([
            'name' => 'Member Two',
            'email' => 'm2@example.com',
            'password' => Hash::make('password'),
        ]);

        $user3 = User::create([
            'name' => 'Member Three',
            'email' => 'm3@example.com',
            'password' => Hash::make('password'),
        ]);

        // 4. Fill capacity
        $scheduling->addParticipant($booking, $user1);
        $scheduling->addParticipant($booking, $user2);

        // 5. Add to waitlist
        $waitlist->addToWaitlist($booking, $user3);

        // 6. Test promotion
        // Simulation: User 1 cancels
        $p1 = $booking->participants()->where('user_id', $user1->id)->first();
        $p1->update(['status' => 'cancelled']);

        $waitlist->promoteNext($booking);
    }
}
