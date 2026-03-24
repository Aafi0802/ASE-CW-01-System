<?php // app/Listeners/NotifyStaffOfReturnRequest.php
namespace App\Listeners;

use App\Events\ReturnRequested;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyStaffOfReturnRequest implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(ReturnRequested $event): void
    {
        $return = $event->return;
        $return->load(['order.rdcCenter', 'customer']);

        if ($return->order && $return->customer) {
            $this->notificationService->notifyRdcStaff(
                $return->order->rdc_center_id,
                'return_requested',
                "Return Request Submitted",
                "Customer {$return->customer->name} has submitted a return for order {$return->order->order_number}."
            );
        }
    }
}
