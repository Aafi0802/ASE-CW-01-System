<?php // app/Services/OrderService.php
namespace App\Services;

use App\Events\OrderCancelled;
use App\Events\OrderConfirmed;
use App\Events\OrderPlaced;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidOrderStatusException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function placeOrder(User $customer, array $data): Order
    {
        return DB::transaction(function () use ($customer, $data) {
            $rdcId = $data['rdc_center_id'];
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(Order::count() + 1, 6, '0', STR_PAD_LEFT);

            $subtotal       = 0;
            $discountAmount = 0;
            $itemsToCreate  = [];

            foreach ($data['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $qty     = (int) $item['quantity'];

                $this->inventoryService->reserveStock($rdcId, $product->id, $qty);

                $unitPrice = (float) $product->price;
                $lineTotal = $unitPrice * $qty;
                $lineDiscount = 0;

                if (!empty($item['promotion_id'])) {
                    $promotion = Promotion::find($item['promotion_id']);
                    if ($promotion && $promotion->is_active) {
                        if ($promotion->discount_type === 'percentage') {
                            $lineDiscount = $lineTotal * ($promotion->discount_value / 100);
                        } elseif (in_array($promotion->discount_type, ['fixed', 'fixed_amount'])) {
                            $lineDiscount = min($promotion->discount_value, $lineTotal);
                        }
                    }
                }

                $subtotal       += $lineTotal;
                $discountAmount += $lineDiscount;

                $itemsToCreate[] = [
                    'product_id' => $product->id,
                    'quantity'   => $qty,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal - $lineDiscount,
                ];
            }

            $totalAmount = max(0, $subtotal - $discountAmount);

            $order = Order::create([
                'order_number'    => $orderNumber,
                'user_id'         => $customer->id,
                'rdc_center_id'   => $rdcId,
                'status'          => 'pending',
                'subtotal'        => $subtotal,
                'discount_amount' => $discountAmount,
                'total_amount'    => $totalAmount,
                'delivery_address' => $data['delivery_address'] ?? null,
            ]);

            foreach ($itemsToCreate as $item) {
                OrderItem::create(array_merge($item, ['order_id' => $order->id]));
            }

            event(new OrderPlaced($order));

            return $order->load('orderItems.product');
        });
    }

    public function confirmOrder(Order $order, User $staff): Order
    {
        if ($order->status !== 'pending') {
            throw new InvalidOrderStatusException('confirm', $order->status);
        }

        $order->update(['status' => 'confirmed']);
        event(new OrderConfirmed($order, $staff));

        return $order->fresh();
    }

    public function cancelOrder(Order $order, User $actor): Order
    {
        if (!in_array($order->status, ['pending', 'confirmed'])) {
            throw new InvalidOrderStatusException('cancel', $order->status);
        }

        DB::transaction(function () use ($order) {
            foreach ($order->orderItems as $item) {
                $this->inventoryService->releaseReservedStock(
                    $order->rdc_center_id,
                    $item->product_id,
                    $item->quantity
                );
            }

            $order->update(['status' => 'cancelled']);
        });

        event(new OrderCancelled($order, $actor));

        return $order->fresh();
    }

    public function getOrdersForRdc(?int $rdcCenterId, array $filters = []): LengthAwarePaginator
    {
        $query = Order::query()
            ->with(['user', 'orderItems.product', 'delivery', 'rdcCenter']);

        if ($rdcCenterId) {
            $query->where('rdc_center_id', $rdcCenterId);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($sq) => $sq->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%"));
            });
        }

        return $query->latest()->paginate(20);
    }

    public function getCustomerOrders(User $customer, array $filters = []): LengthAwarePaginator
    {
        $query = Order::where('user_id', $customer->id)
            ->with(['orderItems.product', 'delivery', 'invoice']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate(15);
    }
}
