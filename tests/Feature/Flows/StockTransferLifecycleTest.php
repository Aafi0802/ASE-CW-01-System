<?php // tests/Feature/Flows/StockTransferLifecycleTest.php

use App\Events\StockTransferRequested;
use App\Exceptions\InsufficientStockException;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\User;
use App\Services\StockTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    collect(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer', 'driver', 'retail_customer'])
        ->each(fn($role) => Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']));
});

it('completes full stock transfer from request to receipt', function () {
    Event::fake([StockTransferRequested::class]);

    $rdcA    = RdcCenter::factory()->create();
    $rdcB    = RdcCenter::factory()->create();
    $product = Product::factory()->create();

    $invA = Inventory::factory()->create([
        'rdc_center_id'      => $rdcA->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 200,
        'quantity_available' => 200,
        'quantity_reserved'  => 0,
    ]);
    $invB = Inventory::factory()->create([
        'rdc_center_id'      => $rdcB->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 10,
        'quantity_available' => 10,
        'quantity_reserved'  => 0,
    ]);

    $logisticsOfficer = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $logisticsOfficer->assignRole('logistics_officer');
    $managerA = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $managerA->assignRole('rdc_manager');
    $managerB = User::factory()->create(['rdc_center_id' => $rdcB->id]);
    $managerB->assignRole('rdc_manager');

    $service = app(StockTransferService::class);

    // 1. Request transfer
    $transfer = $service->requestTransfer($logisticsOfficer, [
        'from_rdc_id' => $rdcA->id,
        'to_rdc_id'   => $rdcB->id,
        'items'       => [['product_id' => $product->id, 'quantity_requested' => 50]],
    ]);

    expect($transfer->status)->toBe('pending');
    Event::assertDispatched(StockTransferRequested::class);

    // 2. Manager at RDC-A approves
    $transfer = $service->approveTransfer($transfer, $managerA);
    expect($transfer->status)->toBe('approved');

    // 3. Logistics dispatches
    $transfer = $service->dispatchTransfer($transfer, $logisticsOfficer);
    expect($transfer->status)->toBe('in_transit');

    $invA->refresh();
    expect($invA->quantity_on_hand)->toBe(150);
    expect($invA->quantity_reserved)->toBe(0);

    // 4. Manager at RDC-B receives
    $transfer = $service->receiveTransfer($transfer, $managerB);
    expect($transfer->status)->toBe('completed');

    $invB->refresh();
    expect($invB->quantity_on_hand)->toBe(60);
    expect($invB->quantity_available)->toBe(60);

    // 5. Assert movements for both RDCs exist
    $this->assertDatabaseHas('inventory_movements', [
        'rdc_center_id' => $rdcA->id,
        'product_id'    => $product->id,
        'type'          => 'sale', // commitStock uses 'sale' type
        'quantity'      => -50,
    ]);
    $this->assertDatabaseHas('inventory_movements', [
        'rdc_center_id' => $rdcB->id,
        'product_id'    => $product->id,
        'type'          => 'receipt',
        'quantity'      => 50,
    ]);
});

it('transfer approval fails when source RDC has insufficient stock', function () {
    $rdcA    = RdcCenter::factory()->create();
    $rdcB    = RdcCenter::factory()->create();
    $product = Product::factory()->create();

    Inventory::factory()->create([
        'rdc_center_id'      => $rdcA->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 5,
        'quantity_available' => 5,
        'quantity_reserved'  => 0,
    ]);

    $requester = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $requester->assignRole('logistics_officer');
    $managerA  = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $managerA->assignRole('rdc_manager');

    $service  = app(StockTransferService::class);
    $transfer = $service->requestTransfer($requester, [
        'from_rdc_id' => $rdcA->id,
        'to_rdc_id'   => $rdcB->id,
        'items'       => [['product_id' => $product->id, 'quantity_requested' => 50]],
    ]);

    expect(fn() => $service->approveTransfer($transfer, $managerA))
        ->toThrow(InsufficientStockException::class);

    $transfer->refresh();
    expect($transfer->status)->toBe('pending');

    $inv = Inventory::where('rdc_center_id', $rdcA->id)->first();
    expect($inv->quantity_available)->toBe(5);
});
