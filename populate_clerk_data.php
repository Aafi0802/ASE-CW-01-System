<?php
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Inventory;
use App\Models\StockTransfer;
use Illuminate\Support\Str;

$rdcId = 1; // North RDC
$customer = User::where('role_id', 7)->first();
$products = Product::limit(10)->get();

// 1. Inventory
foreach($products as $p) {
    Inventory::updateOrCreate(
        ['rdc_center_id' => $rdcId, 'product_id' => $p->id],
        ['quantity_on_hand' => 250, 'low_stock_threshold' => 20]
    );
}

// 2. Orders for North Clerk to Process
// Pending Orders
Order::create([
    'user_id' => $customer->id,
    'rdc_center_id' => $rdcId,
    'order_number' => 'ORD-N-2026-001',
    'status' => 'pending',
    'total_amount' => 4500,
    'delivery_address' => 'Vembadi, Jaffna, Sri Lanka'
]);
Order::create([
    'user_id' => $customer->id,
    'rdc_center_id' => $rdcId,
    'order_number' => 'ORD-N-2026-002',
    'status' => 'pending',
    'total_amount' => 12500,
    'delivery_address' => 'Point Pedro Road, Jaffna'
]);

// One recently confirmed but needs dispatching/logistics
Order::create([
    'user_id' => $customer->id,
    'rdc_center_id' => $rdcId,
    'order_number' => 'ORD-N-CONF-001',
    'status' => 'confirmed',
    'total_amount' => 75.50,
    'delivery_address' => 'A9 Highway Junction, Kilinochchi'
]);

// 3. Stock Transfers (The Clerk's view)
// Incoming In-Transit (Clerk can click "Receive")
StockTransfer::create([
    'from_rdc_id' => 5, // Central
    'to_rdc_id' => $rdcId,
    'sender_id' => 1,
    'status' => 'in_transit',
    'transfer_date' => now()->subDays(1),
    'notes' => 'Bulk restock for Q1 seasonal demand in Jaffna region'
]);

// Received History
StockTransfer::create([
    'from_rdc_id' => 5,
    'to_rdc_id' => $rdcId,
    'sender_id' => 1,
    'status' => 'received',
    'transfer_date' => now()->subDays(5),
    'received_at' => now()->subDay(),
    'notes' => 'Initial inventory pulse for branch setup'
]);

echo "Data populated successfully for North RDC Clerk.\n";
