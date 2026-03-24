<?php // tests/Feature/Commands/CommandIntegrationTest.php

use App\Models\AuditLog;
use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    collect(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer', 'driver', 'retail_customer'])
        ->each(fn($role) => Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']));
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);

    $systemUser = User::factory()->create(['email' => 'system@isdn.lk']);
    $systemUser->assignRole('hq_admin');
});

it('full abandoned order flow: create then age then cancel then inventory restored', function () {
    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create(['price' => 100.00]);
    $inv     = Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'product_id'         => $product->id,
        'quantity_on_hand'   => 100,
        'quantity_available' => 100,
        'quantity_reserved'  => 0,
    ]);
    $customer = User::factory()->create();
    $customer->assignRole('retail_customer');

    $order = app(OrderService::class)->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => 'Test Address',
        'items'            => [['product_id' => $product->id, 'quantity' => 10]],
    ]);

    // Age the order beyond the threshold
    Order::where('id', $order->id)->update(['created_at' => now()->subHours(25)]);

    Artisan::call('orders:cancel-abandoned --hours=24');

    expect($order->fresh()->status)->toBe('cancelled');
    $inv->refresh();
    expect($inv->quantity_available)->toBe(100);
    expect($inv->quantity_reserved)->toBe(0);
});

it('inventory sync detects and fixes real discrepancy', function () {
    $rdc  = RdcCenter::factory()->create();
    $inv  = Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id,
        'quantity_on_hand'   => 100,
        'quantity_reserved'  => 10,
        'quantity_available' => 999, // Deliberately corrupt
    ]);

    // Run without --fix to detect
    Artisan::call('inventory:sync');
    $output = Artisan::output();
    expect($output)->toContain('discrepancy');

    // Run with --fix to correct
    Artisan::call('inventory:sync --fix');

    $inv->refresh();
    expect($inv->quantity_available)->toBe(90); // 100 - 10 = 90

    $this->assertDatabaseHas('inventory_movements', [
        'type'  => 'adjustment',
        'notes' => 'System sync correction',
    ]);
});

it('delivery timeout command marks stale deliveries failed', function () {
    $rdc    = RdcCenter::factory()->create();
    $driver = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $driver->assignRole('driver');
    $vehicle  = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
    $route    = DeliveryRoute::factory()->create([
        'rdc_center_id' => $rdc->id,
        'driver_id'     => $driver->id,
        'vehicle_id'    => $vehicle->id,
        'status'        => 'in_transit',
    ]);
    $order    = Order::factory()->create(['rdc_center_id' => $rdc->id, 'status' => 'dispatched']);
    $delivery = Delivery::factory()->create([
        'order_id'          => $order->id,
        'driver_id'         => $driver->id,
        'delivery_route_id' => $route->id,
        'status'            => 'in_transit',
    ]);
    Delivery::where('id', $delivery->id)->update(['updated_at' => now()->subHours(73)]);

    Artisan::call('deliveries:process-timeouts --hours=72');

    expect($delivery->fresh()->status)->toBe('failed');
    expect($order->fresh()->status)->toBe('pending');
});

it('daily sales report command outputs correct revenue', function () {
    $rdc = RdcCenter::factory()->create();

    // Seed 5 delivered orders from yesterday, each with known total
    Order::factory()->count(5)->create([
        'rdc_center_id' => $rdc->id,
        'status'        => 'delivered',
        'total_amount'  => 1000.00,
        'created_at'    => now()->subDay(),
    ]);

    $yesterday = now()->subDay()->toDateString();
    Artisan::call("reports:daily-sales --date={$yesterday}");
    $output = Artisan::output();

    // 5 orders × 1000.00 = 5000.00
    expect($output)->toContain('5,000');
});

it('audit prune removes old records and logs the action', function () {
    // 10 old audit logs (91 days)
    collect(range(1, 10))->each(function () {
        AuditLog::create([
            'event'          => 'old_event',
            'auditable_type' => User::class,
            'auditable_id'   => 1,
            'new_values'     => [],
            'created_at'     => now()->subDays(91),
        ]);
    });

    // 5 recent audit logs
    collect(range(1, 5))->each(function () {
        AuditLog::create([
            'event'          => 'recent_event',
            'auditable_type' => User::class,
            'auditable_id'   => 1,
            'new_values'     => [],
        ]);
    });

    expect(AuditLog::count())->toBe(15);

    Artisan::call('audit:prune --days=90');

    // 5 recent + 1 new prune log = 6
    expect(AuditLog::count())->toBe(6);
    $this->assertDatabaseHas('audit_logs', ['event' => 'audit_log_pruned']);
    $this->assertDatabaseMissing('audit_logs', ['event' => 'old_event']);
});
