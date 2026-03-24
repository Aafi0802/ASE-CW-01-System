<?php // tests/Unit/Services/ReportServiceTest.php

use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use App\Services\ReportService;
use Carbon\Carbon;

beforeEach(function () {
    $this->service = app(ReportService::class);
});

it('calculates sales summary for an RDC', function () {
    $rdc   = RdcCenter::factory()->create();
    Order::factory()->count(2)->create([
        'rdc_center_id' => $rdc->id, 
        'status' => 'delivered', 
        'total_amount' => 1000.00,
        'created_at' => now(),
    ]);

    $summary = $this->service->getSalesSummary(now()->subDay(), now()->addDay(), $rdc->id);

    expect($summary['total_orders'])->toBe(2)
        ->and((float)$summary['total_revenue'])->toBe(2000.00); 
});

it('returns inventory summary', function () {
    $rdc   = RdcCenter::factory()->create(['name' => 'Colombo RDC']);
    $p1 = Product::factory()->create();
    Inventory::factory()->create([
        'rdc_center_id'      => $rdc->id, 
        'product_id'         => $p1->id, 
        'quantity_on_hand'   => 50,
        'quantity_available' => 45,
    ]);

    $summaries = $this->service->getInventorySummary($rdc->id);

    expect($summaries)->toHaveCount(1)
        ->and($summaries[0]['rdc_name'])->toBe('Colombo RDC');
});
