<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PermissionsController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeCheckoutController;
use App\Http\Controllers\StockTransferController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('storefront.index');
});

Route::get('/storefront', [\App\Http\Controllers\StorefrontController::class, 'index'])->name('storefront.index');
Route::get('/storefront/cart', [\App\Http\Controllers\StorefrontController::class, 'viewCart'])->name('storefront.cart');
Route::post('/storefront/cart/update', [\App\Http\Controllers\StorefrontController::class, 'updateCart'])->name('storefront.cart.update');
Route::post('/storefront/add-to-cart/{product}', [\App\Http\Controllers\StorefrontController::class, 'addToCart'])->name('storefront.cart.add');
Route::post('/storefront/cart/clear', [\App\Http\Controllers\StorefrontController::class, 'clearCart'])->name('storefront.cart.clear');
Route::get('/storefront/checkout', [\App\Http\Controllers\StorefrontController::class, 'checkout'])->middleware('auth')->name('storefront.checkout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::resource('orders', OrderController::class)->except(['edit', 'destroy']);
    Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    Route::post('/orders/{order}/pay/stripe', [StripeCheckoutController::class, 'checkout'])
        ->name('orders.pay.stripe');
    Route::get('/orders/{order}/pay/stripe/success', [StripeCheckoutController::class, 'success'])
        ->name('orders.pay.stripe.success');
    Route::get('/orders/{order}/pay/stripe/cancel', [StripeCheckoutController::class, 'cancel'])
        ->name('orders.pay.stripe.cancel');

    Route::middleware('role:admin,rdc_staff')->group(function () {
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    });

    Route::middleware('role:admin,rdc_staff')->group(function () {
        Route::resource('stock-transfers', StockTransferController::class)
            ->only(['index', 'create', 'store', 'show', 'update']);
    });

    Route::get('/deliveries', [DeliveryController::class, 'index'])->name('deliveries.index');
    Route::get('/deliveries/{delivery}', [DeliveryController::class, 'show'])->name('deliveries.show');
    Route::get('/deliveries/{delivery}/tracking-data', [DeliveryController::class, 'trackingData'])->name('deliveries.tracking_data');
    Route::put('/deliveries/{delivery}', [DeliveryController::class, 'update'])->name('deliveries.update');

    Route::middleware('role:logistics_staff,admin')->group(function () {
        Route::get('/driver/routes', [DeliveryController::class, 'driverIndex'])->name('driver.routes');
        Route::put('/driver/deliveries/{delivery}/location', [DeliveryController::class, 'updateLocation'])->name('driver.location.update');
        Route::put('/driver/deliveries/{delivery}/status', [DeliveryController::class, 'updateDriverStatus'])->name('driver.status.update');
        Route::post('/deliveries/{delivery}/confirm-collection', [DeliveryController::class, 'confirmCollection'])->name('deliveries.confirm_collection');
    });

    Route::post('/orders/{order}/returns', [\App\Http\Controllers\ReturnRequestController::class, 'store'])->name('returns.store');

    Route::middleware('role:admin', 'auth')->group(function () {
        Route::get('/admin/returns', [\App\Http\Controllers\ReturnRequestController::class, 'index'])->name('returns.index');
        Route::put('/admin/returns/{returnRequest}', [\App\Http\Controllers\ReturnRequestController::class, 'updateStatus'])->name('returns.update_status');
        
        Route::resource('/admin/users', \App\Http\Controllers\AdminUserController::class)->names('admin.users');
        Route::resource('/admin/rdcs', \App\Http\Controllers\AdminRdcController::class)->names('admin.rdcs');
        Route::get('/admin/permissions', PermissionsController::class)->name('admin.permissions');
        Route::get('/admin/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::resource('/admin/categories', \App\Http\Controllers\CategoryController::class)->except(['show']);
        Route::resource('/admin/outlets', \App\Http\Controllers\OutletController::class)->except(['show']);
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
