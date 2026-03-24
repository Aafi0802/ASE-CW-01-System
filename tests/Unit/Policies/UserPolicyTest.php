<?php  // tests/Unit/Policies/UserPolicyTest.php
namespace Tests\Unit\Policies;

use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Spatie\Permission\Models\Role;

class UserPolicyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'hq_admin']);
    }

    public function test_hq_admin_can_delete_other_user()
    {
        $admin = User::factory()->create();
        $admin->assignRole('hq_admin');
        $user = User::factory()->create();

        $policy = new UserPolicy();
        $this->assertTrue($policy->delete($admin, $user));
    }

    public function test_hq_admin_cannot_delete_self()
    {
        $admin = User::factory()->create();
        $admin->assignRole('hq_admin');

        $policy = new UserPolicy();
        $this->assertFalse($policy->delete($admin, $admin));
    }
}
