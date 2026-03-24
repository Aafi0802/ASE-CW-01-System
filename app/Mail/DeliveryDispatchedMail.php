<?php // app/Mail/DeliveryDispatchedMail.php

namespace App\Mail;

use App\Models\Order;
use App\Models\Delivery;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeliveryDispatchedMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public Delivery $delivery)
    {
        $this->order->load('user');
        $this->delivery->load('deliveryRoute.driver');
    }

    public function build()
    {
        return $this->subject("Your Order Is On Its Way – {$this->order->order_number}")
                    ->view('emails.deliveries.dispatched');
    }
}
