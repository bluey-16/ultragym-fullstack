<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;
use App\Models\Waitlist;
use App\Models\BookingParticipant;
use Illuminate\Support\Facades\DB;

class WaitlistService
{
    /**
     * Add a user to the waitlist for a booking.
     */
    public function addToWaitlist(Booking $booking, User $user, int $priority = 0): Waitlist
    {
        $lastPosition = $booking->waitlist()
            ->where('priority', $priority)
            ->max('position') ?? 0;

        return Waitlist::create([
            'booking_id' => $booking->id,
            'user_id' => $user->id,
            'position' => $lastPosition + 1,
            'priority' => $priority,
            'status' => 'waiting',
        ]);
    }

    /**
     * Promote the next person from the waitlist if a slot opens.
     */
    public function promoteNext(Booking $booking): ?Waitlist
    {
        return DB::transaction(function () use ($booking) {
            $nextOnWaitlist = $booking->waitlist()
                ->where('status', 'waiting')
                ->orderBy('priority', 'desc') // High priority first
                ->orderBy('position', 'asc')   // Then first-come first-served
                ->first();

            if (!$nextOnWaitlist) {
                return null;
            }

            // Promote to participant
            BookingParticipant::create([
                'booking_id' => $booking->id,
                'user_id' => $nextOnWaitlist->user_id,
                'status' => 'confirmed',
            ]);

            $nextOnWaitlist->update(['status' => 'promoted']);

            return $nextOnWaitlist;
        });
    }
}
