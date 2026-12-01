<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\IncomeLedger;
use App\Models\ExpenseLedger;
use App\Models\TaxRate;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AccountingService
{
    /**
     * Get the active tax rate for a branch.
     */
    public function getTaxRate(string $branchId): float
    {
        return TaxRate::where('branch_id', $branchId)
            ->where('is_active', true)
            ->first()?->rate ?? 0.00;
    }

    /**
     * Calculate tax for a given amount.
     */
    public function calculateTax(float $amount, string $branchId): array
    {
        $rate = $this->getTaxRate($branchId);
        $taxAmount = round($amount * ($rate / 100), 2);

        return [
            'rate' => $rate,
            'tax_amount' => $taxAmount,
            'total' => $amount + $taxAmount,
        ];
    }

    /**
     * Record income in the ledger.
     */
    public function recordIncome(Payment $payment, string $category, string $description): IncomeLedger
    {
        return IncomeLedger::create([
            'branch_id' => $payment->branch_id,
            'payment_id' => $payment->id,
            'category' => $category,
            'description' => $description,
            'amount' => $payment->amount,
            'tax_amount' => $payment->vat_amount,
            'entry_date' => Carbon::now(),
        ]);
    }

    /**
     * Record an expense in the ledger.
     */
    public function recordExpense(string $branchId, string $category, string $description, float $amount, float $taxAmount = 0): ExpenseLedger
    {
        return ExpenseLedger::create([
            'branch_id' => $branchId,
            'category' => $category,
            'description' => $description,
            'amount' => $amount,
            'tax_amount' => $taxAmount,
            'entry_date' => Carbon::now(),
        ]);
    }

    /**
     * Get financial summary for a branch.
     */
    public function getBranchSummary(string $branchId, Carbon $start, Carbon $end): array
    {
        $income = IncomeLedger::where('branch_id', $branchId)
            ->whereBetween('entry_date', [$start, $end])
            ->sum('amount');

        $expenses = ExpenseLedger::where('branch_id', $branchId)
            ->whereBetween('entry_date', [$start, $end])
            ->sum('amount');

        return [
            'total_income' => $income,
            'total_expenses' => $expenses,
            'net_profit' => $income - $expenses,
        ];
    }
}
