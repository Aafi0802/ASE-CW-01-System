<?php // tests/Feature/Api/ProductApiTest.php

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;
use App\Models\RdcCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    $this->roleCustomer = Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
    
    $this->rdc = RdcCenter::factory()->create();
    $this->user = User::factory()->create(['rdc_center_id' => $this->rdc->id]);
    $this->user->assignRole($this->roleCustomer);
});

it('returns paginated product list for authenticated customer', function () {
    Product::factory()->count(20)->create(['is_active' => true]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/products');

    $response->assertStatus(200)
        ->assertJsonStructure(['data', 'links', 'meta'])
        ->assertJsonCount(15, 'data');
});

it('filters products by category', function () {
    $category = Category::factory()->create();
    Product::factory()->create(['category_id' => $category->id, 'is_active' => true]);
    Product::factory()->create(['is_active' => true]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/products?category={$category->id}");

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

it('filters products by search term', function () {
    Product::factory()->create(['name' => 'Apple iPhone', 'is_active' => true]);
    Product::factory()->create(['name' => 'Samsung Galaxy', 'is_active' => true]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/products?search=iPhone');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Apple iPhone');
});

it('returns single product with stock level', function () {
    $product = Product::factory()->create(['is_active' => true]);
    Inventory::factory()->create([
        'product_id' => $product->id,
        'rdc_center_id' => $this->rdc->id,
        'quantity_available' => 50
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/products/{$product->id}");

    $response->assertStatus(200)
        ->assertJsonPath('data.name', $product->name)
        ->assertJsonPath('data.stock_available', 50);
});

it('returns 404 for non-existent product', function () {
    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/products/9999');

    $response->assertStatus(404);
});
