<?php // app/Mail/InvoiceMail.php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Invoice $invoice)
    {
        $this->invoice->load(['order.user', 'order.orderItems.product']);
    }

    public function build()
    {
        return $this->subject("Invoice #{$this->invoice->invoice_number} – Payment Due")
                    ->view('emails.billing.invoice');
    }
}
