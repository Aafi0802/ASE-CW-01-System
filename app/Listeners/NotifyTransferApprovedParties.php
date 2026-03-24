<?php // app/Listeners/NotifyTransferApprovedParties.php
namespace App\Listeners;

use App\Events\StockTransferApproved;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class NotifyTransferApprovedParties implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(StockTransferApproved $event): void
    {
        $transfer = $event->transfer;
        $approvedBy = $event->approvedBy;
        $transfer->load('fromRdc', 'requestedBy');

        $this->notificationService->notify(
            $transfer->requestedBy,
            'transfer_approved',
            "Transfer Request Approved",
            "Your stock transfer request #{$transfer->id} has been approved by {$approvedBy->name}."
        );

        $this->notificationService->notifyRdcStaff(
            $transfer->to_rdc_id,
            'inbound_transfer',
            "Inbound Stock Transfer Approved",
            "A stock transfer from " . ($transfer->fromRdc->name ?? 'another RDC') . " has been approved and will arrive soon."
        );
    }
}
