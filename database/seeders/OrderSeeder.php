<?php

namespace Database\Seeders;

use App\Models\Delivery;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = User::query()->where('email', 'customer@isdn.test')->first();
        $rdc = RdcCenter::query()->first();
        if (! $customer || ! $rdc) {
            return;
        }

        $products = Product::query()->take(2)->get();
        if ($products->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($customer, $rdc, $products) {
            $order = Order::query()->create([
                'user_id' => $customer->id,
                'rdc_center_id' => $rdc->id,
                'order_number' => 'ORD-SEED-'.Str::upper(Str::random(8)),
                'status' => 'Confirmed',
                'total_amount' => 0,
            ]);

            $total = 0;
            foreach ($products as $product) {
                $qty = 2;
                $unit = (float) $product->effective_price;
                $line = $unit * $qty;
                $total += $line;

                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                    'line_total' => $line,
                ]);

                $inv = Inventory::query()
                    ->where('rdc_center_id', $rdc->id)
                    ->where('product_id', $product->id)
                    ->first();
                if ($inv) {
                    $inv->update(['quantity' => max(0, $inv->quantity - $qty)]);
                }
            }

            $order->update(['total_amount' => $total]);

            Payment::query()->create([
                'order_id' => $order->id,
                'amount' => $total,
                'method' => 'placeholder',
                'status' => 'Unpaid',
                'reference' => 'PAY-SEED-'.Str::upper(Str::random(8)),
            ]);

            Delivery::query()->create([
                'order_id' => $order->id,
                'tracking_code' => 'TRK-SEED-'.Str::upper(Str::random(8)),
                'status' => 'Scheduled',
                'scheduled_at' => now()->addHours(6),
            ]);
        });
    }
}
