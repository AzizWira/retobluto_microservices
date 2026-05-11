<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MemberController;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'service' => 'IaeMemberService',
        'message' => 'Member Service is running',
    ]);
});

Route::prefix('api')->middleware('check.auth')->group(function () {
    Route::get('/members', [MemberController::class, 'index']);
    Route::post('/members', [MemberController::class, 'store']);
    Route::get('/members/{id}', [MemberController::class, 'show']);
    Route::put('/members/{id}', [MemberController::class, 'update']);
    Route::delete('/members/{id}', [MemberController::class, 'destroy']);

    Route::get('/members/{id}/bookings', [MemberController::class, 'bookings']);
});