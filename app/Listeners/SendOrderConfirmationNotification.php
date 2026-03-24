<?php // app/Listeners/SendOrderConfirmationNotification.php
namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\OrderConfirmationMail;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderConfirmationNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order;
        $order->load('user');
        
        $this->notificationService->notify(
            $order->user,
            'order_placed',
            "Order Placed Successfully",
            "Your order #{$order->order_number} has been received and is pending confirmation.",
            ['order_id' => $order->id]
        );

        $this->notificationService->notifyRdcStaff(
            $order->rdc_center_id,
            'new_order',
            "New Order: #{$order->order_number}",
            "A new order has been placed for your RDC center."
        );

        // Send Email
        Mail::to($order->user->email)->queue(new OrderConfirmationMail($order));
    }
}
