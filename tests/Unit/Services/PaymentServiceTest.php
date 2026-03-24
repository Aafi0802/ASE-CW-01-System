<?php // tests/Unit/Services/PaymentServiceTest.php

use App\Events\PaymentRecorded;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Models\RdcCenter;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Event;

beforeEach(function () {
    $this->service = app(PaymentService::class);
});

it('records a payment and marks invoice as paid when fully settled', function () {
    Event::fake([PaymentRecorded::class]);

    $rdc      = RdcCenter::factory()->create();
    $customer = User::factory()->create();
    $order    = Order::factory()->create([
        'user_id'       => $customer->id,
        'rdc_center_id' => $rdc->id,
        'total_amount'  => 1000.00,
    ]);
    $invoice  = Invoice::factory()->create([
        'order_id'     => $order->id,
        'user_id'      => $customer->id,
        'total_amount' => 1000.00,
        'amount_paid'  => 0,
        'status'       => 'unpaid',
        'due_date'     => now()->addDays(30),
    ]);

    $this->service->recordPayment($invoice, [
        'method'    => 'cash',
        'amount'    => 1000.00,
        'notes'     => 'Full payment',
    ]);

    $invoice->refresh();
    expect($invoice->status)->toBe('paid')
        ->and((float) $invoice->amount_paid)->toBe(1000.0);

    Event::assertDispatched(PaymentRecorded::class);
});

it('does not mark invoice paid on partial payment', function () {
    Event::fake([PaymentRecorded::class]);

    $rdc      = RdcCenter::factory()->create();
    $customer = User::factory()->create();
    $order    = Order::factory()->create([
        'user_id'       => $customer->id,
        'rdc_center_id' => $rdc->id,
        'total_amount'  => 1000.00,
    ]);
    $invoice  = Invoice::factory()->create([
        'order_id'     => $order->id,
        'user_id'      => $customer->id,
        'total_amount' => 1000.00,
        'amount_paid'  => 0,
        'status'       => 'unpaid',
        'due_date'     => now()->addDays(30),
    ]);

    $this->service->recordPayment($invoice, [
        'method' => 'card',
        'amount' => 400.00,
    ]);

    $invoice->refresh();
    expect($invoice->status)->toBe('unpaid')
        ->and((float) $invoice->amount_paid)->toBe(400.0);
});
