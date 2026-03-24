<?php // tests/Feature/Database/DatabaseIntegrityTest.php

use App\Exceptions\InsufficientStockException;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use App\Services\InventoryService;
use App\Services\InvoiceService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\StockTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    collect(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer', 'driver', 'retail_customer'])
        ->each(fn($role) => Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']));
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
});

it('placing an order creates correct inventory_movement records after dispatch', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 50.00]);
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
    ]);

    $customer = User::factory()->create();
    $staff    = User::factory()->create();

    $orderService = app(OrderService::class);
    $order = $orderService->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => 'Test Address',
        'items'            => [['product_id' => $product->id, 'quantity' => 10]],
    ]);

    // Commit stock (as done when delivery route is created)
    $inventoryService = app(InventoryService::class);
    $inventoryService->commitStock($rdc->id, $product->id, 10, 'App\Models\Order', $order->id, $staff->id);

    $this->assertDatabaseHas('inventory_movements', [
        'type'           => 'sale',
        'quantity'       => -10,
        'reference_type' => 'App\Models\Order',
        'reference_id'   => $order->id,
    ]);
});

it('stock transfer creates movement records for both RDCs', function () {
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
    Inventory::factory()->create([
        'rdc_center_id'      => $rdcB->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 10,
        'quantity_available' => 10,
        'quantity_reserved'  => 0,
    ]);

    $officer  = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $managerA = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $managerB = User::factory()->create(['rdc_center_id' => $rdcB->id]);

    $service  = app(StockTransferService::class);
    $transfer = $service->requestTransfer($officer, [
        'from_rdc_id' => $rdcA->id,
        'to_rdc_id'   => $rdcB->id,
        'items'       => [['product_id' => $product->id, 'quantity_requested' => 50]],
    ]);
    $transfer = $service->approveTransfer($transfer, $managerA);
    $transfer = $service->dispatchTransfer($transfer, $officer);
    $service->receiveTransfer($transfer, $managerB);

    // Source RDC-A: commitStock uses 'sale' type
    $this->assertDatabaseHas('inventory_movements', [
        'rdc_center_id' => $rdcA->id,
        'type'          => 'sale',
        'quantity'      => -50,
    ]);

    // Destination RDC-B: receiveStock uses 'receipt' type
    $this->assertDatabaseHas('inventory_movements', [
        'rdc_center_id' => $rdcB->id,
        'type'          => 'receipt',
        'quantity'      => 50,
    ]);
});

it('inventory quantities stay consistent after concurrent reservations', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 10.00]);
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 20,
        'quantity_available' => 20,
        'quantity_reserved'  => 0,
    ]);

    $customerA = User::factory()->create();
    $customerB = User::factory()->create();
    $service   = app(OrderService::class);

    $orderData = fn($customer) => [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => 'Test Address',
        'items'            => [['product_id' => $product->id, 'quantity' => 15]],
    ];

    // Place first order — should succeed
    $firstOrder = $service->placeOrder($customerA, $orderData($customerA));
    expect($firstOrder)->toBeInstanceOf(Order::class);

    // Place second order — should fail due to insufficient stock
    expect(fn() => $service->placeOrder($customerB, $orderData($customerB)))
        ->toThrow(InsufficientStockException::class);

    // Inventory should not be negative
    $inv = Inventory::where('product_id', $product->id)->first();
    expect($inv->quantity_available)->toBeGreaterThanOrEqual(0);
    expect($inv->quantity_available)->toBe(5); // 20 - 15 = 5
});

it('order_items line_total matches quantity times unit_price', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 75.50]);
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
    ]);

    $customer = User::factory()->create();
    $service  = app(OrderService::class);
    $order    = $service->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => 'Test',
        'items'            => [['product_id' => $product->id, 'quantity' => 4]],
    ]);

    foreach ($order->orderItems as $item) {
        $expected = $item->quantity * $item->unit_price;
        expect((float) $item->line_total)
            ->toBeGreaterThanOrEqual($expected - 0.01)
            ->toBeLessThanOrEqual($expected + 0.01);
    }
});

it('invoice total_amount matches order total_amount', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 200.00]);
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
    ]);

    $customer = User::factory()->create();
    $staff    = User::factory()->create();
    $service  = app(OrderService::class);
    $order    = $service->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => 'Test',
        'items'            => [['product_id' => $product->id, 'quantity' => 3]],
    ]);

    $service->confirmOrder($order, $staff);
    $invoice = app(InvoiceService::class)->generateInvoice($order->fresh());

    expect((float) $invoice->total_amount)
        ->toBeGreaterThanOrEqual((float) $order->total_amount - 0.01)
        ->toBeLessThanOrEqual((float) $order->total_amount + 0.01);
});

it('payment amount_paid updates correctly on partial payments', function () {
    $rdc     = RdcCenter::factory()->create();
    $customer = User::factory()->create();
    $order  = Order::factory()->create(['user_id' => $customer->id, 'rdc_center_id' => $rdc->id, 'total_amount' => 1000.00]);
    $invoice = Invoice::factory()->create([
        'order_id'     => $order->id,
        'user_id'      => $customer->id,
        'total_amount' => 1000.00,
        'amount_paid'  => 0,
        'status'       => 'unpaid',
    ]);

    $paymentService = app(PaymentService::class);

    // First partial payment
    $paymentService->recordPayment($invoice, ['method' => 'cash', 'amount' => 400.00]);
    $invoice->refresh();
    expect((float) $invoice->amount_paid)->toBeGreaterThanOrEqual(399.99)->toBeLessThanOrEqual(400.01);
    expect($invoice->status)->toBe('unpaid');

    // Second payment that completes the invoice
    $paymentService->recordPayment($invoice, ['method' => 'cash', 'amount' => 600.00]);
    $invoice->refresh();
    expect((float) $invoice->amount_paid)->toBeGreaterThanOrEqual(999.99)->toBeLessThanOrEqual(1000.01);
    expect($invoice->status)->toBe('paid');
});

it('soft deleted products do not appear in active product listings', function () {
    $rdc      = RdcCenter::factory()->create();
    $customer = User::factory()->create();
    $customer->assignRole(Role::findByName('retail_customer', 'sanctum'));

    $activeProducts  = Product::factory()->count(3)->create(['is_active' => true]);
    $deletedProducts = Product::factory()->count(2)->create(['is_active' => true]);
    $deletedProducts->each->delete(); // soft delete

    $response = $this->actingAs($customer, 'sanctum')
        ->getJson('/api/v1/products');

    $response->assertStatus(200);
    $returnedCount = count($response->json('data'));
    expect($returnedCount)->toBe(3);
});

it('cancelled order order_items remain in database for records', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 50.00]);
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
    ]);

    $customer = User::factory()->create();
    $actor    = User::factory()->create();
    $service  = app(OrderService::class);

    $order = $service->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => 'Test',
        'items'            => [
            ['product_id' => $product->id, 'quantity' => 2],
        ],
    ]);

    $itemIds = $order->orderItems->pluck('id');

    $service->cancelOrder($order, $actor);

    // Items still exist (no cascade delete)
    foreach ($itemIds as $id) {
        $this->assertDatabaseHas('order_items', ['id' => $id]);
    }
    expect($order->fresh()->status)->toBe('cancelled');
});
