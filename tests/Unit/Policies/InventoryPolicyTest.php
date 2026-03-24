<?php  // tests/Unit/Policies/InventoryPolicyTest.php
namespace Tests\Unit\Policies;

use App\Models\Inventory;
use App\Models\User;
use App\Models\RdcCenter;
use App\Policies\InventoryPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class InventoryPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'rdc_clerk']);
        Role::firstOrCreate(['name' => 'logistics_officer']);
    }

    public function test_rdc_clerk_can_adjust_inventory_in_their_rdc()
    {
        $rdc = RdcCenter::factory()->create();
        $clerk = User::factory()->create(['rdc_center_id' => $rdc->id]);
        $clerk->assignRole('rdc_clerk');
        $inventory = Inventory::factory()->create(['rdc_center_id' => $rdc->id]);

        $policy = new InventoryPolicy();
        $this->assertTrue($policy->adjust($clerk, $inventory));
    }

    public function test_logistics_officer_cannot_adjust_inventory()
    {
        $rdc = RdcCenter::factory()->create();
        $officer = User::factory()->create(['rdc_center_id' => $rdc->id]);
        $officer->assignRole('logistics_officer');
        $inventory = Inventory::factory()->create(['rdc_center_id' => $rdc->id]);

        $policy = new InventoryPolicy();
        $this->assertFalse($policy->adjust($officer, $inventory));
    }
}
