<?php // tests/Feature/Queue/QueuedJobsTest.php

use App\Events\LowStockDetected;
use App\Events\StockTransferRequested;
use App\Listeners\GenerateRestockNotice;
use App\Listeners\NotifyRdcManagerOfTransferRequest;
use App\Listeners\NotifyRdcStaffOfNewOrder;
use App\Listeners\SendDeliveryConfirmationNotification;
use App\Listeners\SendInvoiceToCustomer;
use App\Listeners\SendOrderConfirmationNotification;
use App\Mail\InvoiceMail;
use App\Mail\LowStockAlertMail;
use App\Mail\OrderStatusUpdateMail;
use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Inventory;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\DeliveryService;
use App\Services\InvoiceService;
use App\Services\OrderService;
use App\Services\StockTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    collect(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer', 'driver', 'retail_customer'])
        ->each(fn($role) => Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']));
    Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
    Role::firstOrCreate(['name' => 'driver', 'guard_name' => 'sanctum']);
});

it('placing an order queues order confirmation notification listener', function () {
    Queue::fake();

    $rdc     = RdcCenter::factory()->create();
    $customer = User::factory()->create(['rdc_center_id' => null]);
    $customer->assignRole('retail_customer');
    $product = Product::factory()->create(['price' => 100.00]);
    Inventory::factory()->create([
        'rdc_center_id' => $rdc->id, 'product_id' => $product->id,
        'quantity_on_hand' => 100, 'quantity_available' => 100, 'quantity_reserved' => 0,
    ]);

    $service = app(OrderService::class);
    $service->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => '123 Test St',
        'items'            => [['product_id' => $product->id, 'quantity' => 5]],
    ]);

    Queue::assertPushed(\Illuminate\Events\CallQueuedListener::class, function ($job) {
        return $job->class === SendOrderConfirmationNotification::class;
    });
});

it('placing an order queues RDC staff notification listener', function () {
    Queue::fake();

    $rdc     = RdcCenter::factory()->create();
    $customer = User::factory()->create(['rdc_center_id' => null]);
    $customer->assignRole('retail_customer');
    $product = Product::factory()->create(['price' => 100.00]);
    Inventory::factory()->create([
        'rdc_center_id' => $rdc->id, 'product_id' => $product->id,
        'quantity_on_hand' => 100, 'quantity_available' => 100, 'quantity_reserved' => 0,
    ]);

    $service = app(OrderService::class);
    $service->placeOrder($customer, [
        'rdc_center_id'    => $rdc->id,
        'delivery_address' => '123 Test St',
        'items'            => [['product_id' => $product->id, 'quantity' => 5]],
    ]);

    Queue::assertPushed(\Illuminate\Events\CallQueuedListener::class, function ($job) {
        return $job->class === NotifyRdcStaffOfNewOrder::class;
    });
});

it('confirming order queues invoice email', function () {
    Mail::fake();

    $rdc     = RdcCenter::factory()->create();
    $customer = User::factory()->create(['rdc_center_id' => null]);
    $staff   = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $product = Product::factory()->create(['price' => 200.00]);
    Inventory::factory()->create([
        'rdc_center_id' => $rdc->id, 'product_id' => $product->id,
        'quantity_on_hand' => 100, 'quantity_available' => 100, 'quantity_reserved' => 0,
    ]);

    $orderService = app(OrderService::class);
    $order = $orderService->placeOrder($customer, [
        'rdc_center_id' => $rdc->id, 'delivery_address' => 'Test',
        'items' => [['product_id' => $product->id, 'quantity' => 5]],
    ]);
    $orderService->confirmOrder($order, $staff);

    $invoiceService = app(InvoiceService::class);
    $invoiceService->generateInvoice($order);

    Mail::assertQueued(InvoiceMail::class);
});

it('delivery completion queues confirmation email to customer', function () {
    Mail::fake();

    $rdc     = RdcCenter::factory()->create();
    $customer = User::factory()->create(['rdc_center_id' => null]);
    $driver  = User::factory()->create(['rdc_center_id' => $rdc->id]);

    $order   = Order::factory()->create(['user_id' => $customer->id, 'rdc_center_id' => $rdc->id, 'status' => 'dispatched']);
    $vehicle = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
    $route   = DeliveryRoute::factory()->create(['rdc_center_id' => $rdc->id, 'driver_id' => $driver->id, 'vehicle_id' => $vehicle->id]);
    $delivery = Delivery::factory()->create([
        'order_id' => $order->id, 'driver_id' => $driver->id,
        'delivery_route_id' => $route->id, 'status' => 'in_transit',
    ]);

    $deliveryService = app(DeliveryService::class);
    $deliveryService->updateDeliveryStatus($delivery, 'delivered');

    Mail::assertQueued(OrderStatusUpdateMail::class);
});

it('low stock detection queues manager notification email', function () {
    Mail::fake();

    $rdc     = RdcCenter::factory()->create();
    $product = Product::factory()->create();
    $inv     = Inventory::factory()->create([
        'rdc_center_id' => $rdc->id, 'product_id' => $product->id,
        'quantity_on_hand' => 5, 'quantity_available' => 5, 'reorder_level' => 10,
    ]);

    $manager = User::factory()->create(['rdc_center_id' => $rdc->id]);
    $manager->assignRole('rdc_manager');

    event(new LowStockDetected($inv, $product, 5));

    Mail::assertQueued(LowStockAlertMail::class);
});

it('overdue invoice reminder queues email correctly', function () {
    Mail::fake();

    $customer = User::factory()->create();
    $rdc      = RdcCenter::factory()->create();
    $order    = Order::factory()->create(['user_id' => $customer->id, 'rdc_center_id' => $rdc->id]);
    Invoice::factory()->create([
        'order_id' => $order->id, 'user_id' => $customer->id,
        'status' => 'unpaid', 'due_date' => now()->subDays(1),
    ]);

    \Illuminate\Support\Facades\Artisan::call('invoices:send-reminders');

    Mail::assertQueued(InvoiceMail::class);
});

it('stock transfer request queues manager notification listener', function () {
    Queue::fake();

    $rdcA    = RdcCenter::factory()->create();
    $rdcB    = RdcCenter::factory()->create();
    $product = Product::factory()->create();
    Inventory::factory()->create([
        'rdc_center_id' => $rdcA->id, 'product_id' => $product->id,
        'quantity_on_hand' => 100, 'quantity_available' => 100,
    ]);

    $officer = User::factory()->create(['rdc_center_id' => $rdcA->id]);
    $officer->assignRole('logistics_officer');

    $service = app(StockTransferService::class);
    $service->requestTransfer($officer, [
        'from_rdc_id' => $rdcA->id,
        'to_rdc_id'   => $rdcB->id,
        'items'       => [['product_id' => $product->id, 'quantity_requested' => 10]],
    ]);

    Queue::assertPushed(\Illuminate\Events\CallQueuedListener::class, function ($job) {
        return $job->class === NotifyRdcManagerOfTransferRequest::class;
    });
});
