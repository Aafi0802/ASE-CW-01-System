<?php  // app/Console/Commands/CancelAbandonedOrders.php
namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CancelAbandonedOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-abandoned
                            {--hours=24 : Orders pending for more than this many hours}
                            {--dry-run : Preview without making changes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel orders that have been in \'pending\' status for longer than the specified number of hours.';

    /**
     * Execute the console command.
     *
     * @param  OrderService  $orderService
     * @return int
     */
    public function handle(OrderService $orderService): int
    {
        $hours = (int) $this->option('hours');
        $dryRun = $this->option('dry-run');
        $cutoff = now()->subHours($hours);

        $orders = Order::where('status', 'pending')
            ->where('created_at', '<', $cutoff)
            ->with('user')
            ->get();

        $count = $orders->count();

        if ($count === 0) {
            $this->info("No abandoned orders found.");
            return Command::SUCCESS;
        }

        $this->info("Found {$count} abandoned orders (older than {$hours} hours).");

        if ($dryRun) {
            $this->table(
                ['ID', 'Order #', 'Customer', 'Created At'],
                $orders->map(fn($o) => [
                    $o->id,
                    $o->order_number,
                    $o->user->name,
                    $o->created_at->toDateTimeString(),
                ])->toArray()
            );
            $this->warn("Dry run — no changes made.");
            return Command::SUCCESS;
        }

        $systemUser = User::where('email', 'system@isdn.lk')->first() ?? User::first();

        DB::transaction(function () use ($orders, $orderService, $systemUser, $count, $hours) {
            foreach ($orders as $order) {
                $orderService->cancelOrder($order, $systemUser);
                $this->line("Cancelled: {$order->order_number}");
            }

            AuditLog::create([
                'event'      => 'auto_cancel_abandoned_orders',
                'new_values' => [
                    'cancelled_count' => $count,
                    'hours_threshold' => $hours
                ],
                'user_id'    => $systemUser->id,
                'auditable_type' => Order::class,
                'auditable_id'   => 0, // System-wide action
            ]);
        });

        $this->info("Done. {$count} orders cancelled.");

        return Command::SUCCESS;
    }
}
