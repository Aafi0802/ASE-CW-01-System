<?php // tests/Unit/Services/InvoiceServiceTest.php

use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use App\Models\Payment;
use App\Services\InvoiceService;

beforeEach(function () {
    $this->service = app(InvoiceService::class);
});

it('generates an invoice for an order', function () {
    $order = Order::factory()->create(['total_amount' => 1200.00]);
    $invoice = $this->service->generateInvoice($order);

    expect($invoice)->toBeInstanceOf(Invoice::class)
        ->and($invoice->order_id)->toBe($order->id)
        ->and((float)$invoice->total_amount)->toBe(1200.00)
        ->and($invoice->status)->toBe('unpaid');
});

it('marks an invoice as paid', function () {
    $invoice = Invoice::factory()->create(['status' => 'unpaid']);
    $payment = Payment::factory()->create(['order_id' => $invoice->order_id]);
    $this->service->markAsPaid($invoice, $payment);

    $invoice->refresh();
    expect($invoice->status)->toBe('paid')
        ->and($invoice->paid_at)->not->toBeNull();
});

it('returns overdue invoices', function () {
    Invoice::factory()->create([
        'status'   => 'unpaid',
        'due_date' => now()->subDay(),
    ]);
    Invoice::factory()->create([
        'status'   => 'unpaid',
        'due_date' => now()->addDay(),
    ]);

    $overdue = $this->service->getOverdueInvoices();
    expect($overdue)->toHaveCount(1);
});
