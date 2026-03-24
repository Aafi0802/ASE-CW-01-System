<?php  // app/Console/Commands/SyncInventoryAvailability.php
namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncInventoryAvailability extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:sync
                            {--rdc= : Specific RDC center ID (default: all)}
                            {--fix : Apply corrections (default: report only)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Detect and optionally fix inventory discrepancies where quantity_available != quantity_on_hand - quantity_reserved.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $rdcId = $this->option('rdc');
        $fix = $this->option('fix');

        $query = Inventory::with(['product', 'rdcCenter']);
        if ($rdcId) {
            $query->where('rdc_center_id', $rdcId);
        }

        $inventories = $query->get();
        $discrepancies = $inventories->filter(fn($i) => 
            $i->quantity_available !== ($i->quantity_on_hand - $i->quantity_reserved)
        );

        $count = $discrepancies->count();

        if ($count === 0) {
            $this->info("✓ All inventory records are consistent.");
            return Command::SUCCESS;
        }

        $this->warn("{$count} discrepancy(ies) found:");

        $this->table(
            ['RDC', 'Product', 'SKU', 'On Hand', 'Reserved', 'Available (actual)', 'Available (expected)', 'Delta'],
            $discrepancies->map(fn($i) => [
                $i->rdcCenter->name,
                $i->product->name,
                $i->product->sku,
                number_format($i->quantity_on_hand),
                number_format($i->quantity_reserved),
                number_format($i->quantity_available),
                $expected = $i->quantity_on_hand - $i->quantity_reserved,
                $expected - $i->quantity_available,
            ])->toArray()
        );

        if ($fix) {
            $this->info("Applying corrections...");
            DB::transaction(function () use ($discrepancies, $count) {
                foreach ($discrepancies as $i) {
                    $expected = $i->quantity_on_hand - $i->quantity_reserved;
                    $delta = $expected - $i->quantity_available;

                    $i->update(['quantity_available' => $expected]);

                    InventoryMovement::create([
                        'rdc_center_id'  => $i->rdc_center_id,
                        'product_id'     => $i->product_id,
                        'type'           => 'adjustment',
                        'quantity'       => $delta,
                        'notes'          => 'System sync correction',
                        'user_id'        => null, // System
                        'reference_type' => 'SystemSync',
                    ]);
                }

                AuditLog::create([
                    'event'      => 'inventory_sync_correction',
                    'new_values' => ['fixed_count' => $count],
                    'user_id'    => null, // System action
                    'auditable_type' => 'System',
                    'auditable_id'   => 0,
                ]);
            });

            $this->info("Fixed {$count} discrepancies successfully.");
        } else {
            $this->warn("Run with --fix to apply corrections and update movements.");
        }

        return Command::SUCCESS;
    }
}
