<?php // app/Listeners/SendInvoiceToCustomer.php
namespace App\Listeners;

use App\Events\InvoiceGenerated;
use App\Mail\InvoiceMail;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendInvoiceToCustomer implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(InvoiceGenerated $event): void
    {
        $invoice = $event->invoice;
        $invoice->load('order.user');

        if ($invoice->order && $invoice->order->user) {
            $this->notificationService->notify(
                $invoice->order->user,
                'invoice_generated',
                "Invoice #{$invoice->invoice_number} Ready",
                "Your invoice for order {$invoice->order->order_number} is ready. Amount due: LKR " . number_format($invoice->total_amount, 2) . ". Due by: " . ($invoice->due_date ? $invoice->due_date->format('d M Y') : 'N/A') . ".",
                ['invoice_id' => $invoice->id, 'invoice_number' => $invoice->invoice_number]
            );

            // Send Email
            Mail::to($invoice->order->user->email)->queue(new InvoiceMail($invoice));
        }
    }
}
