<?php  // tests/Unit/Policies/OrderPolicyTest.php
namespace Tests\Unit\Policies;

use App\Models\Order;
use App\Models\User;
use App\Models\RdcCenter;
use App\Policies\OrderPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class OrderPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'hq_admin']);
        Role::firstOrCreate(['name' => 'rdc_clerk']);
        Role::firstOrCreate(['name' => 'retail_customer']);
    }

    public function test_customer_can_view_own_order()
    {
        $customer = User::factory()->create();
        $customer->assignRole('retail_customer');
        $order = Order::factory()->create(['user_id' => $customer->id]);

        $policy = new OrderPolicy();
        $this->assertTrue($policy->view($customer, $order));
    }

    public function test_customer_cannot_view_others_order()
    {
        $customer1 = User::factory()->create();
        $customer2 = User::factory()->create();
        $customer1->assignRole('retail_customer');
        $order = Order::factory()->create(['user_id' => $customer2->id]);

        $policy = new OrderPolicy();
        $this->assertFalse($policy->view($customer1, $order));
    }

    public function test_rdc_staff_can_view_order_in_their_rdc()
    {
        $rdc = RdcCenter::factory()->create();
        $staff = User::factory()->create(['rdc_center_id' => $rdc->id]);
        $staff->assignRole('rdc_clerk');
        $order = Order::factory()->create(['rdc_center_id' => $rdc->id]);

        $policy = new OrderPolicy();
        $this->assertTrue($policy->view($staff, $order));
    }

    public function test_rdc_staff_cannot_view_order_in_different_rdc()
    {
        $rdc1 = RdcCenter::factory()->create();
        $rdc2 = RdcCenter::factory()->create();
        $staff = User::factory()->create(['rdc_center_id' => $rdc1->id]);
        $staff->assignRole('rdc_clerk');
        $order = Order::factory()->create(['rdc_center_id' => $rdc2->id]);

        $policy = new OrderPolicy();
        $this->assertFalse($policy->view($staff, $order));
    }
}
