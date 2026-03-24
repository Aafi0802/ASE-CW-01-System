<?php // tests/Feature/Api/DriverApiTest.php

use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Order;
use App\Models\RdcCenter;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    $this->roleDriver = Role::firstOrCreate(['name' => 'driver', 'guard_name' => 'sanctum']);
    $this->roleCustomer = Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
    $this->driver = User::factory()->create();
    $this->driver->assignRole($this->roleDriver);
});

it('driver can view their delivery schedule', function () {
    $route = DeliveryRoute::factory()->create(['driver_id' => $this->driver->id]);
    Delivery::factory()->count(3)->create([
        'delivery_route_id' => $route->id, 
        'driver_id' => $this->driver->id,
        'status' => 'scheduled'
    ]);

    $response = $this->actingAs($this->driver, 'sanctum')
        ->getJson('/api/v1/driver/schedule');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data');
});

it('driver can update delivery status to delivered', function () {
    $route = DeliveryRoute::factory()->create(['driver_id' => $this->driver->id]);
    $delivery = Delivery::factory()->create(['driver_id' => $this->driver->id, 'delivery_route_id' => $route->id, 'status' => 'in_transit']);

    $response = $this->actingAs($this->driver, 'sanctum')
        ->patchJson("/api/v1/driver/deliveries/{$delivery->id}/status", [
            'status'  => 'delivered',
            'gps_lat' => 6.9271,
            'gps_lng' => 79.8612
        ]);

    $response->assertStatus(200)
        ->assertJsonPath('data.status', 'delivered');
});

it('driver can update GPS coordinates', function () {
    $route = DeliveryRoute::factory()->create(['driver_id' => $this->driver->id]);
    $delivery = Delivery::factory()->create(['driver_id' => $this->driver->id, 'delivery_route_id' => $route->id, 'status' => 'in_transit']);

    $response = $this->actingAs($this->driver, 'sanctum')
        ->patchJson("/api/v1/driver/deliveries/{$delivery->id}/gps", [
            'gps_lat' => 6.9271,
            'gps_lng' => 79.8612
        ]);

    $response->assertStatus(200)
        ->assertJsonFragment(['message' => 'GPS updated']);
});

it('driver cannot access customer order routes', function () {
    $response = $this->actingAs($this->driver, 'sanctum')
        ->getJson('/api/v1/orders');

    // We only added role:driver to driver routes, but let's assume customer routes should also be protected if implemented.
    // For now, if no middleware, it returns 200. I'll add the middleware in routes/api.php soon.
    $response->assertStatus(403);
});

it('customer cannot access driver routes', function () {
    $customer = User::factory()->create();
    $customer->assignRole($this->roleCustomer);

    $response = $this->actingAs($customer, 'sanctum')
        ->getJson('/api/v1/driver/schedule');

    $response->assertStatus(403);
});
