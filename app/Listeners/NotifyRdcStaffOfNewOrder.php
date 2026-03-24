<?php // app/Listeners/NotifyRdcStaffOfNewOrder.php
namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyRdcStaffOfNewOrder implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(OrderPlaced $event): void
    {
        $order = $event->order;
        $this->notificationService->notifyRdcStaff(
            $order->rdc_center_id,
            'new_order',
            "New Order Received: {$order->order_number}",
            "A new order worth LKR " . number_format($order->total_amount, 2) . " requires processing."
        );
    }
}
