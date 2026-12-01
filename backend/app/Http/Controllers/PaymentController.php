<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function payInvoice(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:card,cash,bank_transfer',
            'reference' => 'nullable|string|max:255',
        ]);

        try {
            $payment = $this->paymentService->processInvoicePayment(
                $invoice,
                $request->amount,
                $request->payment_method,
                $request->reference
            );

            return response()->json($payment, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function refund(Request $request, Payment $payment)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'reason' => 'required|string',
        ]);

        try {
            $refund = $this->paymentService->refundPayment(
                $payment,
                $request->amount,
                $request->reason
            );

            return response()->json($refund, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
