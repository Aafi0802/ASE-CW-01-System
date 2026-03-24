<?php // tests/Feature/Api/ApiContractTest.php

use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    collect(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer', 'driver', 'retail_customer'])
        ->each(fn($role) => Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']));
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
});

it('product index response has correct structure', function () {
    $rdc      = RdcCenter::factory()->create();
    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));

    $product = Product::factory()->create(['is_active' => true]);
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_available' => 50,
    ]);

    $this->actingAs($customer, 'sanctum')
        ->getJson('/api/v1/products')
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [['id', 'name', 'sku', 'unit_price', 'category', 'stock_available']],
            'links',
            'meta',
        ]);
});

it('order show response has correct structure', function () {
    $rdc      = RdcCenter::factory()->create();
    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));
    $order    = Order::factory()->create(['user_id' => $customer->id, 'rdc_center_id' => $rdc->id]);

    $response = $this->actingAs($customer, 'sanctum')
        ->getJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'data' => ['id', 'order_number', 'status', 'total_amount', 'items', 'rdc_center', 'created_at'],
        ]);
});

it('notification index response has correct structure', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));
    Notification::factory()->create(['user_id' => $customer->id]);

    $this->actingAs($customer, 'sanctum')
        ->getJson('/api/v1/notifications')
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [['id', 'type', 'title', 'message', 'is_read', 'created_at']],
            'links',
            'meta',
        ]);
});

it('unread notifications response includes unread_count meta', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));
    Notification::factory()->count(3)->create(['user_id' => $customer->id, 'is_read' => false]);

    $this->actingAs($customer, 'sanctum')
        ->getJson('/api/v1/notifications/unread')
        ->assertStatus(200)
        ->assertJsonStructure([
            'data',
            'meta' => ['unread_count'],
        ]);
});

it('error responses have consistent structure', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));

    // 422 — invalid order payload
    $this->actingAs($customer, 'sanctum')
        ->postJson('/api/v1/orders', [])
        ->assertStatus(422)
        ->assertJsonStructure(['message', 'errors']);

    // 404 — non-existent order
    $this->actingAs($customer, 'sanctum')
        ->getJson('/api/v1/orders/999999')
        ->assertStatus(404)
        ->assertJsonStructure(['message']);
});

it('invoice download returns PDF content type', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));
    $rdc     = RdcCenter::factory()->create();
    $order   = Order::factory()->create(['user_id' => $customer->id, 'rdc_center_id' => $rdc->id]);
    $invoice = Invoice::factory()->create(['order_id' => $order->id, 'user_id' => $customer->id]);

    $response = $this->actingAs($customer, 'sanctum')
        ->get("/api/v1/invoices/{$invoice->id}/download");

    // The download endpoint should either return PDF (200) or be authorised (not 401/403)
    $response->assertStatus(200);
    $contentType = $response->headers->get('Content-Type');
    expect($contentType)->not->toBeNull();
    expect(str_contains($contentType, 'pdf') || str_contains($contentType, 'octet-stream'))->toBeTrue();
});
