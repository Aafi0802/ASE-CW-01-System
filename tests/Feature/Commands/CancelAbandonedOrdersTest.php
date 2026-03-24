<?php  // tests/Feature/Commands/CancelAbandonedOrdersTest.php
namespace Tests\Feature\Commands;

use App\Models\Order;
use App\Models\User;
use App\Models\RdcCenter;
use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class CancelAbandonedOrdersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'hq_admin']);
        Role::firstOrCreate(['name' => 'retail_customer']);
        
        $this->systemUser = User::factory()->create(['email' => 'system@isdn.lk']);
        $this->systemUser->assignRole('hq_admin');
    }

    public function test_it_cancels_orders_pending_longer_than_threshold()
    {
        $rdc = RdcCenter::factory()->create();
        $product = Product::factory()->create();
        Inventory::factory()->create([
            'rdc_center_id' => $rdc->id, 
            'product_id' => $product->id, 
            'quantity_on_hand' => 100, 
            'quantity_available' => 90, 
            'quantity_reserved' => 10
        ]);

        $order = Order::factory()->create([
            'status' => 'pending', 
            'rdc_center_id' => $rdc->id,
            'created_at' => now()->subHours(25)
        ]);
        $order->orderItems()->create([
            'product_id' => $product->id,
            'quantity'   => 10,
            'unit_price' => 10,
            'line_total' => 100
        ]);

        Artisan::call('orders:cancel-abandoned --hours=24');

        $this->assertEquals('cancelled', $order->fresh()->status);
        $this->assertEquals(100, Inventory::first()->quantity_available);
        $this->assertEquals(0, Inventory::first()->quantity_reserved);
    }

    public function test_dry_run_shows_orders_without_cancelling_them()
    {
        Order::factory()->create(['status' => 'pending', 'created_at' => now()->subHours(25)]);

        Artisan::call('orders:cancel-abandoned --hours=24 --dry-run');

        $this->assertEquals('pending', Order::first()->status);
    }

    public function test_respects_custom_hours_option()
    {
        Order::factory()->create(['status' => 'pending', 'created_at' => now()->subHours(10)]);

        Artisan::call('orders:cancel-abandoned --hours=12');
        $this->assertEquals('pending', Order::first()->status);

        Artisan::call('orders:cancel-abandoned --hours=5');
        $this->assertEquals('cancelled', Order::first()->status);
    }

    public function test_does_not_cancel_confirmed_orders()
    {
        Order::factory()->create(['status' => 'confirmed', 'created_at' => now()->subHours(25)]);
        Artisan::call('orders:cancel-abandoned');
        $this->assertEquals('confirmed', Order::first()->status);
    }
}
