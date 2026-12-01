<?php

namespace App\Services;

use App\Models\Membership;
use App\Models\EntitlementReset;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EntitlementService
{
    /**
     * Reset entitlements if needed based on the reset cycle.
     */
    public function checkAndResetEntitlements(Membership $membership): void
    {
        $lastReset = EntitlementReset::where('membership_id', $membership->id)
            ->latest('last_reset_at')
            ->first();

        $now = Carbon::now();

        if (!$lastReset || $now->greaterThanOrEqualTo($lastReset->next_reset_at)) {
            $this->performReset($membership);
        }
    }

    /**
     * Perform the actual reset of entitlement counters.
     */
    protected function performReset(Membership $membership): void
    {
        DB::transaction(function () use ($membership) {
            // Logic to fetch plan limits and reset the membership entitlements
            // This would interact with the 'entitlements' table from Phase 2

            EntitlementReset::create([
                'branch_id' => $membership->branch_id,
                'membership_id' => $membership->id,
                'last_reset_at' => Carbon::now(),
                'next_reset_at' => Carbon::now()->addMonth(), // Assuming monthly reset
            ]);
        });
    }
}
