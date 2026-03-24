<?php // tests/Feature/Mail/MailablesTest.php

use App\Events\OrderPlaced;
use App\Events\InvoiceGenerated;
use App\Events\LowStockDetected;
use App\Events\DeliveryRouteCreated;
use App\Events\ReturnApproved;
use App\Mail\OrderConfirmationMail;
use App\Mail\InvoiceMail;
use App\Mail\LowStockAlertMail;
use App\Mail\RouteAssignedMail;
use App\Mail\ReturnStatusMail;
use App\Mail\PaymentReceiptMail;
use App\Models\Order;
use App\Models\Invoice;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\DeliveryRoute;
use App\Models\ReturnRequest;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    Role::firstOrCreate(['name' => 'hq_manager', 'guard_name' => 'web']);
    Role::firstOrCreate(['name' => 'rdc_manager', 'guard_name' => 'web']);
});

it('queues OrderConfirmationMail when OrderPlaced is dispatched', function () {
    Mail::fake();
    $order = Order::factory()->create();
    
    OrderPlaced::dispatch($order);
    
    Mail::assertQueued(OrderConfirmationMail::class);
});

it('OrderConfirmationMail has correct subject', function () {
    $order = Order::factory()->create(['order_number' => 'ORD-123']);
    $mailable = new OrderConfirmationMail($order);
    
    $mailable->assertHasSubject("Order Confirmed – ORD-123");
});

it('queues InvoiceMail when InvoiceGenerated is dispatched', function () {
    Mail::fake();
    $invoice = Invoice::factory()->create();
    
    InvoiceGenerated::dispatch($invoice);
    
    Mail::assertQueued(InvoiceMail::class);
});

it('InvoiceMail has correct subject', function () {
    $invoice = Invoice::factory()->create(['invoice_number' => 'INV-456']);
    $mailable = new InvoiceMail($invoice);
    
    $mailable->assertHasSubject("Invoice #INV-456 – Payment Due");
});

it('queues LowStockAlertMail when LowStockDetected is dispatched', function () {
    Mail::fake();
    // Seed a manager so the listener has someone to mail
    $role = Role::where('name', 'hq_manager')->first();
    $manager = User::factory()->create();
    $manager->assignRole($role);

    $inventory = Inventory::factory()->create();
    $product = Product::factory()->create();
    
    LowStockDetected::dispatch($inventory, $product, 5);
    
    Mail::assertQueued(LowStockAlertMail::class);
});

it('LowStockAlertMail subject includes product name and RDC name', function () {
    $inventory = Inventory::factory()->create();
    $product = Product::factory()->create(['name' => 'Test Product']);
    $mailable = new LowStockAlertMail($product, $inventory, 5);
    
    $mailable->assertHasSubject("⚠ Low Stock Alert – Test Product at {$inventory->rdcCenter->name}");
});

it('queues RouteAssignedMail when DeliveryRouteCreated is dispatched', function () {
    Mail::fake();
    $route = DeliveryRoute::factory()->create();
    
    DeliveryRouteCreated::dispatch($route);
    
    Mail::assertQueued(RouteAssignedMail::class);
});

it('queues ReturnStatusMail with approved decision', function () {
    Mail::fake();
    $return = ReturnRequest::factory()->create();
    
    ReturnApproved::dispatch($return, User::factory()->create());
    
    Mail::assertQueued(ReturnStatusMail::class, function ($mail) {
        return $mail->decision === 'approved';
    });
});

it('PaymentReceiptMail shows PAID IN FULL when invoice is settled', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);
    $invoice = Invoice::factory()->create([
        'order_id' => $order->id,
        'user_id' => $user->id,
        'status' => 'paid',
        'total_amount' => 1000.00,
        'amount_paid' => 1000.00
    ]);
    $payment = Payment::factory()->create(['amount' => 1000.00, 'invoice_id' => $invoice->id, 'order_id' => $order->id]);

    $mailable = new PaymentReceiptMail($payment, $invoice);
    $mailable->assertSeeInHtml('PAID IN FULL');
});

it('PaymentReceiptMail shows outstanding balance on partial payment', function () {
    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);
    $invoice = Invoice::factory()->create([
        'order_id' => $order->id,
        'user_id' => $user->id,
        'status' => 'unpaid',
        'total_amount' => 1000.00,
        'amount_paid' => 400.00
    ]);
    $payment = Payment::factory()->create(['amount' => 400.00, 'invoice_id' => $invoice->id, 'order_id' => $order->id]);

    $mailable = new PaymentReceiptMail($payment, $invoice);
    $mailable->assertSeeInHtml('PARTIAL PAYMENT');
    $mailable->assertSeeInHtml('Outstanding balance: LKR 600.00');
});
