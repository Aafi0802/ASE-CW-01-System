<?php // tests/Feature/Security/IdorTest.php

use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\StockTransfer;
use App\Models\User;
use App\Models\Vehicle;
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

it('customer cannot view another customers order via API', function () {
    $rdc       = RdcCenter::factory()->create();
    $customerA = User::factory()->create();
    $customerA->assignRole(Role::findByName('retail_customer', 'sanctum'));
    $customerB = User::factory()->create();
    $customerB->assignRole(Role::findByName('retail_customer', 'sanctum'));

    $orderA = Order::factory()->create(['user_id' => $customerA->id, 'rdc_center_id' => $rdc->id]);

    $this->actingAs($customerB, 'sanctum')
        ->getJson("/api/v1/orders/{$orderA->id}")
        ->assertStatus(403);
});

it('customer cannot cancel another customers order', function () {
    $rdc       = RdcCenter::factory()->create();
    $customerA = User::factory()->create();
    $customerA->assignRole(Role::findByName('retail_customer', 'sanctum'));
    $customerB = User::factory()->create();
    $customerB->assignRole(Role::findByName('retail_customer', 'sanctum'));

    $orderA = Order::factory()->create(['user_id' => $customerA->id, 'rdc_center_id' => $rdc->id, 'status' => 'pending']);

    $this->actingAs($customerB, 'sanctum')
        ->patchJson("/api/v1/orders/{$orderA->id}/cancel")
        ->assertStatus(403);
});

it('customer cannot view another customers invoice', function () {
    $rdc       = RdcCenter::factory()->create();
    $customerA = User::factory()->create();
    $customerA->assignRole(Role::findByName('retail_customer', 'sanctum'));
    $customerB = User::factory()->create();
    $customerB->assignRole(Role::findByName('retail_customer', 'sanctum'));

    $orderA   = Order::factory()->create(['user_id' => $customerA->id, 'rdc_center_id' => $rdc->id]);
    $invoiceA = Invoice::factory()->create(['order_id' => $orderA->id, 'user_id' => $customerA->id]);

    $this->actingAs($customerB, 'sanctum')
        ->getJson("/api/v1/invoices/{$invoiceA->id}")
        ->assertStatus(403);
});

it('customer cannot view another customers notifications via listing', function () {
    $customerA = User::factory()->create();
    $customerA->assignRole(Role::findByName('retail_customer', 'sanctum'));
    $customerB = User::factory()->create();
    $customerB->assignRole(Role::findByName('retail_customer', 'sanctum'));

    $notification = Notification::factory()->create(['user_id' => $customerA->id]);

    $response = $this->actingAs($customerB, 'sanctum')
        ->getJson('/api/v1/notifications');

    $response->assertStatus(200);
    $ids = collect($response->json('data'))->pluck('id')->toArray();
    expect($ids)->not->toContain($notification->id);
});

it('rdc_clerk cannot view orders from a different RDC', function () {
    $rdcA = RdcCenter::factory()->create();
    $rdcB = RdcCenter::factory()->create();

    $clerk = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $clerk->assignRole('rdc_clerk');

    $customer = User::factory()->create();
    $orderB   = Order::factory()->create(['user_id' => $customer->id, 'rdc_center_id' => $rdcB->id]);

    $this->actingAs($clerk)
        ->get("/staff/rdc/orders/{$orderB->id}")
        ->assertStatus(403);
});

it('rdc_clerk cannot adjust inventory at a different RDC', function () {
    $rdcA = RdcCenter::factory()->create();
    $rdcB = RdcCenter::factory()->create();

    $clerk = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $clerk->assignRole('rdc_clerk');

    $product = Product::factory()->create();
    $invB    = Inventory::factory()->create(['rdc_center_id' => $rdcB->id, 'product_id' => $product->id]);

    $this->actingAs($clerk)
        ->patch("/staff/rdc/inventory/{$invB->id}/adjust", ['quantity' => 10, 'reason' => 'test'])
        ->assertStatus(403);
});

it('driver cannot update another drivers delivery', function () {
    $rdc     = RdcCenter::factory()->create();
    $driverA = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $driverA->assignRole(Role::findByName('driver', 'sanctum'));
    $driverB = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $driverB->assignRole(Role::findByName('driver', 'sanctum'));

    $vehicle  = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
    $routeB   = DeliveryRoute::factory()->create(['rdc_center_id' => $rdc->id, 'driver_id' => $driverB->id, 'vehicle_id' => $vehicle->id]);
    $order    = Order::factory()->create(['rdc_center_id' => $rdc->id, 'status' => 'dispatched']);
    $delivery = Delivery::factory()->create([
        'order_id'          => $order->id,
        'driver_id'         => $driverB->id,
        'delivery_route_id' => $routeB->id,
        'status'            => 'in_transit',
    ]);

    $this->actingAs($driverA, 'sanctum')
        ->patchJson("/api/v1/driver/deliveries/{$delivery->id}/status", ['status' => 'delivered'])
        ->assertStatus(403);
});

it('rdc_manager cannot approve transfer from another RDC', function () {
    $rdcA = RdcCenter::factory()->create();
    $rdcB = RdcCenter::factory()->create();
    $rdcC = RdcCenter::factory()->create();

    $managerA   = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $managerA->assignRole('rdc_manager');
    $requesterB = User::factory()->create(['rdc_center_id' => $rdcB->id]);

    $product = Product::factory()->create();
    Inventory::factory()->create(['rdc_center_id' => $rdcB->id, 'product_id' => $product->id, 'quantity_available' => 100]);

    $transfer = StockTransfer::factory()->create([
        'from_rdc_id'  => $rdcB->id,
        'to_rdc_id'    => $rdcC->id,
        'requested_by' => $requesterB->id,
        'status'       => 'pending',
    ]);

    $this->actingAs($managerA)
        ->patch("/staff/rdc/transfers/{$transfer->id}/approve")
        ->assertStatus(403);
});
