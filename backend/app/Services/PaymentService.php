<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    protected $accountingService;

    public function __construct(AccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    /**
     * Create an invoice for a user.
     */
    public function createInvoice(User $user, string $branchId, float $subtotal, Carbon $dueAt, array $metadata = []): Invoice
    {
        $taxData = $this->accountingService->calculateTax($subtotal, $branchId);

        return Invoice::create([
            'branch_id' => $branchId,
            'user_id' => $user->id,
            'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
            'subtotal' => $subtotal,
            'tax_total' => $taxData['tax_amount'],
            'grand_total' => $taxData['total'],
            'status' => 'pending',
            'due_at' => $dueAt,
            'metadata' => $metadata,
        ]);
    }

    /**
     * Process a payment for an invoice.
     */
    public function processInvoicePayment(Invoice $invoice, float $amount, string $method, ?string $reference = null): Payment
    {
        return DB::transaction(function () use ($invoice, $amount, $method, $reference) {
            $payment = Payment::create([
                'branch_id' => $invoice->branch_id,
                'invoice_id' => $invoice->id,
                'payable_type' => Invoice::class,
                'payable_id' => $invoice->id,
                'user_id' => $invoice->user_id,
                'amount' => $amount,
                'currency' => 'USD',
                'payment_method' => $method,
                'status' => 'paid',
                'transaction_reference' => $reference ?? 'REF-' . strtoupper(Str::random(10)),
                'vat_amount' => round($amount * ($invoice->tax_total / $invoice->grand_total), 2),
            ]);

            // Update invoice status
            $totalPaid = $invoice->payments()->where('status', 'paid')->sum('amount');
            if ($totalPaid >= $invoice->grand_total) {
                $invoice->update(['status' => 'paid']);
            } elseif ($totalPaid > 0) {
                $invoice->update(['status' => 'partially_paid']);
            }

            // Record in ledger
            $this->accountingService->recordIncome($payment, 'membership', "Payment for Invoice #{$invoice->invoice_number}");

            return $payment;
        });
    }

    /**
     * Handle refund for a payment.
     */
    public function refundPayment(Payment $payment, float $amount, string $reason): Payment
    {
        return DB::transaction(function () use ($payment, $amount, $reason) {
            if ($amount > $payment->amount) {
                throw new \Exception('Refund amount cannot exceed payment amount.');
            }

            $refund = Payment::create([
                'branch_id' => $payment->branch_id,
                'invoice_id' => $payment->invoice_id,
                'payable_type' => $payment->payable_type,
                'payable_id' => $payment->payable_id,
                'user_id' => $payment->user_id,
                'amount' => -$amount,
                'currency' => $payment->currency,
                'payment_method' => $payment->payment_method,
                'status' => 'refunded',
                'transaction_reference' => 'REFUND-' . $payment->transaction_reference,
                'metadata' => ['reason' => $reason, 'original_payment_id' => $payment->id],
            ]);

            // Record reduction in ledger
            $this->accountingService->recordIncome($refund, 'refund', "Refund for Payment #{$payment->transaction_reference}");

            return $refund;
        });
    }
}
