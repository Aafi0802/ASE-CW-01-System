<?php
namespace Tests\Feature\Flows;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DebugOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirm_order_directly()
    {
        collect(['hq_admin', 'hq_manager', 'rdc_manager', 'rdc_clerk', 'logistics_officer', 'driver', 'retail_customer'])
            ->each(fn($r) => Role::firstOrCreate(['name'=>$r,'guard_name'=>'web']));
        Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
        $rdc = RdcCenter::factory()->create();
        $customer = User::factory()->create();
        $customer->assignRole('retail_customer');
        $clerk = User::factory()->create(['rdc_center_id'=>$rdc->id]);
        $clerk->assignRole('rdc_clerk');
        $product = Product::factory()->create(['price'=>100.00]);
        Inventory::factory()->create([
            'rdc_center_id'=>$rdc->id,'product_id'=>$product->id,
            'quantity_on_hand'=>100,'quantity_available'=>100,'quantity_reserved'=>0,
        ]);

        $orderService = app(OrderService::class);
        $order = $orderService->placeOrder($customer, [
            'rdc_center_id'=>$rdc->id,'delivery_address'=>'Test',
            'items'=>[['product_id'=>$product->id,'quantity'=>5]],
        ]);
        $this->assertEquals('pending', $order->status);

        try {
            $confirmed = $orderService->confirmOrder($order, $clerk);
            $this->assertEquals('confirmed', $confirmed->status);
        } catch (\Throwable $e) {
            $this->fail("confirmOrder threw: " . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
        }
    }
}
