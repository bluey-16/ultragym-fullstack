<?php

namespace App\Http\Controllers;

use App\Services\SpaBookingService;
use App\Models\SpaService as SpaServiceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SpaController extends Controller
{
    protected $spaBookingService;

    public function __construct(SpaBookingService $spaBookingService)
    {
        $this->spaBookingService = $spaBookingService;
    }

    public function book(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:spa_services,id',
            'starts_at' => 'required|date|after:now',
            'resource_ids' => 'required|array',
            'type' => 'required|in:member,guest,non_member',
        ]);

        $service = SpaServiceModel::findOrFail($request->service_id);

        try {
            $booking = $this->spaBookingService->bookService(
                Auth::user(),
                $service,
                Carbon::parse($request->starts_at),
                $request->resource_ids,
                $request->type
            );

            return response()->json($booking, 201);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}