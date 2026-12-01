<?php

namespace App\Services;

use App\Models\User;
use App\Models\AccessCredential;
use App\Models\AccessEvent;
use App\Models\Membership;
use App\Models\Booking;
use App\Models\GuestPass;
use Carbon\Carbon;

class AccessValidationService
{
    protected $entitlementService;

    public function __construct(EntitlementService $entitlementService)
    {
        $this->entitlementService = $entitlementService;
    }

    /**
     * Validate an access attempt from a hardware device.
     */
    public function validateAccess(string $token, string $type, string $branchId): array
    {
        $credential = AccessCredential::where('token', $token)
            ->where('type', $type)
            ->where('is_active', true)
            ->first();

        if (!$credential) {
            return $this->deny('Invalid credential', $branchId);
        }

        $user = $credential->user;

        // 1. Gym Entry Logic
        $membership = $user->memberships()
            ->where('branch_id', $branchId)
            ->whereIn('status', ['active', 'grace'])
            ->first();

        if ($membership) {
            return $this->grant($user, 'Gym access granted', $branchId);
        }

        // 2. Spa Booking Logic
        $hasSpaBooking = Booking::where('type', 'spa')
            ->where('branch_id', $branchId)
            ->whereHas('participants', function ($q) use ($user) {
                $q->where('user_id', $user->id)->where('status', 'confirmed');
            })
            ->where('starts_at', '<=', Carbon::now()->addMinutes(15))
            ->where('ends_at', '>=', Carbon::now())
            ->exists();

        if ($hasSpaBooking) {
            return $this->grant($user, 'Spa entry granted (Booking found)', $branchId);
        }

        // 3. Guest Pass Logic
        $guestPass = GuestPass::where('branch_id', $branchId)
            ->where('status', 'active')
            ->where('used_at', null)
            ->where('expires_at', '>', Carbon::now())
            // Simulation: assuming guest name or custom code mapping
            ->first();

        return $this->deny('Access denied: No active membership or booking', $branchId, $user);
    }

    protected function grant(User $user, string $reason, string $branchId): array
    {
        AccessEvent::create([
            'branch_id' => $branchId,
            'user_id' => $user->id,
            'type' => 'entry',
            'status' => 'success',
            'metadata' => ['reason' => $reason],
        ]);

        return [
            'granted' => true,
            'user_name' => $user->name,
            'message' => $reason
        ];
    }

    protected function deny(string $reason, string $branchId, ?User $user = null): array
    {
        AccessEvent::create([
            'branch_id' => $branchId,
            'user_id' => $user ? $user->id : null,
            'type' => 'entry',
            'status' => 'denied',
            'metadata' => ['reason' => $reason],
        ]);

        return [
            'granted' => false,
            'message' => $reason
        ];
    }
}
