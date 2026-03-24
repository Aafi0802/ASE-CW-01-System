<?php  // app/Console/Commands/PruneAuditLogs.php
namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Command;

class PruneAuditLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'audit:prune
                            {--days=90 : Delete audit logs older than this many days}
                            {--dry-run : Preview count without deleting}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete audit log entries older than the specified number of days to keep the table performant.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $dryRun = $this->option('dry-run');
        $cutoff = now()->subDays($days);

        $count = AuditLog::where('created_at', '<', $cutoff)->count();

        if ($count === 0) {
            $this->info("No audit log entries older than {$days} days found.");
            return Command::SUCCESS;
        }

        $this->info("Found {$count} audit log entries older than {$days} days.");

        if ($dryRun) {
            $this->warn("Dry run — no records deleted.");
            return Command::SUCCESS;
        }

        $this->warn("Protecting database performance... Deleting {$count} entries.");
        
        $deletedCount = AuditLog::where('created_at', '<', $cutoff)->delete();

        $this->info("Done. {$deletedCount} records deleted.");

        // Log the prune action
        AuditLog::create([
            'event'      => 'audit_log_pruned',
            'new_values' => [
                'deleted_count'  => $deletedCount,
                'cutoff_date'    => $cutoff->toDateString(),
                'days_threshold' => $days,
            ],
            'user_id'    => null, // System action
            'auditable_type' => 'System',
            'auditable_id'   => 0,
        ]);

        return Command::SUCCESS;
    }
}
