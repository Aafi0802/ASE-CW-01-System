<?php // tests/Feature/Security/RoleEscalationTest.php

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
    Role::firstOrCreate(['name' => 'driver', 'guard_name' => 'sanctum']);
});

it('retail_customer cannot access staff portal', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'web'));

    $this->actingAs($customer)
        ->get('/staff/rdc/dashboard')
        ->assertStatus(403);
});

it('retail_customer cannot access admin portal', function () {
    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'web'));

    $this->actingAs($customer)
        ->get('/admin/dashboard')
        ->assertStatus(403);
});

it('driver cannot access web staff portal', function () {
    $driver = User::factory()->create();
    $driver->assignRole(Role::findByName('driver', 'web'));

    $this->actingAs($driver)
        ->get('/staff/rdc/orders')
        ->assertStatus(403);
});

it('rdc_clerk cannot access admin portal', function () {
    $clerk = User::factory()->create();
    $clerk->assignRole('rdc_clerk');

    $this->actingAs($clerk)
        ->get('/admin/dashboard')
        ->assertStatus(403);
});

it('rdc_clerk cannot create or delete products', function () {
    $clerk = User::factory()->create();
    $clerk->assignRole('rdc_clerk');

    $this->actingAs($clerk)
        ->post('/admin/products', ['name' => 'Test', 'price' => 10])
        ->assertStatus(403);

    $product = Product::factory()->create();
    $this->actingAs($clerk)
        ->delete("/admin/products/{$product->id}")
        ->assertStatus(403);
});

it('logistics_officer cannot confirm or cancel orders', function () {
    $rdc     = RdcCenter::factory()->create();
    $officer = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $officer->assignRole('logistics_officer');

    $customer = User::factory()->create();
    $order    = Order::factory()->create(['status' => 'pending', 'rdc_center_id' => $rdc->id, 'user_id' => $customer->id]);

    $this->actingAs($officer)
        ->patch("/staff/rdc/orders/{$order->id}/confirm")
        ->assertStatus(403);
});

it('hq_manager cannot access user management', function () {
    $manager = User::factory()->create();
    $manager->assignRole('hq_manager');

    $this->actingAs($manager)
        ->get('/admin/users')
        ->assertStatus(403);
});

it('unauthenticated request to API returns 401', function () {
    $this->getJson('/api/v1/orders')
        ->assertStatus(401);
});

it('unauthenticated request to web portal redirects to login', function () {
    $this->get('/staff/rdc/dashboard')
        ->assertRedirect('/login');
});
