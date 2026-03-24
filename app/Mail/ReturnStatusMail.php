<?php // app/Mail/ReturnStatusMail.php

namespace App\Mail;

use App\Models\ReturnRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReturnStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public ReturnRequest $return, public string $decision)
    {
        $this->return->load(['customer', 'order', 'items.product']);
    }

    public function build()
    {
        return $this->subject("Return Request " . ucfirst($this->decision) . " – Order {$this->return->order->order_number}")
                    ->view('emails.returns.status');
    }
}
