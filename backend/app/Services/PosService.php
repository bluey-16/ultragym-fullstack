<?php

namespace App\Services;

use App\Models\User;
use App\Models\PosTransaction;
use App\Models\PosItem;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosService
{
    protected $accountingService;

    public function __construct(AccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    /**
     * Create a POS transaction.
     */
    public function processSale(string $staffId, array $items, string $paymentMethod, ?string $userId = null): PosTransaction
    {
        return DB::transaction(function () use ($staffId, $items, $paymentMethod, $userId) {
            $branchId = app('active_branch_id'); // Assuming middleware sets this

            $totalAmount = 0;
            $totalTax = 0;

            foreach ($items as $item) {
                $taxData = $this->accountingService->calculateTax($item['price'] * $item['quantity'], $branchId);
                $totalAmount += $taxData['total'];
                $totalTax += $taxData['tax_amount'];
            }

            $transaction = PosTransaction::create([
                'branch_id' => $branchId,
                'user_id' => $userId,
                'staff_id' => $staffId,
                'total_amount' => $totalAmount,
                'tax_amount' => $totalTax,
                'status' => 'completed',
            ]);

            foreach ($items as $item) {
                $itemTax = $this->accountingService->calculateTax($item['price'] * $item['quantity'], $branchId);

                PosItem::create([
                    'pos_transaction_id' => $transaction->id,
                    'item_type' => $item['type'],
                    'item_id' => $item['id'],
                    'name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'tax_amount' => $itemTax['tax_amount'],
                    'total_amount' => $itemTax['total'],
                ]);

                // Hook: Stock deduction would happen here
            }

            // Create Payment record
            $payment = Payment::create([
                'branch_id' => $branchId,
                'user_id' => $userId,
                'payable_type' => PosTransaction::class,
                'payable_id' => $transaction->id,
                'amount' => $totalAmount,
                'currency' => 'USD',
                'payment_method' => $paymentMethod,
                'status' => 'paid',
                'transaction_reference' => 'POS-' . strtoupper(Str::random(10)),
                'vat_amount' => $totalTax,
            ]);

            // Record in ledger
            $this->accountingService->recordIncome($payment, 'pos', "POS Sale #{$transaction->id}");

            return $transaction;
        });
    }
}
