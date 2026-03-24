<?php // tests/Feature/Flows/ReturnLifecycleTest.php

use App\Events\ReturnApproved;
use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\ReturnRequest;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\ReturnService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    collect(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer', 'driver', 'retail_customer'])
        ->each(fn($role) => Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']));
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
});

it('completes full return from submission to stock restoration', function () {
    Event::fake([ReturnApproved::class]);

    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 100.00]);
    $inv     = Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 90,
        'quantity_available' => 90,
        'quantity_reserved'  => 0,
    ]);

    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));
    $manager  = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $manager->assignRole('rdc_manager');

    $order = Order::factory()->create([
        'user_id'       => $customer->id,
        'rdc_center_id' => $rdc->id,
        'status'        => 'delivered',
    ]);
    $orderItem = OrderItem::factory()->create([
        'order_id'   => $order->id,
        'product_id' => $product->id,
        'quantity'   => 10,
        'unit_price' => 100,
        'line_total' => 1000,
    ]);

    $vehicle = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
    $driver  = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $route   = DeliveryRoute::factory()->create([
        'rdc_center_id' => $rdc->id,
        'driver_id'     => $driver->id,
        'vehicle_id'    => $vehicle->id,
        'status'        => 'completed',
    ]);
    Delivery::factory()->create([
        'order_id'          => $order->id,
        'driver_id'         => $driver->id,
        'delivery_route_id' => $route->id,
        'status'            => 'delivered',
        'delivered_at'      => now()->subDays(3),
    ]);

    $response = $this->actingAs($customer, 'sanctum')
        ->postJson("/api/v1/orders/{$order->id}/returns", [
            'reason' => 'Product damaged on arrival',
            'items'  => [['order_item_id' => $orderItem->id, 'quantity' => 5, 'condition' => 'good']],
        ]);
    $response->assertStatus(201);
    $returnId = $response->json('data.id');

    $returnRequest = ReturnRequest::find($returnId);
    expect($returnRequest->status)->toBe('pending');

    $returnService  = app(ReturnService::class);
    $reviewedReturn = $returnService->reviewReturn($returnRequest, $manager, 'approved');

    expect($reviewedReturn->status)->toBe('approved');
    $inv->refresh();
    expect($inv->quantity_on_hand)->toBe(95);

    Event::assertDispatched(ReturnApproved::class);
});

it('damaged return items are NOT restored to inventory', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 100.00]);
    $inv     = Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 90,
        'quantity_available' => 90,
        'quantity_reserved'  => 0,
    ]);

    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));
    $manager  = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $manager->assignRole('rdc_manager');

    $order = Order::factory()->create(['user_id' => $customer->id, 'rdc_center_id' => $rdc->id, 'status' => 'delivered']);
    $orderItem = OrderItem::factory()->create([
        'order_id' => $order->id, 'product_id' => $product->id,
        'quantity' => 10, 'unit_price' => 100, 'line_total' => 1000,
    ]);
    $vehicle = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
    $driver  = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $route   = DeliveryRoute::factory()->create(['rdc_center_id' => $rdc->id, 'driver_id' => $driver->id, 'vehicle_id' => $vehicle->id]);
    Delivery::factory()->create([
        'order_id' => $order->id, 'driver_id' => $driver->id,
        'delivery_route_id' => $route->id, 'status' => 'delivered', 'delivered_at' => now()->subDays(2),
    ]);

    $returnService = app(ReturnService::class);
    $returnRequest = $returnService->submitReturn($order, $customer, [
        'reason' => 'Damaged item',
        'items'  => [['order_item_id' => $orderItem->id, 'quantity' => 5, 'condition' => 'damaged']],
    ]);

    $movementCountBefore = InventoryMovement::count();
    $reviewedReturn = $returnService->reviewReturn($returnRequest, $manager, 'approved');

    expect($reviewedReturn->status)->toBe('approved');
    $inv->refresh();
    expect($inv->quantity_on_hand)->toBe(90);

    expect(InventoryMovement::count())->toBe($movementCountBefore);
});

it('return is rejected when outside 7-day window', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 100.00]);
    Inventory::factory()->create([
        'rdc_center_id' => $rdc->id, 'product_id' => $product->id,
        'quantity_on_hand' => 90, 'quantity_available' => 90, 'quantity_reserved' => 0,
    ]);

    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));

    $order = Order::factory()->create(['user_id' => $customer->id, 'rdc_center_id' => $rdc->id, 'status' => 'delivered']);
    $orderItem = OrderItem::factory()->create([
        'order_id' => $order->id, 'product_id' => $product->id,
        'quantity' => 10, 'unit_price' => 100, 'line_total' => 1000,
    ]);
    $vehicle = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
    $driver  = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $route   = DeliveryRoute::factory()->create(['rdc_center_id' => $rdc->id, 'driver_id' => $driver->id, 'vehicle_id' => $vehicle->id]);
    Delivery::factory()->create([
        'order_id' => $order->id, 'driver_id' => $driver->id,
        'delivery_route_id' => $route->id, 'status' => 'delivered',
        'delivered_at' => now()->subDays(8),
    ]);

    $response = $this->actingAs($customer, 'sanctum')
        ->postJson("/api/v1/orders/{$order->id}/returns", [
            'reason' => 'Change of mind',
            'items'  => [['order_item_id' => $orderItem->id, 'quantity' => 5, 'condition' => 'good']],
        ]);

    $response->assertStatus(422);
    $this->assertDatabaseMissing('return_requests', ['order_id' => $order->id]);
});
