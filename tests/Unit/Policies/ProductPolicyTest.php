<?php  // tests/Unit/Policies/ProductPolicyTest.php
namespace Tests\Unit\Policies;

use App\Models\Product;
use App\Models\User;
use App\Policies\ProductPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class ProductPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'hq_admin']);
        Role::firstOrCreate(['name' => 'hq_manager']);
        Role::firstOrCreate(['name' => 'rdc_clerk']);
    }

    public function test_hq_admin_can_delete_product()
    {
        $admin = User::factory()->create();
        $admin->assignRole('hq_admin');
        $product = Product::factory()->create();

        $policy = new ProductPolicy();
        $this->assertTrue($policy->delete($admin, $product));
    }

    public function test_hq_manager_cannot_delete_product()
    {
        $manager = User::factory()->create();
        $manager->assignRole('hq_manager');
        $product = Product::factory()->create();

        $policy = new ProductPolicy();
        $this->assertFalse($policy->delete($manager, $product));
    }

    public function test_rdc_clerk_cannot_create_product()
    {
        $clerk = User::factory()->create();
        $clerk->assignRole('rdc_clerk');

        $policy = new ProductPolicy();
        $this->assertFalse($policy->create($clerk));
    }
}
