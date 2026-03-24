<?php
use App\Models\User;
use App\Models\Product;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;

$rdcId = 1; // North RDC
$adminId = 1;
$hqId = 5; // Central HQ
$products = Product::limit(3)->get();

// 1. Create an INBOUND transfer (HQ -> North)
$t1 = StockTransfer::create([
    'from_rdc_id' => $hqId,
    'to_rdc_id' => $rdcId,
    'requested_by' => $adminId,
    'status' => 'dispatched', // View uses 'dispatched' or 'in_transit'?
    'notes' => 'Urgent replenishment of biscuits for Jaffna market branch'
]);
foreach($products as $p) {
    StockTransferItem::create([
        'stock_transfer_id' => $t1->id,
        'product_id' => $p->id,
        'quantity_requested' => 50,
        'quantity_sent' => 50
    ]);
}

// 2. Create another INBOUND (Awaiting Receipt)
$t2 = StockTransfer::create([
    'from_rdc_id' => $hqId,
    'to_rdc_id' => $rdcId,
    'requested_by' => $adminId,
    'status' => 'approved',
    'notes' => 'Reserved stock for monthly inventory cycle'
]);
foreach($products as $p) {
    StockTransferItem::create([
        'stock_transfer_id' => $t2->id,
        'product_id' => $p->id,
        'quantity_requested' => 20
    ]);
}

// 3. Create an OUTBOUND transfer (North -> South)
$t3 = StockTransfer::create([
    'from_rdc_id' => $rdcId,
    'to_rdc_id' => 2, // South
    'requested_by' => 7, // Clerk 1 North
    'status' => 'pending',
    'notes' => 'Returning excess inventory back to South Hub'
]);
StockTransferItem::create([
    'stock_transfer_id' => $t3->id,
    'product_id' => $products[0]->id,
    'quantity_requested' => 10
]);

echo "Stock Transfers populated successfully for North RDC.\n";
