<?php // app/Listeners/NotifyTransferCompleted.php
namespace App\Listeners;

use App\Events\StockTransferCompleted;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyTransferCompleted implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(StockTransferCompleted $event): void
    {
        $transfer = $event->transfer;
        $transfer->load('fromRdc', 'toRdc');

        $message = "Transfer #{$transfer->id} to {$transfer->toRdc->name} has been received and completed.";

        $this->notificationService->notifyRdcStaff(
            $transfer->from_rdc_id,
            'transfer_completed',
            "Stock Transfer Completed",
            $message
        );

        $hqManagers = User::whereHas('roles', fn($q) => $q->where('name', 'hq_manager'))->get();
        foreach ($hqManagers as $manager) {
            $this->notificationService->notify(
                $manager,
                'transfer_completed',
                "Stock Transfer Completed",
                $message
            );
        }
    }
}
