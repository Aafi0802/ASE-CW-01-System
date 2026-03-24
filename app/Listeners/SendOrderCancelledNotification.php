<?php // app/Listeners/SendOrderCancelledNotification.php
namespace App\Listeners;

use App\Events\OrderCancelled;
use App\Mail\OrderStatusUpdateMail;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendOrderCancelledNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(OrderCancelled $event): void
    {
        $order = $event->order;
        $order->load(['user', 'orderItems.product']);

        $this->notificationService->notify(
            $order->user,
            'order_cancelled',
            "Order Cancelled",
            "Your order {$order->order_number} has been cancelled. If any payment was made, a refund will be processed.",
            ['reason' => $event->reason ?? 'No reason provided.']
        );

        // Send Email
        Mail::to($order->user->email)->queue(
            new OrderStatusUpdateMail($order, "Your order has been cancelled. If payment was made, a refund will be processed within 3–5 business days.")
        );
    }
}
