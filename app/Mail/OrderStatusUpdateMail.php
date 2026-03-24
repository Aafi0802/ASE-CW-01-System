<?php // app/Mail/OrderStatusUpdateMail.php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdateMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public string $statusMessage)
    {
        $this->order->load('user');
    }

    public function build()
    {
        return $this->subject("Order {$this->order->order_number} – Update")
                    ->view('emails.orders.status-update');
    }
}
