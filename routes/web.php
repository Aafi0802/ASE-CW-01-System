<?php // routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeCheckoutController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\Web\Admin;
use App\Http\Controllers\Web\Staff;
use App\Http\Controllers\Web\Logistics;

// ── Public Storefront ──
Route::get('/', function () {
    return redirect()->route('storefront.index');
});

Route::get('/dashboard', function () {
    if (!auth()->check()) return redirect()->route('login');
    $user = auth()->user();
    if ($user->hasAnyRole(['hq_admin', 'hq_manager'])) return redirect()->route('admin.dashboard');
    if ($user->hasAnyRole(['rdc_manager', 'rdc_clerk', 'logistics_officer'])) return redirect()->route('staff.rdc.dashboard');
    if ($user->hasRole('driver')) return redirect()->route('driver.dashboard');
    if ($user->hasRole('retail_customer')) return redirect()->route('customer.dashboard');
    return redirect()->route('storefront.index');
})->name('dashboard');

Route::get('/customer/dashboard', [App\Http\Controllers\OrderController::class, 'dashboard'])
    ->middleware(['auth', 'role:retail_customer'])
    ->name('customer.dashboard');


Route::get('/storefront', [StorefrontController::class, 'index'])->name('storefront.index');
Route::get('/storefront/cart', [StorefrontController::class, 'viewCart'])->name('storefront.cart');
Route::post('/storefront/cart/update', [StorefrontController::class, 'updateCart'])->name('storefront.cart.update');
Route::post('/storefront/cart/add/{product}', [StorefrontController::class, 'addToCart'])->name('storefront.cart.add');
Route::post('/storefront/cart/clear', [StorefrontController::class, 'clearCart'])->name('storefront.cart.clear');
Route::get('/storefront/checkout', [StorefrontController::class, 'checkout'])->middleware('auth')->name('storefront.checkout');

// ── Staff Authentication ──
Route::get('/staff/login',  [StaffAuthController::class, 'showLoginForm'])->name('staff.login');
Route::post('/staff/login', [StaffAuthController::class, 'login'])->name('staff.login.post');
Route::post('/staff/logout', [StaffAuthController::class, 'logout'])->name('staff.logout')->middleware('auth');

// ── Admin Portal (Central HQ) ──
Route::prefix('admin')
    ->middleware(['auth', 'role:hq_admin,hq_manager'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::middleware('role:hq_admin')->group(function () {
            Route::resource('users', Admin\UserController::class);
            Route::patch('users/{user}/toggle-active', [Admin\UserController::class, 'toggleActive'])->name('users.toggle-active');
            Route::get('audit', [Admin\AuditLogController::class, 'index'])->name('audit.index');
        });

        Route::resource('products', Admin\ProductController::class);

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/',          [Admin\ReportController::class, 'index'])->name('index');
            Route::get('/sales',     [Admin\ReportController::class, 'sales'])->name('sales');
            Route::get('/inventory', [Admin\ReportController::class, 'inventory'])->name('inventory');
            Route::get('/delivery',  [Admin\ReportController::class, 'delivery'])->name('delivery');
            Route::get('/export',    [Admin\ReportController::class, 'export'])->name('export');
        });
    });

// ── RDC Staff Portal ──
Route::prefix('staff/rdc')
    ->middleware(['auth', 'role:rdc_manager,rdc_clerk,hq_manager,logistics_officer'])
    ->name('staff.')
    ->group(function () {
        Route::get('dashboard', [Staff\RdcDashboardController::class, 'index'])->name('rdc.dashboard');

        // Orders Management
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/',                  [Staff\OrderController::class, 'index'])->name('index');
            Route::get('{order}',            [Staff\OrderController::class, 'show'])->name('show');
            Route::patch('{order}/confirm', [Staff\OrderController::class, 'confirm'])->name('confirm');
            Route::patch('{order}/cancel',  [Staff\OrderController::class, 'cancel'])->name('cancel');
            Route::post('{order}/invoice',  [Staff\OrderController::class, 'generateInvoice'])->name('invoice');
        });

        // Inventory Coordination
        Route::prefix('inventory')->name('inventory.')->group(function () {
            Route::get('/',                   [Staff\InventoryController::class, 'index'])->name('index');
            Route::patch('{inventory}/adjust', [Staff\InventoryController::class, 'adjust'])->name('adjust');
            Route::get('{inventory}/movements', [Staff\InventoryController::class, 'movements'])->name('movements');
        });

        // Inter-DC Transfer Coordination
        Route::resource('transfers', Staff\StockTransferController::class);
        Route::patch('transfers/{transfer}/approve', [Staff\StockTransferController::class, 'approve'])->name('transfers.approve');
        Route::patch('transfers/{transfer}/dispatch', [Staff\StockTransferController::class, 'dispatch'])->name('transfers.dispatch');
        Route::patch('transfers/{transfer}/receive', [Staff\StockTransferController::class, 'receive'])->name('transfers.receive');
    });

// ── Logistics & Fleet Portal ──
Route::prefix('staff/logistics')
    ->middleware(['auth', 'role:logistics_officer,hq_manager'])
    ->name('logistics.')
    ->group(function () {
        Route::resource('routes', Logistics\RouteController::class);
        Route::patch('routes/{route}/dispatch', [Logistics\RouteController::class, 'dispatch'])->name('routes.dispatch');
        
        Route::resource('vehicles', Logistics\VehicleController::class);
    });

// ── Driver Portal ──
Route::middleware(['auth', 'role:driver'])->prefix('driver')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DeliveryController::class, 'driverIndex'])->name('driver.dashboard');
    Route::get('/deliveries/{delivery}', [App\Http\Controllers\DeliveryController::class, 'show'])->name('deliveries.show');
    Route::patch('/deliveries/{delivery}/status', [App\Http\Controllers\DeliveryController::class, 'updateDriverStatus'])->name('deliveries.update-status');
    Route::post('/deliveries/{delivery}/collection', [App\Http\Controllers\DeliveryController::class, 'confirmCollection'])->name('deliveries.confirm-collection');
});

// ── User Profile (Shared) ──
Route::middleware('auth')->group(function () {
    Route::resource('orders', \App\Http\Controllers\OrderController::class);
    Route::get('/orders/{order}/invoice', [\App\Http\Controllers\OrderController::class, 'invoice'])->name('orders.invoice');
    
    // Stripe Payments
    Route::post('/orders/{order}/pay/stripe', [StripeCheckoutController::class, 'checkout'])->name('orders.pay.stripe');
    Route::get('/orders/{order}/pay/stripe/success', [StripeCheckoutController::class, 'success'])->name('orders.pay.stripe.success');
    Route::get('/orders/{order}/pay/stripe/cancel', [StripeCheckoutController::class, 'cancel'])->name('orders.pay.stripe.cancel');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Live Tracking Data
    Route::get('/deliveries/{order}/tracking-data', [\App\Http\Controllers\DeliveryController::class, 'trackingData'])->name('deliveries.tracking-data');
});


require __DIR__.'/auth.php';