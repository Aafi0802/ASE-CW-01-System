<?php // app/Services/ReturnService.php
namespace App\Services;

use App\Events\ReturnApproved;
use App\Events\ReturnRejected;
use App\Events\ReturnRequested;
use App\Exceptions\InvalidOrderStatusException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ReturnItem;
use App\Models\ReturnRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReturnService
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function submitReturn(Order $order, User $customer, array $data): ReturnRequest
    {
        if ($order->status !== 'delivered') {
            throw new InvalidOrderStatusException('submit return for', $order->status);
        }

        $delivery = $order->delivery;
        if (!$delivery || !$delivery->delivered_at || Carbon::parse($delivery->delivered_at)->addDays(7)->isPast()) {
            throw new \InvalidArgumentException('Return window of 7 days has expired.');
        }

        return DB::transaction(function () use ($order, $customer, $data) {
            $return = ReturnRequest::create([
                'order_id'     => $order->id,
                'user_id'      => $customer->id,
                'reason'       => $data['reason'],
                'status'       => 'pending',
            ]);

            foreach ($data['items'] as $item) {
                $orderItem = OrderItem::findOrFail($item['order_item_id']);
                ReturnItem::create([
                    'return_request_id' => $return->id,
                    'order_item_id'     => $item['order_item_id'],
                    'product_id'        => $orderItem->product_id,
                    'quantity'          => $item['quantity'],
                    'condition'         => $item['condition'],
                ]);
            }

            event(new ReturnRequested($return));

            return $return->load('items');
        });
    }

    public function reviewReturn(ReturnRequest $return, User $reviewer, string $decision, string $notes = ''): ReturnRequest
    {
        return DB::transaction(function () use ($return, $reviewer, $decision, $notes) {
            if ($decision === 'approved') {
                $return->update(['status' => 'approved']);

                foreach ($return->items as $returnItem) {
                    if ($returnItem->condition !== 'damaged') {
                        $orderItem = $returnItem->orderItem;
                        $rdcId     = $return->order->rdc_center_id;

                        $this->inventoryService->receiveStock(
                            $rdcId,
                            $orderItem->product_id,
                            $returnItem->quantity,
                            $reviewer->id,
                            'Return approved'
                        );
                    }
                }

                event(new ReturnApproved($return, $reviewer));
            } else {
                $return->update([
                    'status'         => 'rejected',
                    'reviewer_notes' => $notes,
                ]);

                event(new ReturnRejected($return, $reviewer));
            }

            $return->update([
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ]);

            return $return->fresh()->load('items');
        });
    }
}
