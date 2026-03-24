<?php // tests/Unit/Events/BillingEventsTest.php

use App\Events\InvoiceGenerated;
use App\Events\PaymentRecorded;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Order;
use App\Models\User;
use App\Listeners\SendInvoiceToCustomer;
use App\Listeners\SendPaymentReceivedNotification;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Queue;
use Illuminate\Events\CallQueuedListener;
use Mockery\MockInterface;

it('InvoiceGenerated queues SendInvoiceToCustomer', function () {
    Queue::fake();
    $invoice = Invoice::factory()->create();
    InvoiceGenerated::dispatch($invoice);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === SendInvoiceToCustomer::class);
});

it('PaymentRecorded queues SendPaymentReceivedNotification', function () {
    Queue::fake();
    $invoice = Invoice::factory()->create();
    $payment = Payment::factory()->create(['invoice_id' => $invoice->id, 'order_id' => $invoice->order_id]);
    PaymentRecorded::dispatch($payment, $invoice);
    Queue::assertPushed(CallQueuedListener::class, fn ($job) => $job->class === SendPaymentReceivedNotification::class);
});

it('SendPaymentReceivedNotification shows remaining balance on partial payment', function () {
    $service = mock(NotificationService::class, function (MockInterface $mock) {
        $mock->shouldReceive('notify')->once()->with(
            mockery::any(),
            'payment_received',
            mockery::any(),
            mockery::on(fn($msg) => str_contains($msg, 'Remaining balance: LKR 400.00')),
            mockery::any()
        );
    });

    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);
    $invoice = Invoice::factory()->create([
        'order_id' => $order->id,
        'user_id' => $user->id,
        'total_amount' => 1000.00,
        'amount_paid' => 600.00,
        'status' => 'unpaid'
    ]);
    $payment = Payment::factory()->create(['invoice_id' => $invoice->id, 'order_id' => $order->id, 'amount' => 600.00]);

    $listener = new SendPaymentReceivedNotification($service);
    $listener->handle(new PaymentRecorded($payment, $invoice));
});

it('SendPaymentReceivedNotification shows fully settled on complete payment', function () {
    $service = mock(NotificationService::class, function (MockInterface $mock) {
        $mock->shouldReceive('notify')->once()->with(
            mockery::any(),
            'payment_received',
            mockery::any(),
            mockery::on(fn($msg) => str_contains($msg, 'Your account is fully settled.')),
            mockery::any()
        );
    });

    $user = User::factory()->create();
    $order = Order::factory()->create(['user_id' => $user->id]);
    $invoice = Invoice::factory()->create([
        'order_id' => $order->id,
        'user_id' => $user->id,
        'total_amount' => 1000.00,
        'amount_paid' => 1000.00,
        'status' => 'paid'
    ]);
    $payment = Payment::factory()->create(['invoice_id' => $invoice->id, 'order_id' => $order->id, 'amount' => 1000.00]);

    $listener = new SendPaymentReceivedNotification($service);
    $listener->handle(new PaymentRecorded($payment, $invoice));
});
