<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Models\RdcCenter;
use App\Models\Product;
use Carbon\Carbon;
use Faker\Factory as Faker;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('en_US');
        $customers = User::whereHas('role', function($q){ $q->where('name', 'retail_customer'); })->get();
        if ($customers->isEmpty()) return;

        $rdcs = RdcCenter::all();
        if ($rdcs->isEmpty()) return;

        $products = Product::all();
        if ($products->isEmpty()) return;

        $statuses = array_merge(
            array_fill(0, 10, 'delivered'),
            array_fill(0, 10, 'dispatched'),
            array_fill(0, 10, 'processing'),
            array_fill(0, 10, 'confirmed'),
            array_fill(0, 5, 'pending'),
            array_fill(0, 5, 'cancelled')
        );

        shuffle($statuses);

        for ($i = 0; $i < 50; $i++) {
            $customer = $customers->random();
            $rdc = $rdcs->random();
            $status = $statuses[$i];
            $createdAt = Carbon::now()->subDays(rand(1, 60));

            $order = Order::create([
                'order_number' => 'ORD-' . $createdAt->format('Ymd') . '-' . sprintf('%06d', $i + 1),
                'user_id' => $customer->id,
                'rdc_center_id' => $rdc->id,
                'status' => $status,
                'total_amount' => 0,
                'delivery_lat' => $rdc->latitude + (rand(-100, 100) / 10000),
                'delivery_lng' => $rdc->longitude + (rand(-100, 100) / 10000),
            ]);

            \DB::table('orders')->where('id', $order->id)->update([
                'delivery_address' => $faker->address,
                'created_at' => $createdAt,
            ]);

            $subtotal = 0;
            $itemsCount = rand(2, 5);
            for ($j = 0; $j < $itemsCount; $j++) {
                $product = $products->random();
                $qty = rand(1, 10);
                $price = $product->price;
                $lineTotal = $qty * $price;
                $subtotal += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'line_total' => $lineTotal,
                ]);
            }

            $order->total_amount = $subtotal;
            $order->save();
            \DB::table('orders')->where('id', $order->id)->update(['subtotal' => $subtotal, 'discount_amount' => 0]);

            if ($status === 'delivered') {
                Payment::create([
                    'order_id' => $order->id,
                    'amount' => $order->total_amount,
                    'method' => $faker->randomElement(['cash', 'card', 'online_gateway']),
                    'status' => 'Paid',
                ]);
                \DB::table('payments')->where('order_id', $order->id)->update(['paid_at' => (clone $createdAt)->addDays(2)]);
            }
        }
    }
}
