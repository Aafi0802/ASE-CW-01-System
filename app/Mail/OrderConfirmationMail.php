<?php // app/Mail/OrderConfirmationMail.php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
        $this->order->load(['orderItems.product', 'rdcCenter', 'user']);
    }

    public function build()
    {
        return $this->subject("Order Confirmed – {$this->order->order_number}")
                    ->view('emails.orders.confirmation');
    }
}
