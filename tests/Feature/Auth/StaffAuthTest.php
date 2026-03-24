<?php // tests/Feature/Auth/StaffAuthTest.php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'hq_admin',          'guard_name' => 'web']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'rdc_manager',       'guard_name' => 'web']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'rdc_clerk',         'guard_name' => 'web']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'logistics_officer', 'guard_name' => 'web']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'hq_manager',        'guard_name' => 'web']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'retail_customer',   'guard_name' => 'sanctum']);
});

it('shows the staff login page', function () {
    $this->get('/staff/login')->assertStatus(200);
});

it('logs in a valid rdc_clerk and redirects to orders', function () {
    $user = User::factory()->create(['password' => Hash::make('password')]);
    $user->assignRole('rdc_clerk');

    $this->post('/staff/login', [
        'email'    => $user->email,
        'password' => 'password',
    ])->assertRedirect('/staff/orders');

    $this->assertAuthenticatedAs($user, 'web');
});

it('logs in a valid hq_admin and redirects to admin dashboard', function () {
    $user = User::factory()->create(['password' => Hash::make('password')]);
    $user->assignRole('hq_admin');

    $this->post('/staff/login', [
        'email'    => $user->email,
        'password' => 'password',
    ])->assertRedirect('/admin/dashboard');

    $this->assertAuthenticatedAs($user, 'web');
});

it('rejects invalid credentials', function () {
    $user = User::factory()->create(['password' => Hash::make('password')]);
    $user->assignRole('hq_admin');

    $this->post('/staff/login', [
        'email'    => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest('web');
});

it('blocks a retail_customer from staff login', function () {
    // retail_customer role only exists in the sanctum guard
    // We attach it directly to bypass guard-resolution in assignRole()
    $retailRole = \Spatie\Permission\Models\Role::where('name', 'retail_customer')
        ->where('guard_name', 'sanctum')->first();
    $user = User::factory()->create(['password' => Hash::make('password')]);
    $user->roles()->attach($retailRole);
    $user->load('roles'); // reload relationship

    $this->post('/staff/login', [
        'email'    => $user->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest('web');
});

it('logs out successfully', function () {
    $user = User::factory()->create();
    $user->assignRole('hq_admin');
    $this->actingAs($user, 'web');

    $this->post('/staff/logout')->assertRedirect('/staff/login');
    $this->assertGuest('web');
});