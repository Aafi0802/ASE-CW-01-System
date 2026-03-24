<?php // app/Listeners/SendDeliveryConfirmationNotification.php
namespace App\Listeners;

use App\Events\OrderDelivered;
use App\Mail\OrderStatusUpdateMail;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendDeliveryConfirmationNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(OrderDelivered $event): void
    {
        $order = $event->order;
        $order->load('user');
        $delivery = $event->delivery;

        $this->notificationService->notify(
            $order->user,
            'order_delivered',
            "Order Delivered!",
            "Your order {$order->order_number} has been delivered. Thank you for choosing ISDN.",
            ['order_id' => $order->id, 'delivered_at' => $delivery->delivered_at]
        );

        // Send Email
        Mail::to($order->user->email)->queue(
            new OrderStatusUpdateMail($order, "Your order has been successfully delivered. Thank you for choosing ISDN!")
        );
    }
}
