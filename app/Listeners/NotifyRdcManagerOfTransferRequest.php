<?php // app/Listeners/NotifyRdcManagerOfTransferRequest.php
namespace App\Listeners;

use App\Events\StockTransferRequested;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyRdcManagerOfTransferRequest implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(StockTransferRequested $event): void
    {
        $transfer = $event->transfer;
        $transfer->load('fromRdc', 'toRdc', 'requestedBy', 'items');
        $itemCount = $transfer->items->count();

        $title = "Stock Transfer Request";
        $message = "{$transfer->requestedBy->name} has requested a transfer of {$itemCount} product(s) from {$transfer->fromRdc->name} to {$transfer->toRdc->name}.";

        // Notify manager of the SOURCE RDC
        $this->notificationService->notifyRdcStaff(
            $transfer->from_rdc_id,
            'transfer_requested',
            $title,
            $message
        );

        // Notify all hq_manager users system-wide
        $hqManagers = User::whereHas('roles', fn($q) => $q->where('name', 'hq_manager'))->get();
        foreach ($hqManagers as $manager) {
            $this->notificationService->notify(
                $manager,
                'transfer_requested',
                $title,
                $message
            );
        }
    }
}
