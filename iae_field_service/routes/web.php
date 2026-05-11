<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FieldController;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'service' => 'IaeFieldService',
        'message' => 'Field Service is running',
    ]);
});

Route::prefix('api')->middleware('check.auth')->group(function () {
    Route::get('/fields', [FieldController::class, 'index']);
    Route::post('/fields', [FieldController::class, 'store']);
    Route::get('/fields/{id}', [FieldController::class, 'show']);
    Route::put('/fields/{id}', [FieldController::class, 'update']);
    Route::delete('/fields/{id}', [FieldController::class, 'destroy']);

    Route::get('/fields/{id}/bookings', [FieldController::class, 'bookings']);
});