<?php // app/Listeners/SendOrderConfirmedNotification.php
namespace App\Listeners;

use App\Events\OrderConfirmed;
use App\Mail\OrderStatusUpdateMail;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(OrderConfirmed $event): void
    {
        $order = $event->order;
        $order->load('user');

        $this->notificationService->notify(
            $order->user,
            'order_confirmed',
            "Order Confirmed",
            "Your order {$order->order_number} has been confirmed and is being prepared for dispatch."
        );

        // Send Email
        Mail::to($order->user->email)->queue(
            new OrderStatusUpdateMail($order, "Your order has been confirmed and is being prepared for dispatch.")
        );
    }
}
