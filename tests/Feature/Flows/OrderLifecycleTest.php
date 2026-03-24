<?php // tests/Feature/Flows/OrderLifecycleTest.php

use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\DeliveryService;
use App\Services\InvoiceService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    collect(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer', 'driver', 'retail_customer'])
        ->each(fn($role) => Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']));
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
    Role::firstOrCreate(['name' => 'driver', 'guard_name' => 'sanctum']);
});

it('completes full order lifecycle from placement to delivery', function () {
    $rdc      = RdcCenter::factory()->create();
    $customer = User::factory()->create(['rdc_center_id' => null]);
    $customer->assignRole('retail_customer');
    $clerk    = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $clerk->assignRole('rdc_clerk');
    $logisticsOfficer = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $logisticsOfficer->assignRole('logistics_officer');
    $driver = User::factory()->create(['rdc_center_id' => $rdc->id]);

    $product = Product::factory()->create(['price' => 100.00]);
    $inventory = Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
    ]);

    $orderService    = app(OrderService::class);
    $invoiceService  = app(InvoiceService::class);
    $deliveryService = app(DeliveryService::class);
    $paymentService  = app(PaymentService::class);

    // Step 1: Customer places order
    $order = $orderService->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => '123 Test St',
        'items'            => [['product_id' => $product->id, 'quantity' => 10]],
    ]);
    expect($order->status)->toBe('pending');
    $inventory->refresh();
    expect($inventory->quantity_available)->toBe(90);
    expect($inventory->quantity_reserved)->toBe(10);

    // Step 2: Clerk confirms order → invoice auto-generated
    $orderService->confirmOrder($order, $clerk);
    $order->refresh();
    expect($order->status)->toBe('confirmed');
    $invoice = $invoiceService->generateInvoice($order);
    expect($invoice)->not->toBeNull();

    // Step 3: Logistics creates delivery route (dispatches)
    $vehicle = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
    $route = $deliveryService->createRoute([
        'rdc_center_id'  => $rdc->id,
        'driver_id'      => $driver->id,
        'vehicle_id'     => $vehicle->id,
        'scheduled_date' => now()->toDateString(),
        'order_ids'      => [$order->id],
    ], $logisticsOfficer);

    expect($route->deliveries)->toHaveCount(1);
    $order->refresh();
    expect($order->status)->toBe('dispatched');
    $inventory->refresh();
    expect($inventory->quantity_on_hand)->toBe(90);
    expect($inventory->quantity_reserved)->toBe(0);

    // Step 4: Driver marks delivery as delivered
    $delivery = $route->deliveries->first();
    $deliveryService->updateDeliveryStatus($delivery, 'delivered');
    $order->refresh();
    expect($order->status)->toBe('delivered');
    $delivery->refresh();
    expect($delivery->delivered_at)->not->toBeNull();

    // Step 5: Customer pays invoice
    $invoice->refresh();
    $paymentService->recordPayment($invoice, [
        'method' => 'online_gateway',
        'amount' => $invoice->total_amount,
    ]);
    $invoice->refresh();
    expect($invoice->status)->toBe('paid');
    $this->assertDatabaseHas('payments', ['invoice_id' => $invoice->id, 'status' => 'completed']);
});

it('order placement fails gracefully when stock is insufficient', function () {
    $rdc      = RdcCenter::factory()->create();
    $customer = User::factory()->create();
    $customer->assignRole('retail_customer');
    $product  = Product::factory()->create(['price' => 50.00]);
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 5,
        'quantity_available' => 5,
        'quantity_reserved'  => 0,
    ]);

    $response = $this->actingAs($customer, 'sanctum')
        ->postJson('/api/v1/orders', [
            'rdc_center_id'    => $rdc->id,
            'delivery_address' => '123 Test St',
            'items'            => [['product_id' => $product->id, 'quantity' => 10]],
        ]);

    $response->assertStatus(422);
    $this->assertDatabaseMissing('orders', ['user_id' => $customer->id]);

    $inv = Inventory::where('product_id', $product->id)->first();
    expect($inv->quantity_available)->toBe(5);
    expect($inv->quantity_reserved)->toBe(0);
});

it('cancelling order releases reserved stock correctly', function () {
    $rdc      = RdcCenter::factory()->create();
    $customer = User::factory()->create();
    $customer->assignRole('retail_customer');
    $product  = Product::factory()->create(['price' => 100.00]);
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
    ]);

    $orderService = app(OrderService::class);
    $order = $orderService->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => 'Test',
        'items'            => [['product_id' => $product->id, 'quantity' => 10]],
    ]);

    $inv = Inventory::where('product_id', $product->id)->first();
    expect($inv->quantity_available)->toBe(90);
    expect($inv->quantity_reserved)->toBe(10);

    $orderService->cancelOrder($order, $customer);

    $inv->refresh();
    expect($inv->quantity_available)->toBe(100);
    expect($inv->quantity_reserved)->toBe(0);
    expect($order->fresh()->status)->toBe('cancelled');
});
