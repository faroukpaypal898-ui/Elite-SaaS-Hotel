<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 1. PUBLIC GUEST API - /api/v1/guest/*
Route::prefix('v1/guest')->group(function () {
    Route::post('/login', [\App\Http\Controllers\Api\Guest\AuthController::class, 'login']);
    Route::get('/rooms', [\App\Http\Controllers\Api\Guest\RoomController::class, 'index']);
    Route::post('/chat', [\App\Http\Controllers\Api\Guest\ConciergeController::class, 'chat']);
    
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/profile', [\App\Http\Controllers\Api\Guest\ProfileController::class, 'show']);
        Route::post('/bookings', [\App\Http\Controllers\Api\Guest\BookingController::class, 'store']);
        Route::get('/bookings', [\App\Http\Controllers\Api\Guest\BookingController::class, 'index']);
    });
});

// 2. STAFF API - /api/v1/staff/*
Route::prefix('v1/staff')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Api\Staff\DashboardController::class, 'index']);
    Route::get('/bookings', [\App\Http\Controllers\Api\Staff\BookingController::class, 'index']);
    Route::patch('/bookings/{booking}/status', [\App\Http\Controllers\Api\Staff\BookingController::class, 'updateStatus']);
});

// 3. INTEGRATION API - /api/v1/integration/*
Route::prefix('v1/integration')->group(function () {
    Route::get('/inventory', [\App\Http\Controllers\Api\Integration\InventoryController::class, 'index']);
});

// 4. SUPERADMIN API - /api/v1/superadmin/*
Route::prefix('v1/superadmin')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/tenants', [\App\Http\Controllers\Api\SuperAdmin\TenantController::class, 'index']);
});

// WEBHOOKS
Route::prefix('webhooks')->middleware('webhook.verify')->group(function () {
    Route::post('/booking-com', [\App\Http\Controllers\Api\Webhooks\BookingComWebhookController::class, 'handle']);
    Route::post('/stripe', [\App\Http\Controllers\Api\Webhooks\StripeSaaSWebhookController::class, 'handle']);
});
