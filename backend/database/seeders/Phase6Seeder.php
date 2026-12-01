<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;
use App\Models\User;
use App\Models\MembershipPlan;
use App\Models\Invoice;
use App\Models\TaxRate;
use App\Models\SpaService;
use App\Services\PaymentService;
use App\Services\PosService;
use App\Services\AccountingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Phase6Seeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::first() ?? Branch::create(['name' => 'Finance Branch']);

        // 1. Setup Tax Rate
        TaxRate::create([
            'branch_id' => $branch->id,
            'name' => 'VAT',
            'rate' => 15.00,
            'is_active' => true,
        ]);

        // 2. Create Users
        $staff = User::firstOrCreate(
            ['email' => 'staff_finance@example.com'],
            [
                'name' => 'POS Staff',
                'password' => bcrypt('password'),
            ]
        );

        $member = User::firstOrCreate(
            ['email' => 'member_finance@example.com'],
            [
                'name' => 'Finance Member',
                'password' => bcrypt('password'),
            ]
        );

        // 3. Test Membership Invoicing (via Service)
        $paymentService = app(PaymentService::class);
        $invoice = $paymentService->createInvoice(
            $member,
            $branch->id,
            100.00, // Subtotal
            Carbon::now()->addDays(7),
            ['type' => 'monthly_renewal']
        );

        // a. Process Partial Payment
        $paymentService->processInvoicePayment($invoice, 50.00, 'bank_transfer', 'TRANS-123');

        // b. Process Full Payment
        $paymentService->processInvoicePayment($invoice, 65.00, 'card', 'TRANS-456'); // Includes tax

        // 4. Test POS Transaction (via Service)
        $posService = app(PosService::class);
        $posService->processSale(
            $staff->id,
            [
                [
                    'type' => 'retail',
                    'id' => 'prod-001',
                    'name' => 'Protein Shake',
                    'quantity' => 2,
                    'price' => 5.00,
                ],
                [
                    'type' => 'guest_pass',
                    'id' => 'pass-001',
                    'name' => 'Spa Guest Pass',
                    'quantity' => 1,
                    'price' => 30.00,
                ]
            ],
            'cash',
            $member->id
        );

        // 5. Verify Ledger
        $accountingService = app(AccountingService::class);
        $summary = $accountingService->getBranchSummary($branch->id, Carbon::now()->startOfDay(), Carbon::now()->endOfDay());

        // Expected Summary:
        // Invoice Payments: 115.00 (100 subtotal + 15 tax)
        // POS Sale: (2*5 + 30) = 40.00 subtotal + 6.00 tax = 46.00
        // Total Income: 161.00
    }
}
