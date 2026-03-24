<?php // tests/Feature/Api/OrderApiTest.php

use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\RdcCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    
    // Create roles for both guards
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'rdc_manager', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'rdc_clerk', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'logistics_officer', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'hq_manager', 'guard_name' => 'web']);

    $this->rdc = RdcCenter::factory()->create();
    $this->user = User::factory()->create(['rdc_center_id' => $this->rdc->id]);
    
    // Explicitly assign role for the guard being tested
    $this->user->assignRole(Role::findByName('retail_customer', 'sanctum'));
});

it('customer can place a valid order', function () {
    $product = Product::factory()->create();
    Inventory::factory()->create([
        'product_id' => $product->id,
        'rdc_center_id' => $this->rdc->id,
        'quantity_available' => 100
    ]);

    $data = [
        'rdc_center_id'    => $this->rdc->id,
        'delivery_address' => 'Test Address',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 5]
        ]
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/orders', $data);

    $response->assertStatus(201)
        ->assertJsonPath('data.status', 'pending');
});

it('returns 422 when stock is insufficient', function () {
    $product = Product::factory()->create();
    Inventory::factory()->create([
        'product_id' => $product->id,
        'rdc_center_id' => $this->rdc->id,
        'quantity_available' => 2
    ]);

    $data = [
        'rdc_center_id'    => $this->rdc->id,
        'delivery_address' => 'Test Address',
        'items' => [
            ['product_id' => $product->id, 'quantity' => 10]
        ]
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson('/api/v1/orders', $data);

    $response->assertStatus(422)
        ->assertJsonPath('product_id', $product->id);
});

it('customer can view their own orders', function () {
    Order::factory()->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/orders');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

it('customer cannot view another customers order', function () {
    $otherUser = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $otherUser->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(403);
});

it('customer can cancel a pending order', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id, 'status' => 'pending']);

    $response = $this->actingAs($this->user, 'sanctum')
        ->patchJson("/api/v1/orders/{$order->id}/cancel");

    $response->assertStatus(200)
        ->assertJsonPath('data.status', 'cancelled');
});

it('returns 403 when cancelling a delivered order', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id, 'status' => 'delivered']);

    $response = $this->actingAs($this->user, 'sanctum')
        ->patchJson("/api/v1/orders/{$order->id}/cancel");

    $response->assertStatus(403);
});
