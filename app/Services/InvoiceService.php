<?php // app/Services/InvoiceService.php
namespace App\Services;

use App\Events\InvoiceGenerated;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class InvoiceService
{
    public function generateInvoice(Order $order): Invoice
    {
        if ($order->invoice()->exists()) {
            return $order->invoice;
        }

        $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(Invoice::count() + 1, 6, '0', STR_PAD_LEFT);

        $invoice = Invoice::create([
            'order_id'       => $order->id,
            'user_id'        => $order->user_id,
            'invoice_number' => $invoiceNumber,
            'total_amount'   => $order->total_amount,
            'amount_paid'    => 0,
            'status'         => 'unpaid',
            'due_date'       => now()->addDays(30),
            'issued_at'      => now(),
        ]);

        event(new InvoiceGenerated($invoice));

        return $invoice;
    }

    public function generatePdf(Invoice $invoice): Response
    {
        $invoice->load([
            'order.orderItems.product',
            'order.user',
            'order.rdcCenter',
        ]);

        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'));

        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function markAsPaid(Invoice $invoice, Payment $payment): Invoice
    {
        $invoice->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);

        return $invoice->fresh();
    }

    public function getOverdueInvoices(): Collection
    {
        return Invoice::where('status', 'unpaid')
            ->where('due_date', '<', now())
            ->with(['order.user'])
            ->get();
    }
}
