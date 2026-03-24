<?php

use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PromotionController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ReturnController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\DriverDeliveryController;

Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');

Route::prefix('auth')->group(function () {
    Route::post('/register', [ApiAuthController::class, 'register']);
    Route::post('/login',    [ApiAuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    Route::post('/logout',        [ApiAuthController::class, 'logout']);
    Route::get('/me',             [ApiAuthController::class, 'me']);
    Route::post('/refresh-token', [ApiAuthController::class, 'refreshToken']);
});

Route::prefix('v1')->middleware('auth:sanctum')->group(function () {

    // ── Customer Routes (Protected by role:retail_customer) ───────────
    Route::middleware('role:retail_customer')->group(function () {
        // Catalogue
        Route::get('/categories',        [CategoryController::class, 'index']);
        Route::get('/products',          [ProductController::class, 'index']);
        Route::get('/products/{id}',     [ProductController::class, 'show']);
        Route::get('/promotions',        [PromotionController::class, 'index']);
        Route::get('/promotions/{id}',   [PromotionController::class, 'show']);

        // Orders
        Route::get('/orders',            [OrderController::class, 'index']);
        Route::post('/orders',           [OrderController::class, 'store']);
        Route::get('/orders/{id}',       [OrderController::class, 'show']);
        Route::patch('/orders/{id}/cancel', [OrderController::class, 'cancel']);

        // Returns
        Route::get('/returns',                    [ReturnController::class, 'index']);
        Route::post('/orders/{orderId}/returns',  [ReturnController::class, 'store']);
        Route::get('/returns/{id}',               [ReturnController::class, 'show']);

        // Billing
        Route::get('/invoices',                    [InvoiceController::class, 'index']);
        Route::get('/invoices/{id}',               [InvoiceController::class, 'show']);
        Route::get('/invoices/{id}/download',      [InvoiceController::class, 'download']);
        Route::post('/invoices/{invoiceId}/payments', [PaymentController::class, 'store']);
    });

    // ── General/Shared Notifications ──────────────────
    Route::get('/notifications',               [NotificationController::class, 'index']);
    Route::get('/notifications/unread',        [NotificationController::class, 'unread']);
    Route::patch('/notifications/{id}/read',   [NotificationController::class, 'markRead']);
    Route::patch('/notifications/read-all',    [NotificationController::class, 'markAllRead']);

    // ── Driver Routes ─────────────────────────────────
    Route::prefix('driver')->middleware('role:driver')->group(function () {
        Route::get('/schedule',                         [DriverDeliveryController::class, 'schedule']);
        Route::get('/deliveries/active',                [DriverDeliveryController::class, 'activeDeliveries']);
        Route::patch('/deliveries/{id}/status',         [DriverDeliveryController::class, 'updateStatus']);
        Route::patch('/deliveries/{id}/gps',            [DriverDeliveryController::class, 'updateGps']);
    });

});