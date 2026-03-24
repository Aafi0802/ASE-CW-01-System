<?php // tests/Unit/Services/DeliveryServiceTest.php

use App\Events\DeliveryRouteCreated;
use App\Events\OrderDelivered;
use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\DeliveryService;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    $this->service = app(DeliveryService::class);
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'driver', 'guard_name' => 'sanctum']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'logistics_officer', 'guard_name' => 'web']);
});

it('creates a delivery route with stops', function () {
    Event::fake([DeliveryRouteCreated::class]);

    $rdc     = RdcCenter::factory()->create();
    $driver  = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $driver->roles()->attach(
        \Spatie\Permission\Models\Role::where('name', 'driver')->where('guard_name', 'sanctum')->first()
    );
    $vehicle  = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
    $product  = Product::factory()->create(['price' => 200.00]);
    $creator  = User::factory()->create(['rdc_center_id' => $rdc->id]);

    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 70,
        'quantity_reserved'  => 30,
        'reorder_level'      => 5,
    ]);

    $order = Order::factory()->create([
        'rdc_center_id' => $rdc->id,
        'status'        => 'confirmed',
    ]);
    $order->orderItems()->create([
        'product_id' => $product->id,
        'quantity'   => 5,
        'unit_price' => 200.00,
        'line_total'  => 1000.00,
    ]);

    $route = $this->service->createRoute([
        'rdc_center_id'  => $rdc->id,
        'driver_id'      => $driver->id,
        'vehicle_id'     => $vehicle->id,
        'scheduled_date' => now()->toDateString(),
        'order_ids'      => [$order->id],
    ], $creator);

    expect($route)->toBeInstanceOf(DeliveryRoute::class)
        ->and($route->deliveries)->toHaveCount(1);

    $order->refresh();
    expect($order->status)->toBe('dispatched');

    Event::assertDispatched(DeliveryRouteCreated::class);
});

it('updates delivery status to delivered and fires event', function () {
    Event::fake([OrderDelivered::class]);

    $rdc    = RdcCenter::factory()->create();
    $order  = Order::factory()->create(['rdc_center_id' => $rdc->id, 'status' => 'dispatched']);
    $route  = DeliveryRoute::factory()->create(['rdc_center_id' => $rdc->id, 'status' => 'in_transit']);
    $delivery = Delivery::factory()->create([
        'order_id'          => $order->id,
        'delivery_route_id' => $route->id,
        'status'            => 'in_transit',
        'stop_sequence'     => 1,
    ]);

    $updated = $this->service->updateDeliveryStatus($delivery, 'delivered', [
        'proof_of_delivery_path' => '/proofs/sig.jpg',
    ]);

    expect($updated->status)->toBe('delivered');
    $order->refresh();
    expect($order->status)->toBe('delivered');

    Event::assertDispatched(OrderDelivered::class);
});

it('updates GPS coordinates on a delivery', function () {
    $delivery = Delivery::factory()->create(['status' => 'in_transit', 'stop_sequence' => 1]);

    $this->service->updateGps($delivery, 6.9271, 79.8612);

    $delivery->refresh();
    expect((float) $delivery->gps_lat)->toBe(6.9271)
        ->and((float) $delivery->gps_lng)->toBe(79.8612);
});
