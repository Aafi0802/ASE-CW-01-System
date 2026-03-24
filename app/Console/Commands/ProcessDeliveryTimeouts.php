<?php  // app/Console/Commands/ProcessDeliveryTimeouts.php
namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Delivery;
use App\Services\DeliveryService;
use Illuminate\Console\Command;

class ProcessDeliveryTimeouts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deliveries:process-timeouts
                            {--hours=72 : Mark deliveries as failed after this many hours}
                            {--dry-run : Preview without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark in-transit deliveries that have exceeded the maximum delivery window as failed.';

    /**
     * Execute the console command.
     *
     * @param  DeliveryService  $deliveryService
     * @return int
     */
    public function handle(DeliveryService $deliveryService): int
    {
        $hours = (int) $this->option('hours');
        $dryRun = $this->option('dry-run');
        $cutoff = now()->subHours($hours);

        $timedOutDeliveries = Delivery::where('status', 'in_transit')
            ->where('updated_at', '<', $cutoff)
            ->with(['order.user', 'deliveryRoute.rdcCenter'])
            ->get();

        $count = $timedOutDeliveries->count();

        if ($count === 0) {
            $this->info("No timed-out deliveries found.");
            return Command::SUCCESS;
        }

        $this->info("Found {$count} timed-out deliveries (stale for {$hours} hours).");

        if ($dryRun) {
            $this->table(
                ['ID', 'Order #', 'Customer', 'RDC', 'Last Update'],
                $timedOutDeliveries->map(fn($d) => [
                    $d->id,
                    $d->order->order_number,
                    $d->order->user->name,
                    $d->deliveryRoute->rdcCenter->name ?? 'N/A',
                    $d->updated_at->toDateTimeString(),
                ])->toArray()
            );
            $this->warn("Dry run — no changes made.");
            return Command::SUCCESS;
        }

        foreach ($timedOutDeliveries as $delivery) {
            $deliveryService->updateDeliveryStatus(
                $delivery,
                'failed',
                ['failed_reason' => "Automatically marked failed after {$hours} hours without GPS or status update."]
            );

            $this->line("Timed out: Delivery #{$delivery->id} for Order {$delivery->order->order_number}");
        }

        // Log the timeout processing
        AuditLog::create([
            'event'      => 'delivery_timeout_processed',
            'new_values' => [
                'timed_out_count' => $count,
                'hours_threshold' => $hours,
            ],
            'user_id'    => null, // System action
            'auditable_type' => 'System',
            'auditable_id'   => 0,
        ]);

        $this->info("Done. {$count} deliveries marked failed.");

        return Command::SUCCESS;
    }
}
