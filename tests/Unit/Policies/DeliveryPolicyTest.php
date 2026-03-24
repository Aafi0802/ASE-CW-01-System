<?php  // tests/Unit/Policies/DeliveryPolicyTest.php
namespace Tests\Unit\Policies;

use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\User;
use App\Policies\DeliveryPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class DeliveryPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'driver']);
    }

    public function test_driver_can_update_status_of_assigned_delivery()
    {
        $driver = User::factory()->create();
        $driver->assignRole('driver');
        $route = DeliveryRoute::factory()->create(['driver_id' => $driver->id]);
        $delivery = Delivery::factory()->create(['delivery_route_id' => $route->id, 'status' => 'scheduled']);

        $policy = new DeliveryPolicy();
        $this->assertTrue($policy->updateStatus($driver, $delivery));
    }

    public function test_driver_cannot_update_unassigned_delivery()
    {
        $driver1 = User::factory()->create();
        $driver2 = User::factory()->create();
        $driver1->assignRole('driver');
        $route = DeliveryRoute::factory()->create(['driver_id' => $driver2->id]);
        $delivery = Delivery::factory()->create(['delivery_route_id' => $route->id, 'status' => 'scheduled']);

        $policy = new DeliveryPolicy();
        $this->assertFalse($policy->updateStatus($driver1, $delivery));
    }
}
