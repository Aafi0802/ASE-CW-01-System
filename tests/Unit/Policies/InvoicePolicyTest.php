<?php  // tests/Unit/Policies/InvoicePolicyTest.php
namespace Tests\Unit\Policies;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use App\Policies\InvoicePolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class InvoicePolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'retail_customer']);
    }

    public function test_customer_can_view_own_invoice()
    {
        $customer = User::factory()->create();
        $customer->assignRole('retail_customer');
        $order = Order::factory()->create(['user_id' => $customer->id]);
        $invoice = Invoice::factory()->create(['order_id' => $order->id]);

        $policy = new InvoicePolicy();
        $this->assertTrue($policy->view($customer, $invoice));
    }

    public function test_customer_cannot_view_others_invoice()
    {
        $customer1 = User::factory()->create();
        $customer2 = User::factory()->create();
        $customer1->assignRole('retail_customer');
        $order = Order::factory()->create(['user_id' => $customer2->id]);
        $invoice = Invoice::factory()->create(['order_id' => $order->id]);

        $policy = new InvoicePolicy();
        $this->assertFalse($policy->view($customer1, $invoice));
    }
}
