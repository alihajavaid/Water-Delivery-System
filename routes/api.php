<?php

use Illuminate\Support\Facades\Route;
use App\Controllers\Api\OrderApiController;
use App\Controllers\Api\DeliveryApiController;
use App\Controllers\Api\BottleApiController;
use App\Controllers\Api\NotificationApiController;

// API Routes - Protected by Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // Customer API
    Route::prefix('customer')->group(function () {
        Route::get('/orders', [OrderApiController::class, 'myOrders']);
        Route::post('/orders', [OrderApiController::class, 'createOrder']);
        Route::get('/orders/{order}', [OrderApiController::class, 'getOrder']);
        Route::get('/wallet', [OrderApiController::class, 'getWallet']);
        Route::get('/addresses', [OrderApiController::class, 'getAddresses']);
    });

    // Driver API
    Route::prefix('driver')->group(function () {
        Route::get('/deliveries', [DeliveryApiController::class, 'myDeliveries']);
        Route::get('/deliveries/{delivery}', [DeliveryApiController::class, 'getDelivery']);
        Route::post('/deliveries/{delivery}/start', [DeliveryApiController::class, 'startDelivery']);
        Route::post('/deliveries/{delivery}/complete', [DeliveryApiController::class, 'completeDelivery']);
        Route::get('/earnings', [DeliveryApiController::class, 'earnings']);
        Route::post('/location', [DeliveryApiController::class, 'updateLocation']);
    });

    // Bottle Tracking API
    Route::prefix('bottles')->group(function () {
        Route::get('/', [BottleApiController::class, 'list']);
        Route::post('/{bottle}/return', [BottleApiController::class, 'returnBottle']);
        Route::get('/stats', [BottleApiController::class, 'stats']);
    });

    // Notifications API
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationApiController::class, 'list']);
        Route::post('/{notification}/read', [NotificationApiController::class, 'markAsRead']);
        Route::post('/read-all', [NotificationApiController::class, 'markAllAsRead']);
    });
});

// Public API Routes
Route::prefix('public')->group(function () {
    Route::get('/products', [OrderApiController::class, 'products']);
    Route::get('/tenant-info', [OrderApiController::class, 'tenantInfo']);
});
