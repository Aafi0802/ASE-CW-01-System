<?php // app/Events/PaymentRecorded.php
namespace App\Events;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentRecorded
{
    use Dispatchable, SerializesModels;

    public function __construct(public Payment $payment, public Invoice $invoice) {}
}
