<?php // tests/Unit/Services/OrderServiceTest.php

use App\Events\OrderCancelled;
use App\Events\OrderPlaced;
use App\Exceptions\InsufficientStockException;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use App\Services\InventoryService;
use App\Services\OrderService;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    $this->service = app(OrderService::class);
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
});

it('places an order and reserves stock', function () {
    Event::fake([OrderPlaced::class]);

    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 500.00]);
    $customer = User::factory()->create();
    $customer->roles()->attach(
        \Spatie\Permission\Models\Role::where('name', 'retail_customer')->where('guard_name', 'sanctum')->first()
    );
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
        'reorder_level'      => 5,
    ]);

    $order = $this->service->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => '123 Test Street',
        'items'            => [
            ['product_id' => $product->id, 'quantity' => 5],
        ],
    ]);

    expect($order)->toBeInstanceOf(Order::class)
        ->and($order->status)->toBe('pending')
        ->and($order->orderItems)->toHaveCount(1);

    Event::assertDispatched(OrderPlaced::class);
});

it('throws InsufficientStockException when stock is unavailable', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 500.00]);
    $customer = User::factory()->create();
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 2,
        'quantity_available' => 2,
        'quantity_reserved'  => 0,
        'reorder_level'      => 1,
    ]);

    expect(fn() => $this->service->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => '123 Test Street',
        'items'            => [
            ['product_id' => $product->id, 'quantity' => 10],
        ],
    ]))->toThrow(InsufficientStockException::class);
});

it('cancels a pending order and releases reserved stock', function () {
    Event::fake([OrderCancelled::class]);

    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 500.00]);
    $customer = User::factory()->create();
    $inv = Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 90,
        'quantity_reserved'  => 10,
        'reorder_level'      => 5,
    ]);

    $order = Order::factory()->create([
        'user_id'       => $customer->id,
        'rdc_center_id' => $rdc->id,
        'status'        => 'pending',
    ]);
    $order->orderItems()->create([
        'product_id' => $product->id,
        'quantity'   => 10,
        'unit_price' => 500.00,
        'line_total'  => 5000.00,
    ]);

    $this->service->cancelOrder($order, $customer);

    $inv->refresh();
    expect($inv->quantity_available)->toBe(100)
        ->and($inv->quantity_reserved)->toBe(0);

    Event::assertDispatched(OrderCancelled::class);
});

it('generates correct order_number format', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 200.00]);
    $customer = User::factory()->create();
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_available' => 50,
        'quantity_on_hand'   => 50,
        'quantity_reserved'  => 0,
        'reorder_level'      => 5,
    ]);

    $order = $this->service->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => '456 Lane',
        'items'            => [['product_id' => $product->id, 'quantity' => 1]],
    ]);

    expect($order->order_number)->toMatch('/^ORD-\d{8}-\d{6}$/');
});
