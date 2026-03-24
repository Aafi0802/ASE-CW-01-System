<?php  // tests/Feature/Commands/CheckLowStockTest.php
namespace Tests\Feature\Commands;

use App\Events\LowStockDetected;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\RdcCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class CheckLowStockTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'rdc_manager', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'hq_manager', 'guard_name' => 'web']);
    }

    public function test_it_detects_products_below_reorder_level()
    {
        $rdc = RdcCenter::factory()->create();
        $inv = Inventory::factory()->create([
            'rdc_center_id' => $rdc->id, 
            'quantity_available' => 5, 
            'reorder_level' => 10,
            'reorder_quantity' => 50
        ]);

        Artisan::call('inventory:check-low-stock');
        $output = Artisan::output();

        $this->assertStringContainsString('1 low stock items detected', $output);
        $this->assertStringContainsString($inv->product->name, $output);
    }

    public function test_it_fires_low_stock_event_with_notify_flag()
    {
        Event::fake([LowStockDetected::class]);
        $rdc = RdcCenter::factory()->create();
        Inventory::factory()->create(['rdc_center_id' => $rdc->id, 'quantity_available' => 5, 'reorder_level' => 10]);

        Artisan::call('inventory:check-low-stock --notify');
        
        Event::assertDispatched(LowStockDetected::class);
    }

    public function test_it_reports_clean_bill_of_health_when_stock_is_healthy()
    {
        $rdc = RdcCenter::factory()->create();
        Inventory::factory()->create(['rdc_center_id' => $rdc->id, 'quantity_available' => 50, 'reorder_level' => 10]);

        Artisan::call('inventory:check-low-stock');
        $output = Artisan::output();

        $this->assertStringContainsString('No low stock items', $output);
    }
}
