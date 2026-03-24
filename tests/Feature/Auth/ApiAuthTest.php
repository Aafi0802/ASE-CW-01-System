<?php // tests/Feature/Auth/ApiAuthTest.php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'driver',          'guard_name' => 'sanctum']);
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'rdc_clerk',       'guard_name' => 'web']);
});

it('registers a new retail customer via API', function () {
    $response = $this->postJson('/api/auth/register', [
        'name'                  => 'Test Customer',
        'email'                 => 'test@newcustomer.com',
        'password'              => 'Password@123',
        'password_confirmation' => 'Password@123',
        'phone'                 => '+94770000000',
        'business_name'         => 'Test Store',
        'address'               => '123 Test Street',
    ]);

    $response->assertStatus(201)
             ->assertJsonStructure(['user', 'token']);
});

it('logs in a retail customer via API', function () {
    $user = User::factory()->create(['password' => Hash::make('Password@123')]);
    $user->assignRole(\Spatie\Permission\Models\Role::where('name', 'retail_customer')->where('guard_name', 'sanctum')->first());

    $response = $this->postJson('/api/auth/login', [
        'email'       => $user->email,
        'password'    => 'Password@123',
        'device_name' => 'TestDevice',
    ]);

    $response->assertStatus(200)
             ->assertJsonStructure(['token', 'role']);
});

it('blocks a staff user from API login', function () {
    $user = User::factory()->create(['password' => Hash::make('Password@123')]);
    $user->assignRole('rdc_clerk'); // web guard — not allowed on API

    $response = $this->postJson('/api/auth/login', [
        'email'       => $user->email,
        'password'    => 'Password@123',
        'device_name' => 'TestDevice',
    ]);

    $response->assertStatus(403);
});

it('returns authenticated user on /api/auth/me', function () {
    $user = User::factory()->create();
    $user->assignRole(\Spatie\Permission\Models\Role::where('name', 'retail_customer')->where('guard_name', 'sanctum')->first());
    Sanctum::actingAs($user, ['retail_customer']);

    $this->getJson('/api/auth/me')
         ->assertStatus(200)
         ->assertJsonStructure(['user', 'role']);
});

it('logs out via API and invalidates token', function () {
    $user  = User::factory()->create();
    $user->assignRole(\Spatie\Permission\Models\Role::where('name', 'retail_customer')->where('guard_name', 'sanctum')->first());
    $token = $user->createToken('test_token', ['retail_customer'])->plainTextToken;

    $this->withHeaders(['Authorization' => "Bearer $token"])
         ->postJson('/api/auth/logout')
         ->assertStatus(200);

    // Verify the token record is gone from DB
    $this->assertDatabaseMissing('personal_access_tokens', [
        'tokenable_id' => $user->id,
        'name'         => 'test_token',
    ]);
});