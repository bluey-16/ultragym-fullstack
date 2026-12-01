<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Resource;
use App\Models\ResourceAllocation;
use App\Models\BookingParticipant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SchedulingService
{
    /**
     * Check if resources are available for a given time range.
     */
    public function areResourcesAvailable(array $resourceIds, Carbon $start, Carbon $end): bool
    {
        // Check if any of the resources already have a confirmed booking during this time
        $occupied = ResourceAllocation::whereIn('resource_id', $resourceIds)
            ->whereHas('booking', function ($query) use ($start, $end) {
                $query->where('status', 'confirmed')
                    ->where(function ($q) use ($start, $end) {
                        $q->whereBetween('starts_at', [$start, $end])
                            ->orWhereBetween('ends_at', [$start, $end])
                            ->orWhere(function ($q2) use ($start, $end) {
                                $q2->where('starts_at', '<=', $start)
                                    ->where('ends_at', '>=', $end);
                            });
                    });
            })->exists();

        return !$occupied;
    }

    /**
     * Create a new booking with resource allocation.
     */
    public function createBooking(array $data, array $resourceIds): Booking
    {
        return DB::transaction(function () use ($data, $resourceIds) {
            $start = Carbon::parse($data['starts_at']);
            $end = Carbon::parse($data['ends_at']);

            if (!$this->areResourcesAvailable($resourceIds, $start, $end)) {
                throw new \Exception('One or more resources are already booked during this time.');
            }

            $booking = Booking::create(array_merge($data, [
                'branch_id' => $data['branch_id'] ?? app('active_branch_id'),
                'status' => $data['status'] ?? 'pending',
            ]));

            foreach ($resourceIds as $id) {
                ResourceAllocation::create([
                    'booking_id' => $booking->id,
                    'resource_id' => $id,
                ]);
            }

            return $booking;
        });
    }

    /**
     * Add a participant to a booking (Class or PT).
     */
    public function addParticipant(Booking $booking, User $user): BookingParticipant
    {
        return DB::transaction(function () use ($booking, $user) {
            // Check capacity (simplified: assuming first resource is the room/primary limit)
            $primaryResource = $booking->resources()->first();
            $currentCount = $booking->participants()->where('status', 'confirmed')->count();

            if ($primaryResource && $currentCount >= $primaryResource->capacity) {
                // Should move to waitlist (WaitlistService handles this)
                throw new \Exception('Booking is at full capacity.');
            }

            return BookingParticipant::create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'status' => 'confirmed',
            ]);
        });
    }
}
