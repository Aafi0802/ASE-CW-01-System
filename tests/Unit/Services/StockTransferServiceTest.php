<?php // tests/Unit/Services/StockTransferServiceTest.php

use App\Events\StockTransferCompleted;
use App\Events\StockTransferRequested;
use App\Exceptions\InsufficientStockException;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\StockTransfer;
use App\Models\User;
use App\Services\StockTransferService;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    $this->service = app(StockTransferService::class);
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'rdc_manager', 'guard_name' => 'web']);
});

it('creates a transfer request with items', function () {
    Event::fake([StockTransferRequested::class]);

    $rdcA    = RdcCenter::factory()->create();
    $rdcB    = RdcCenter::factory()->create();
    $product = Product::factory()->create();
    $manager = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $manager->assignRole('rdc_manager');

    $transfer = $this->service->requestTransfer($manager, [
        'from_rdc_id' => $rdcA->id,
        'to_rdc_id'   => $rdcB->id,
        'notes'       => 'Monthly replenishment',
        'items'       => [
            ['product_id' => $product->id, 'quantity_requested' => 50],
        ],
    ]);

    expect($transfer)->toBeInstanceOf(StockTransfer::class)
        ->and($transfer->status)->toBe('pending')
        ->and($transfer->items)->toHaveCount(1);

    Event::assertDispatched(StockTransferRequested::class);
});

it('approves a transfer and validates source stock', function () {
    $rdcA    = RdcCenter::factory()->create();
    $rdcB    = RdcCenter::factory()->create();
    $product = Product::factory()->create();
    $manager = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $manager->assignRole('rdc_manager');

    Inventory::factory()->create([
        'rdc_center_id'      => $rdcA->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
        'reorder_level'      => 10,
    ]);

    $transfer = $this->service->requestTransfer($manager, [
        'from_rdc_id' => $rdcA->id,
        'to_rdc_id'   => $rdcB->id,
        'notes'       => '',
        'items'       => [['product_id' => $product->id, 'quantity_requested' => 30]],
    ]);

    $approved = $this->service->approveTransfer($transfer, $manager);
    expect($approved->status)->toBe('approved');
});

it('dispatches transfer and commits stock from source RDC', function () {
    $rdcA    = RdcCenter::factory()->create();
    $rdcB    = RdcCenter::factory()->create();
    $product = Product::factory()->create();
    $manager = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $manager->assignRole('rdc_manager');

    $inv = Inventory::factory()->create([
        'rdc_center_id'      => $rdcA->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 60,
        'quantity_reserved'  => 40,
        'reorder_level'      => 10,
    ]);

    $transfer = StockTransfer::factory()->create([
        'from_rdc_id' => $rdcA->id,
        'to_rdc_id'   => $rdcB->id,
        'status'      => 'approved',
        'requested_by' => $manager->id,
    ]);
    $transfer->items()->create([
        'product_id'         => $product->id,
        'quantity_requested' => 40,
        'quantity_sent'      => 0,
        'quantity_received'  => 0,
    ]);

    $dispatched = $this->service->dispatchTransfer($transfer, $manager);

    expect($dispatched->status)->toBe('in_transit');
    $inv->refresh();
    expect($inv->quantity_on_hand)->toBe(60);
});

it('receives transfer and adds stock to destination RDC', function () {
    Event::fake([StockTransferCompleted::class]);

    $rdcA    = RdcCenter::factory()->create();
    $rdcB    = RdcCenter::factory()->create();
    $product = Product::factory()->create();
    $manager = User::factory()->create(['rdc_center_id' => $rdcB->id]);
    $manager->assignRole('rdc_manager');

    $invB = Inventory::factory()->create([
        'rdc_center_id'      => $rdcB->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 10,
        'quantity_available' => 10,
        'quantity_reserved'  => 0,
        'reorder_level'      => 5,
    ]);

    $transfer = StockTransfer::factory()->create([
        'from_rdc_id'   => $rdcA->id,
        'to_rdc_id'     => $rdcB->id,
        'status'        => 'in_transit',
        'requested_by'  => $manager->id,
        'dispatched_at' => now(),
    ]);
    $transfer->items()->create([
        'product_id'         => $product->id,
        'quantity_requested' => 30,
        'quantity_sent'      => 30,
        'quantity_received'  => 0,
    ]);

    $received = $this->service->receiveTransfer($transfer, $manager);

    expect($received->status)->toBe('completed');
    $invB->refresh();
    expect($invB->quantity_on_hand)->toBe(40);

    Event::assertDispatched(StockTransferCompleted::class);
});
