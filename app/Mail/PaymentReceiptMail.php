<?php // app/Mail/PaymentReceiptMail.php

namespace App\Mail;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentReceiptMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Payment $payment, public Invoice $invoice)
    {
        $this->invoice->load('order.user');
    }

    public function build()
    {
        return $this->subject("Payment Receipt – Invoice #{$this->invoice->invoice_number}")
                    ->view('emails.billing.receipt');
    }
}
