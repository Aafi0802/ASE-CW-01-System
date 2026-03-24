<?php // tests/Unit/Services/InventoryServiceTest.php

use App\Exceptions\InsufficientStockException;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Services\InventoryService;

beforeEach(function () {
    $this->service = app(InventoryService::class);
});

it('reserves stock and decrements quantity_available', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 100, 'cost_price' => 60]);
    $inv     = Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
        'reorder_level'      => 10,
    ]);

    $this->service->reserveStock($rdc->id, $product->id, 20);

    $inv->refresh();
    expect($inv->quantity_available)->toBe(80)
        ->and($inv->quantity_reserved)->toBe(20);
});

it('throws when reserving more than available', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create();
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 5,
        'quantity_available' => 5,
        'quantity_reserved'  => 0,
        'reorder_level'      => 2,
    ]);

    expect(fn() => $this->service->reserveStock($rdc->id, $product->id, 10))
        ->toThrow(InsufficientStockException::class);
});

it('commits stock and records inventory movement', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create();
    $inv     = Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 80,
        'quantity_reserved'  => 20,
        'reorder_level'      => 10,
    ]);

    $user    = \App\Models\User::factory()->create();
    $this->service->commitStock($rdc->id, $product->id, 20, 'order', 1, $user->id);

    $inv->refresh();
    expect($inv->quantity_on_hand)->toBe(80)
        ->and($inv->quantity_reserved)->toBe(0);

    $this->assertDatabaseHas('inventory_movements', [
        'rdc_center_id' => $rdc->id,
        'product_id'    => $product->id,
        'type'          => 'sale',
        'quantity'      => -20,
    ]);
});

it('returns low stock alerts correctly', function () {
    $rdc      = RdcCenter::factory()->create();
    $product1 = Product::factory()->create();
    $product2 = Product::factory()->create();

    // Low stock
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product1->id,
        'quantity_available' => 5,
        'reorder_level'      => 10,
        'quantity_on_hand'   => 5,
        'quantity_reserved'  => 0,
    ]);
    // OK stock
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product2->id,
        'quantity_available' => 50,
        'reorder_level'      => 10,
        'quantity_on_hand'   => 50,
        'quantity_reserved'  => 0,
    ]);

    $alerts = $this->service->getLowStockAlerts($rdc->id);

    expect($alerts)->toHaveCount(1)
        ->and($alerts->first()->product_id)->toBe($product1->id);
});
