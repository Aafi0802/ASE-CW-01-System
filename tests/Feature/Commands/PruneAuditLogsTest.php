<?php  // tests/Feature/Commands/PruneAuditLogsTest.php
namespace Tests\Feature\Commands;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class PruneAuditLogsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_deletes_audit_logs_older_than_threshold()
    {
        AuditLog::create([
            'event' => 'test_old', 
            'created_at' => now()->subDays(91), 
            'auditable_type' => User::class, 
            'auditable_id' => 1,
            'new_values' => [],
        ]);
        AuditLog::create([
            'event' => 'test_recent', 
            'created_at' => now()->subDays(89), 
            'auditable_type' => User::class, 
            'auditable_id' => 1,
            'new_values' => [],
        ]);

        Artisan::call('audit:prune --days=90');

        $this->assertEquals(2, AuditLog::count()); // 1 recent + 1 prune log entry
        $this->assertDatabaseMissing('audit_logs', ['event' => 'test_old']);
        $this->assertDatabaseHas('audit_logs', ['event' => 'test_recent']);
    }

    public function test_dry_run_counts_without_deleting()
    {
        AuditLog::create([
            'event' => 'test_old', 
            'created_at' => now()->subDays(91), 
            'auditable_type' => User::class, 
            'auditable_id' => 1,
            'new_values' => [],
        ]);

        Artisan::call('audit:prune --days=90 --dry-run');

        $this->assertEquals(1, AuditLog::count());
        $this->assertDatabaseHas('audit_logs', ['event' => 'test_old']);
    }

    public function test_it_records_the_prune_action_in_audit_log()
    {
        AuditLog::create([
            'event' => 'test_old', 
            'created_at' => now()->subDays(91), 
            'auditable_type' => User::class, 
            'auditable_id' => 1,
            'new_values' => [],
        ]);

        Artisan::call('audit:prune --days=90');

        $this->assertDatabaseHas('audit_logs', [
            'event' => 'audit_log_pruned',
        ]);
    }
}
