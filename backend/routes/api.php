<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HardwareController;
use App\Http\Controllers\LockerController;
use App\Http\Controllers\SpaController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user()->load('roles');
    });
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/switch-branch', [AuthController::class, 'switchBranch']);

    // Memberships
    Route::get('/membership-plans', [MembershipController::class, 'index']);
    Route::post('/memberships', [MembershipController::class, 'store']);
    Route::post('/memberships/{membership}/freeze', [MembershipController::class, 'freeze']);

    // Spa
    Route::post('/spa/book', [SpaController::class, 'book']);

    // Bookings & Scheduling
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::post('/bookings/{booking}/join', [BookingController::class, 'join']);
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);

    // Hardware & Lockers
    Route::post('/hardware/validate', [HardwareController::class, 'validateAccess']);
    Route::post('/hardware/devices/{device}/heartbeat', [HardwareController::class, 'heartbeat']);
    Route::post('/lockers/assign', [LockerController::class, 'assign']);
    Route::post('/lockers/{assignment}/release', [LockerController::class, 'release']);
});

// Phase 8.6 Dashboard
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard/layout', [App\Http\Controllers\DashboardController::class, 'getLayout']);
    Route::get('/dashboard/metrics', [App\Http\Controllers\DashboardController::class, 'getMetrics']);
});
