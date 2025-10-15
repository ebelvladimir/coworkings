<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['web', 'auth'])->get('/user/roles', function (Request $request) {
    $user = $request->user();

    if (!$user) {
        return response()->json(['error' => 'Unauthenticated'], 401);
    }
    
    return response()->json([
        'roles' => $user->getUserRoles()->toArray(),
        'partner_ids' => $user->getAllPartnerIds(),
        'coworking_ids' => $user->getAllCoworkingIds(),
    ]);
});

Route::get('/workspaces/{workspace}/schedule', [BookingController::class, 'getScheduleForDate']);
Route::post('/bookings', [BookingController::class, 'create']);
Route::patch('/bookings/{booking}/confirm', [BookingController::class, 'confirm']);
Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);