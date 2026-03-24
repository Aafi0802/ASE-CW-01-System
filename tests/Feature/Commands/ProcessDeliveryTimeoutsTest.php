<?php  // tests/Feature/Commands/ProcessDeliveryTimeoutsTest.php
namespace Tests\Feature\Commands;

use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Order;
use App\Models\User;
use App\Models\RdcCenter;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class ProcessDeliveryTimeoutsTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'rdc_manager', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'rdc_clerk', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'logistics_officer', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'hq_admin', 'guard_name' => 'web']);
    }

    public function test_it_marks_stale_in_transit_deliveries_as_failed()
    {
        $rdc = RdcCenter::factory()->create();
        $driver = User::factory()->create(['rdc_center_id' => $rdc->id]);
        $vehicle = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
        $route = DeliveryRoute::factory()->create([
            'rdc_center_id' => $rdc->id, 
            'driver_id' => $driver->id, 
            'vehicle_id' => $vehicle->id, 
            'status' => 'in_transit'
        ]);
        $order = Order::factory()->create(['status' => 'dispatched']);
        $delivery = Delivery::factory()->create([
            'delivery_route_id' => $route->id, 
            'order_id' => $order->id, 
            'status' => 'in_transit', 
            'updated_at' => now()->subHours(73)
        ]);

        Artisan::call('deliveries:process-timeouts');

        $this->assertEquals('failed', $delivery->fresh()->status);
        $this->assertEquals('pending', $order->fresh()->status);
        $this->assertStringContainsString('Automatically marked failed', $delivery->fresh()->failed_reason);
    }

    public function test_it_respects_custom_hours_option()
    {
        $rdc = RdcCenter::factory()->create();
        $driver = User::factory()->create(['rdc_center_id' => $rdc->id]);
        $vehicle = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
        $route = DeliveryRoute::factory()->create(['rdc_center_id' => $rdc->id, 'driver_id' => $driver->id, 'vehicle_id' => $vehicle->id, 'status' => 'in_transit']);
        $delivery = Delivery::factory()->create(['delivery_route_id' => $route->id, 'status' => 'in_transit', 'updated_at' => now()->subHours(48)]);

        Artisan::call('deliveries:process-timeouts --hours=72');
        $this->assertEquals('in_transit', $delivery->fresh()->status);

        Artisan::call('deliveries:process-timeouts --hours=24');
        $this->assertEquals('failed', $delivery->fresh()->status);
    }

    public function test_dry_run_shows_timed_out_deliveries_without_changes()
    {
        $rdc = RdcCenter::factory()->create();
        $driver = User::factory()->create(['rdc_center_id' => $rdc->id]);
        $vehicle = Vehicle::factory()->create(['rdc_center_id' => $rdc->id]);
        $route = DeliveryRoute::factory()->create(['rdc_center_id' => $rdc->id, 'driver_id' => $driver->id, 'vehicle_id' => $vehicle->id, 'status' => 'in_transit']);
        $delivery = Delivery::factory()->create(['delivery_route_id' => $route->id, 'status' => 'in_transit', 'updated_at' => now()->subHours(73)]);

        Artisan::call('deliveries:process-timeouts --dry-run');

        $this->assertEquals('in_transit', $delivery->fresh()->status);
    }
}
