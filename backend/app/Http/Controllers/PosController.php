<?php

namespace App\Http\Controllers;

use App\Services\PosService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PosController extends Controller
{
    protected $posService;

    public function __construct(PosService $posService)
    {
        $this->posService = $posService;
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.type' => 'required|in:retail,spa_service,guest_pass',
            'items.*.id' => 'required|string',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'payment_method' => 'required|in:card,cash',
            'user_id' => 'nullable|exists:users,id',
        ]);

        try {
            $transaction = $this->posService->processSale(
                Auth::id(),
                $request->items,
                $request->payment_method,
                $request->user_id
            );

            return response()->json($transaction, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
