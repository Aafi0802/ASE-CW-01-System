<?php  // tests/Unit/Policies/ReturnRequestPolicyTest.php
namespace Tests\Unit\Policies;

use App\Models\ReturnRequest;
use App\Models\Order;
use App\Models\User;
use App\Models\RdcCenter;
use App\Policies\ReturnRequestPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class ReturnRequestPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'retail_customer']);
        Role::firstOrCreate(['name' => 'rdc_manager']);
    }

    public function test_customer_can_view_own_return_request()
    {
        $customer = User::factory()->create();
        $customer->assignRole('retail_customer');
        $return = ReturnRequest::factory()->create(['user_id' => $customer->id]);

        $policy = new ReturnRequestPolicy();
        $this->assertTrue($policy->view($customer, $return));
    }

    public function test_customer_cannot_view_others_return_request()
    {
        $customer1 = User::factory()->create();
        $customer2 = User::factory()->create();
        $customer1->assignRole('retail_customer');
        $return = ReturnRequest::factory()->create(['user_id' => $customer2->id]);

        $policy = new ReturnRequestPolicy();
        $this->assertFalse($policy->view($customer1, $return));
    }

    public function test_rdc_manager_can_review_return_for_order_in_their_rdc()
    {
        $rdc = RdcCenter::factory()->create();
        $manager = User::factory()->create(['rdc_center_id' => $rdc->id]);
        $manager->assignRole('rdc_manager');
        $order = Order::factory()->create(['rdc_center_id' => $rdc->id]);
        $return = ReturnRequest::factory()->create(['order_id' => $order->id, 'status' => 'pending']);

        $policy = new ReturnRequestPolicy();
        $this->assertTrue($policy->review($manager, $return));
    }
}
