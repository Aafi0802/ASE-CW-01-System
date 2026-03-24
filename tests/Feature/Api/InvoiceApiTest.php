<?php // tests/Feature/Api/InvoiceApiTest.php

use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    $this->roleCustomer = Role::firstOrCreate(['name' => 'retail_customer', 'guard_name' => 'sanctum']);

    $this->user = User::factory()->create();
    $this->user->assignRole($this->roleCustomer);
});

it('customer can view their invoices', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id]);
    Invoice::factory()->create(['order_id' => $order->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson('/api/v1/invoices');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

it('customer can download invoice as PDF', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id]);
    $invoice = Invoice::factory()->create(['order_id' => $order->id]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->getJson("/api/v1/invoices/{$invoice->id}/download");

    $response->assertStatus(200)
        ->assertHeader('Content-Type', 'application/pdf');
});

it('customer can make a payment against an invoice', function () {
    $order = Order::factory()->create(['user_id' => $this->user->id]);
    $invoice = Invoice::factory()->create([
        'order_id'     => $order->id, 
        'total_amount' => 1000, 
        'amount_paid'  => 0,
        'status'       => 'pending'
    ]);

    $response = $this->actingAs($this->user, 'sanctum')
        ->postJson("/api/v1/invoices/{$invoice->id}/payments", [
            'method' => 'card',
            'amount' => 500,
            'transaction_reference' => 'TXN-123456'
        ]);

    $response->assertStatus(201)
        ->assertJsonPath('data.amount', '500.00');
});
