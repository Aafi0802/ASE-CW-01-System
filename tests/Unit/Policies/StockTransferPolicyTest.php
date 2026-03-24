<?php  // tests/Unit/Policies/StockTransferPolicyTest.php
namespace Tests\Unit\Policies;

use App\Models\StockTransfer;
use App\Models\User;
use App\Models\RdcCenter;
use App\Policies\StockTransferPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class StockTransferPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'rdc_manager']);
        Role::firstOrCreate(['name' => 'rdc_clerk']);
        Role::firstOrCreate(['name' => 'logistics_officer']);
    }

    public function test_rdc_manager_can_approve_outbound_transfer()
    {
        $rdc1 = RdcCenter::factory()->create();
        $rdc2 = RdcCenter::factory()->create();
        $manager = User::factory()->create(['rdc_center_id' => $rdc1->id]);
        $manager->assignRole('rdc_manager');
        $transfer = StockTransfer::factory()->create(['from_rdc_id' => $rdc1->id, 'to_rdc_id' => $rdc2->id, 'status' => 'pending']);

        $policy = new StockTransferPolicy();
        $this->assertTrue($policy->approve($manager, $transfer));
    }

    public function test_rdc_manager_cannot_approve_inbound_transfer()
    {
        $rdc1 = RdcCenter::factory()->create();
        $rdc2 = RdcCenter::factory()->create();
        $manager = User::factory()->create(['rdc_center_id' => $rdc2->id]);
        $manager->assignRole('rdc_manager');
        $transfer = StockTransfer::factory()->create(['from_rdc_id' => $rdc1->id, 'to_rdc_id' => $rdc2->id, 'status' => 'pending']);

        $policy = new StockTransferPolicy();
        $this->assertFalse($policy->approve($manager, $transfer));
    }

    public function test_logistics_officer_can_create_transfer()
    {
        $officer = User::factory()->create();
        $officer->assignRole('logistics_officer');

        $policy = new StockTransferPolicy();
        $this->assertTrue($policy->create($officer));
    }

    public function test_rdc_clerk_cannot_create_transfer()
    {
        $clerk = User::factory()->create();
        $clerk->assignRole('rdc_clerk');

        $policy = new StockTransferPolicy();
        $this->assertFalse($policy->create($clerk));
    }

    public function test_rdc_clerk_can_receive_inbound_transfer()
    {
        $rdc1 = RdcCenter::factory()->create();
        $rdc2 = RdcCenter::factory()->create();
        $clerk = User::factory()->create(['rdc_center_id' => $rdc2->id]);
        $clerk->assignRole('rdc_clerk');
        $transfer = StockTransfer::factory()->create(['from_rdc_id' => $rdc1->id, 'to_rdc_id' => $rdc2->id, 'status' => 'in_transit']);

        $policy = new StockTransferPolicy();
        $this->assertTrue($policy->receive($clerk, $transfer));
    }
}
