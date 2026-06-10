<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuditoriumController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // Dashboard Stats
    Route::get('/stats', [AdminController::class, 'dashboardStats']);

    // Master Lists
    Route::get('/auditoriums', [AuditoriumController::class, 'adminIndex']);
    Route::get('/bookings', [BookingController::class, 'index']); // Show all bookings

    // Actions
    Route::patch('/auditoriums/{id}/toggle', [AuditoriumController::class, 'toggleStatus']);
    Route::delete('/auditoriums/{auditorium}', [AuditoriumController::class, 'destroy']);
});
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    // These routes now require a valid token AND is_admin = true
    Route::get('/auditoriums/pending', [AuditoriumController::class, 'pending']);
    Route::patch('/auditoriums/{id}/approve', [AuditoriumController::class, 'approve']);
});
Route::get('/auditoriums/available', [AuditoriumController::class, 'availableAuditoriums']);
Route::get('/auditoriums/{id}/availability', [AuditoriumController::class, 'checkAvailability']);
Route::apiResource('auditoriums', AuditoriumController::class);
// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::get('/auditoriums', [AuditoriumController::class, 'index']);
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/my-bookings', [BookingController::class, 'userBookings']);
    Route::get('/auditoriums/{id}/bookings', [AuditoriumController::class, 'getBookings']);
});
