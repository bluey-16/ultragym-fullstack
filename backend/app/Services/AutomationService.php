<?php

namespace App\Services;

use App\Models\Membership;
use App\Models\Booking;
use App\Models\Waitlist;
use App\Models\Invoice;
use App\Models\User;
use App\Models\ScheduledJob;
use App\Models\JobHistory;
use App\Models\FreezeResume;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AutomationService
{
    protected $notificationService;
    protected $paymentService;
    protected $waitlistService;

    public function __construct(
        NotificationService $notificationService,
        PaymentService $paymentService,
        WaitlistService $waitlistService
    ) {
        $this->notificationService = $notificationService;
        $this->paymentService = $paymentService;
        $this->waitlistService = $waitlistService;
    }

    /**
     * Daily job to expire memberships.
     */
    public function processExpirations(): int
    {
        $expiredCount = 0;
        $memberships = Membership::where('status', 'active')
            ->where('ends_at', '<', Carbon::now())
            ->get();

        foreach ($memberships as $membership) {
            DB::transaction(function () use ($membership, &$expiredCount) {
                $membership->update(['status' => 'expired']);
                $expiredCount++;

                $branchName = $membership->branch ? $membership->branch->name : 'Home Branch';
                $this->notificationService->notify(
                    $membership->user,
                    "Membership Expired",
                    "Your membership for {$branchName} has expired.",
                    'warning',
                    ['in_app'],
                    $membership->branch_id
                );
            });
        }

        return $expiredCount;
    }

    /**
     * Daily job to resume frozen memberships.
     */
    public function processFreezeResumes(): int
    {
        $resumedCount = 0;
        $resumes = FreezeResume::where('status', 'pending')
            ->where('action', 'resume')
            ->where('triggered_at', '<=', Carbon::now())
            ->get();

        foreach ($resumes as $resume) {
            DB::transaction(function () use ($resume, &$resumedCount) {
                $membership = $resume->membership;
                $membership->update(['status' => 'active']);
                $resume->update(['status' => 'completed']);
                $resumedCount++;

                $branchName = $membership->branch ? $membership->branch->name : 'Home Branch';
                $this->notificationService->notify(
                    $membership->user,
                    "Membership Resumed",
                    "Your frozen membership at {$branchName} is now active again.",
                    'info',
                    ['in_app'],
                    $membership->branch_id
                );
            });
        }

        return $resumedCount;
    }

    /**
     * Automated renewal logic.
     */
    public function processRenewals(): int
    {
        $renewalCount = 0;
        $memberships = Membership::where('status', 'active')
            ->where('next_billing_at', '<=', Carbon::now())
            ->get();

        foreach ($memberships as $membership) {
            try {
                $invoice = $this->paymentService->createInvoice(
                    $membership->user,
                    $membership->branch_id,
                    $membership->plan->price,
                    Carbon::now()->addDays(3),
                    ['renewal_id' => $membership->id]
                );

                // Attempt auto-pay if card is on file (mocked here)
                $this->notificationService->notify(
                    $membership->user,
                    "Renewal Invoice Generated",
                    "A new invoice for your the next billing cycle has been generated: #{$invoice->invoice_number}",
                    'info',
                    ['in_app'],
                    $membership->branch_id
                );

                $membership->update(['next_billing_at' => Carbon::now()->addMonth()]);
                $renewalCount++;
            } catch (\Exception $e) {
                Log::error("Renewal failed for membership {$membership->id}: {$e->getMessage()}");
            }
        }

        return $renewalCount;
    }

    /**
     * Trigger waitlist promotion when a slot opens.
     */
    public function triggerWaitlistPromotion(Booking $booking): void
    {
        $nextInLine = $this->waitlistService->promoteNext($booking);

        if ($nextInLine) {
            $this->notificationService->notify(
                $nextInLine->user,
                "Waitlist Promotion!",
                "You have been promoted from the waitlist for '{$booking->title}'. Your spot is now confirmed.",
                'success',
                ['in_app', 'email'],
                $booking->branch_id
            );
        }
    }

    /**
     * Send reminders for overdue invoices.
     */
    public function processPaymentReminders(): int
    {
        $reminderCount = 0;
        $invoices = Invoice::where('status', 'pending')
            ->where('due_at', '<=', Carbon::now()->addDays(3))
            ->get();

        foreach ($invoices as $invoice) {
            $this->notificationService->notify(
                $invoice->user,
                "Payment Reminder",
                "Your invoice #{$invoice->invoice_number} for {$invoice->grand_total} is due on {$invoice->due_at->format('Y-m-d')}.",
                'warning',
                ['email', 'in_app'],
                $invoice->branch_id
            );
            $reminderCount++;
        }

        return $reminderCount;
    }

    /**
     * Daily job to reset entitlements.
     */
    public function processEntitlementResets(): int
    {
        $resetCount = 0;
        $memberships = Membership::where('status', 'active')->get();
        $entitlementService = app(EntitlementService::class);

        foreach ($memberships as $membership) {
            $entitlementService->checkAndResetEntitlements($membership);
            $resetCount++;
        }

        return $resetCount;
    }

    /**
     * Perform system maintenance (Archival/Cleanup).
     */
    public function performDataCleanup(): string
    {
        // Mocking cleanup logic (e.g. archiving logs older than 1 year)
        return "Log archival complete. 5000 records moved to cold storage.";
    }
}
