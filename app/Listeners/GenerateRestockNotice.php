<?php // app/Listeners/GenerateRestockNotice.php
namespace App\Listeners;

use App\Events\LowStockDetected;
use App\Models\User;
use App\Mail\LowStockAlertMail;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class GenerateRestockNotice implements ShouldQueue
{
    use InteractsWithQueue;

    public $tries = 3;
    public $backoff = [10, 30, 60];

    public function __construct(protected NotificationService $notificationService) {}

    public function handle(LowStockDetected $event): void
    {
        $inventory = $event->inventory;
        $product = $event->product;
        $currentQty = $event->currentQty;

        $inventory->load('rdcCenter');

        // Notify RDC staff
        $this->notificationService->notifyLowStock(
            $inventory->rdc_center_id,
            $product,
            $currentQty
        );

        $rdcManagers = User::where('rdc_center_id', $inventory->rdc_center_id)
            ->primaryRole('rdc_manager', 'web')
            ->get();
            
        $hqManagers = User::query()->primaryRole('hq_manager', 'web')->get();
        
        $allManagers = $rdcManagers->concat($hqManagers);
        $managementEmails = [];

        foreach ($allManagers as $manager) {
            $managementEmails[] = $manager->email;
            
            $this->notificationService->notify(
                $manager,
                'low_stock',
                "Low Stock Alert: {$product->name}",
                "Stock at " . ($inventory->rdcCenter->name ?? 'Unknown RDC') . " is at {$currentQty} units — below reorder level of {$inventory->reorder_level}."
            );
        }

        // Send Email
        if (count($managementEmails) > 0) {
            Mail::to(array_unique($managementEmails))
                ->queue(new LowStockAlertMail($product, $inventory, $currentQty));
        }
    }
}
