<?php  // tests/Feature/Commands/SyncInventoryAvailabilityTest.php
namespace Tests\Feature\Commands;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\RdcCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SyncInventoryAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_detects_quantity_available_discrepancies()
    {
        $rdc = RdcCenter::factory()->create();
        $inv = Inventory::factory()->create([
            'rdc_center_id' => $rdc->id, 
            'quantity_on_hand' => 100, 
            'quantity_reserved' => 10,
            'quantity_available' => 95 // DISCREPANCY: Should be 90
        ]);

        Artisan::call('inventory:sync');
        $output = Artisan::output();

        $this->assertStringContainsString('1 discrepancy(ies) found', $output);
        $this->assertStringContainsString($inv->product->name, $output);
    }

    public function test_it_fixes_discrepancies_with_fix_flag()
    {
        $rdc = RdcCenter::factory()->create();
        $inv = Inventory::factory()->create([
            'rdc_center_id' => $rdc->id, 
            'quantity_on_hand' => 100, 
            'quantity_reserved' => 10,
            'quantity_available' => 95
        ]);

        Artisan::call('inventory:sync --fix');

        $this->assertEquals(90, $inv->fresh()->quantity_available);
        $this->assertDatabaseHas('inventory_movements', [
            'type' => 'adjustment',
            'notes' => 'System sync correction',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'event' => 'inventory_sync_correction',
        ]);
    }

    public function test_it_reports_no_issues_when_inventory_is_consistent()
    {
        $rdc = RdcCenter::factory()->create();
        Inventory::factory()->create([
            'rdc_center_id' => $rdc->id, 
            'quantity_on_hand' => 100, 
            'quantity_reserved' => 10,
            'quantity_available' => 90
        ]);

        Artisan::call('inventory:sync');
        $output = Artisan::output();

        $this->assertStringContainsString('All inventory records are consistent', $output);
    }
}
