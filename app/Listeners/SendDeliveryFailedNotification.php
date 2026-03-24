<?php // app/Listeners/SendDeliveryFailedNotification.php
namespace App\Listeners;

use App\Events\DeliveryFailed;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendDeliveryFailedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(DeliveryFailed $event): void
    {
        $delivery = $event->delivery;
        $reason = $event->reason;
        $order = $delivery->order; // Assuming relationship 'order' exists

        if ($order && $order->user) {
            $this->notificationService->notify(
                $order->user,
                'delivery_failed',
                "Delivery Attempt Failed",
                "We were unable to deliver your order. Reason: {$reason}. Our team will contact you shortly."
            );
        }

        if ($order) {
            $this->notificationService->notifyRdcStaff(
                $order->rdc_center_id,
                'delivery_failed',
                "Delivery Failed: Order {$order->order_number}",
                "Driver could not complete delivery. Reason: {$reason}"
            );
        }
    }
}
