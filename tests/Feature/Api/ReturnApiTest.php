<?php // tests/Feature/Api/ReturnApiTest.php

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ReturnRequest;
use App\Models\User;
use App\Models\Delivery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    
    // Roles for both guards
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'rdc_manager', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'rdc_clerk', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'logistics_officer', 'guard_name' => 'web']);

    $this->user = User::factory()->create();
    $this->user->assignRole(Role::findByName('retail_customer', 'sanctum'));
});

it('customer can submit a return for a delivered order', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id, 'status' => 'delivered']);
    $item = OrderItem::factory()->create(['order_id' => $order->id]);
    
    Delivery::factory()->create([
        'order_id' => $order->id,
        'status'   => 'delivered',
        'delivered_at' => now()->subDays(1)
    ]);

    $data = [
        'reason' => 'Damaged upon arrival',
        'items' => [
            [
                'order_item_id' => $item->id,
                'quantity'      => 1,
                'condition'     => 'damaged'
            ]
        ]
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/orders/{$order->id}/returns", $data);

    $response->assertStatus(201)
        ->assertJsonPath('data.status', 'pending');
});

it('returns 422 when return window has expired', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id, 'status' => 'delivered']);
    $item = OrderItem::factory()->create(['order_id' => $order->id]);
    
    Delivery::factory()->create([
        'order_id' => $order->id,
        'status'   => 'delivered',
        'delivered_at' => now()->subDays(30)
    ]);

    $data = [
        'reason' => 'Changed my mind',
        'items' => [
            [
                'order_item_id' => $item->id,
                'quantity'      => 1,
                'condition'     => 'good'
            ]
        ]
    ];

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/orders/{$order->id}/returns", $data);

    $response->assertStatus(422)
        ->assertJsonPath('message', 'Return window of 7 days has expired.');
});

it('customer can view their return requests', function () {
    ReturnRequest::factory()->create(['user_id' => $this->user->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/returns');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});
