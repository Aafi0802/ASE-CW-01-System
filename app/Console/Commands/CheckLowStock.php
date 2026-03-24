<?php  // app/Console/Commands/CheckLowStock.php
namespace App\Console\Commands;

use App\Events\LowStockDetected;
use App\Models\RdcCenter;
use App\Services\InventoryService;
use Illuminate\Console\Command;

class CheckLowStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:check-low-stock
                            {--rdc= : Specific RDC center ID to check (default: all)}
                            {--notify : Send notifications to RDC managers}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan all RDC inventories for products below reorder level and optionally notify managers.';

    /**
     * Execute the console command.
     *
     * @param  InventoryService  $inventoryService
     * @return int
     */
    public function handle(InventoryService $inventoryService): int
    {
        $rdcId = $this->option('rdc');
        $notify = $this->option('notify');

        $rdcs = $rdcId ? RdcCenter::where('id', $rdcId)->get() : RdcCenter::all();

        if ($rdcs->isEmpty()) {
            $this->error("No RDC centers found" . ($rdcId ? " with ID {$rdcId}." : "."));
            return Command::FAILURE;
        }

        foreach ($rdcs as $rdc) {
            $alerts = $inventoryService->getLowStockAlerts($rdc->id);

            if ($alerts->isEmpty()) {
                $this->line("✓ {$rdc->name}: No low stock items.");
                continue;
            }

            $this->warn("⚠ {$rdc->name}: {$alerts->count()} low stock items detected.");

            $this->table(
                ['Product', 'SKU', 'Available', 'Reorder Level', 'Reorder Qty'],
                $alerts->map(fn($i) => [
                    $i->product->name,
                    $i->product->sku,
                    number_format($i->quantity_available),
                    number_format($i->reorder_level),
                    number_format($i->reorder_quantity),
                ])->toArray()
            );

            if ($notify) {
                foreach ($alerts as $alert) {
                    event(new LowStockDetected($alert, $alert->product, $alert->quantity_available));
                }
                $this->info("Notifications fired for {$rdc->name}.");
            }
        }

        $this->info("Low stock check complete.");

        return Command::SUCCESS;
    }
}
