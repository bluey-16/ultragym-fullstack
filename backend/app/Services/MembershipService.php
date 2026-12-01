<?php

namespace App\Services;

use App\Models\Membership;
use App\Models\MembershipPlan;
use Carbon\Carbon;

class MembershipService
{
    /**
     * Transitions a membership to a new state.
     */
    public function transitionTo(Membership $membership, string $newState, ?string $reason = null): void
    {
        $oldState = $membership->status;

        // Log the change in audit logs (handled by middleware/observers later)
        $membership->update(['status' => $newState]);

        // Handle specific side effects
        if ($newState === 'frozen') {
            // Cancel active spa bookings during freeze range (logic in SpaService later)
        }
    }

    /**
     * Activates a membership upon payment.
     */
    public function activate(Membership $membership): void
    {
        $plan = $membership->plan;
        $now = Carbon::now();

        $membership->update([
            'status' => 'active',
            'starts_at' => $membership->starts_at ?? $now,
            'ends_at' => $this->calculateEndDate($now, $plan),
            'last_payment_at' => $now,
            'next_billing_at' => $this->calculateNextBillingDate($now, $plan),
        ]);
    }

    private function calculateEndDate(Carbon $start, MembershipPlan $plan): Carbon
    {
        $count = $plan->duration_count;
        return match ($plan->duration_type) {
            'monthly' => $start->copy()->addMonths($count),
            'quarterly' => $start->copy()->addMonths($count * 3),
            'annual' => $start->copy()->addYears($count),
            default => $start->copy()->addMonths($count),
        };
    }

    private function calculateNextBillingDate(Carbon $lastPayment, MembershipPlan $plan): ?Carbon
    {
        if (!$plan->is_auto_renewing) {
            return null;
        }

        // Simplification: billing happens at the end of the duration
        return $this->calculateEndDate($lastPayment, $plan);
    }
}
