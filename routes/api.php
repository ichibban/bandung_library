<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LibraryController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\VisitController;
use App\Http\Controllers\Api\BadgeController;
use App\Http\Controllers\Api\VoucherController;
use App\Http\Controllers\Api\UserPreferenceController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Libraries
Route::get('/libraries', [LibraryController::class, 'index']);
Route::get('/libraries/map', [LibraryController::class, 'map']);
Route::get('/libraries/{slug}', [LibraryController::class, 'show']);

// Events
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/calendar', [EventController::class, 'calendar']);

// News
Route::get('/news', [NewsController::class, 'index']);
Route::get('/news/{id}', [NewsController::class, 'show']);

// Badges (public list)
Route::get('/badges', [BadgeController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Library recommendations
    Route::get('/libraries/recommendations', [LibraryController::class, 'recommendations']);

    // Visits & Check-ins
    Route::post('/visits/checkin', [VisitController::class, 'checkin']);
    Route::get('/visits/my', [VisitController::class, 'myVisits']);
    Route::get('/visits/stamps', [VisitController::class, 'stamps']);

    // User Badges
    Route::get('/badges/my', [BadgeController::class, 'myBadges']);

    // User Vouchers
    Route::get('/vouchers/my', [VoucherController::class, 'myVouchers']);
    Route::post('/vouchers/{voucherId}/use', [VoucherController::class, 'use']);

    // User Preferences
    Route::get('/preferences', [UserPreferenceController::class, 'show']);
    Route::put('/preferences', [UserPreferenceController::class, 'update']);
});

// Admin routes (optional)
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    // Add CRUD operations for admin panel here
});