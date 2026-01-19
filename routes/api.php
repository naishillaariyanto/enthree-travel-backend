<?php

use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// ================= PUBLIC =================
Route::get('/home', [DestinasiController::class, 'home']);
Route::get('/destinasi', [DestinasiController::class, 'index']);
Route::get('/destinasi/{id}', [DestinasiController::class, 'show']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ================= AUTH USER =================
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/booking', [BookingController::class, 'store']);
    Route::get('/my-booking', [BookingController::class, 'myBooking']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // ================= ADMIN =================
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/admin/bookings', [AdminController::class, 'bookings']);

        Route::put('/admin/bookings/{id}/approve', [AdminController::class, 'approve']);
        Route::put('/admin/bookings/{id}/reject', [AdminController::class, 'reject']);

        Route::post('/admin/destinasi', [DestinasiController::class, 'store']);
        Route::put('/admin/destinasi/{id}', [DestinasiController::class, 'update']);
        Route::delete('/admin/destinasi/{id}', [DestinasiController::class, 'destroy']);

    });
});
