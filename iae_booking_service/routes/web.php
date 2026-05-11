<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Web\AuthPageController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\BookingPageController;
use App\Http\Controllers\Web\MemberPageController;
use App\Http\Controllers\Web\FieldPageController;

/*
|--------------------------------------------------------------------------
| UI Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthPageController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthPageController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthPageController::class, 'logout'])->name('logout');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/bookings-ui', [BookingPageController::class, 'index'])->name('bookings.ui.index');
Route::get('/bookings-ui/create', [BookingPageController::class, 'create'])->name('bookings.ui.create');
Route::post('/bookings-ui', [BookingPageController::class, 'store'])->name('bookings.ui.store');
Route::get('/bookings-ui/{id}', [BookingPageController::class, 'show'])->name('bookings.ui.show');
Route::post('/bookings-ui/{id}/cancel', [BookingPageController::class, 'cancel'])->name('bookings.ui.cancel');
Route::post('/bookings-ui/{id}/finish', [BookingPageController::class, 'finish'])->name('bookings.ui.finish');
Route::delete('/bookings-ui/{id}', [BookingPageController::class, 'destroy'])->name('bookings.ui.destroy');

Route::get('/members-ui', [MemberPageController::class, 'index'])->name('members.ui.index');
Route::get('/members-ui/create', [MemberPageController::class, 'create'])->name('members.ui.create');
Route::post('/members-ui', [MemberPageController::class, 'store'])->name('members.ui.store');
Route::get('/members-ui/{id}', [MemberPageController::class, 'show'])->name('members.ui.show');
Route::delete('/members-ui/{id}', [MemberPageController::class, 'destroy'])->name('members.ui.destroy');
Route::get('/members-ui/{id}/edit', [MemberPageController::class, 'edit'])->name('members.ui.edit');
Route::put('/members-ui/{id}', [MemberPageController::class, 'update'])->name('members.ui.update');

Route::get('/fields-ui', [FieldPageController::class, 'index'])->name('fields.ui.index');
Route::get('/fields-ui/create', [FieldPageController::class, 'create'])->name('fields.ui.create');
Route::post('/fields-ui', [FieldPageController::class, 'store'])->name('fields.ui.store');
Route::get('/fields-ui/{id}', [FieldPageController::class, 'show'])->name('fields.ui.show');
Route::delete('/fields-ui/{id}', [FieldPageController::class, 'destroy'])->name('fields.ui.destroy');
Route::get('/fields-ui/{id}/edit', [FieldPageController::class, 'edit'])->name('fields.ui.edit');
Route::put('/fields-ui/{id}', [FieldPageController::class, 'update'])->name('fields.ui.update');
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('api')->middleware('check.auth')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);

    Route::get('/bookings/member/{member_id}', [BookingController::class, 'byMember']);
    Route::get('/bookings/field/{field_id}', [BookingController::class, 'byField']);
    Route::get('/bookings/date/{date}', [BookingController::class, 'byDate']);

    Route::post('/bookings/{id}/cancel', [BookingController::class, 'cancel']);
    Route::post('/bookings/{id}/finish', [BookingController::class, 'finish']);

    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::put('/bookings/{id}', [BookingController::class, 'update']);
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy']);
});
