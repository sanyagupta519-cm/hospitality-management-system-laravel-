<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\RoomController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\BookingController;

// Default route can stay
Route::get('/', function () {
    return redirect('/rooms'); // Redirect root to rooms page
});

// Resource routes
Route::resource('rooms', RoomController::class);
Route::resource('customers', CustomerController::class);
Route::resource('bookings', BookingController::class);
