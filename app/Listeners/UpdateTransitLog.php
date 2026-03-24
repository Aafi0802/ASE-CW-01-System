<?php // app/Listeners/UpdateTransitLog.php
namespace App\Listeners;

use App\Models\AuditLog;
use App\Models\StockTransfer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateTransitLog implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function handle(mixed $event): void
    {
        $transfer = $event->transfer;
        $userId = null;
        
        if (property_exists($event, 'approvedBy')) {
            $userId = $event->approvedBy->id;
        } elseif (property_exists($transfer, 'requested_by')) {
            $userId = $transfer->requested_by;
        }

        AuditLog::create([
            'user_type'      => \App\Models\User::class,
            'user_id'        => $userId,
            'event'          => 'stock_transfer_status_change',
            'auditable_type' => StockTransfer::class,
            'auditable_id'   => $transfer->id,
            'new_values'     => json_encode(['status' => $transfer->status, 'updated_at' => now()]),
            'url'            => null,
            'ip_address'     => null,
            'user_agent'     => 'system-queue',
        ]);
    }
}
