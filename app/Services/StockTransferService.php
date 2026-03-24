<?php // app/Services/StockTransferService.php
namespace App\Services;

use App\Events\StockTransferApproved;
use App\Events\StockTransferCompleted;
use App\Events\StockTransferRequested;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidOrderStatusException;
use App\Models\Inventory;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class StockTransferService
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function requestTransfer(User $requestedBy, array $data): StockTransfer
    {
        if ($data['from_rdc_id'] === $data['to_rdc_id']) {
            throw new \InvalidArgumentException('Source and destination RDC cannot be the same.');
        }

        return DB::transaction(function () use ($requestedBy, $data) {
            $transfer = StockTransfer::create([
                'from_rdc_id'    => $data['from_rdc_id'],
                'to_rdc_id'      => $data['to_rdc_id'],
                'requested_by'   => $requestedBy->id,
                'status'         => 'pending',
                'notes'          => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                StockTransferItem::create([
                    'stock_transfer_id'  => $transfer->id,
                    'product_id'         => $item['product_id'],
                    'quantity_requested' => $item['quantity_requested'],
                    'quantity_sent'      => 0,
                    'quantity_received'  => 0,
                ]);
            }

            event(new StockTransferRequested($transfer));

            return $transfer->load('items.product');
        });
    }

    public function approveTransfer(StockTransfer $transfer, User $approvedBy): StockTransfer
    {
        if ($transfer->status !== 'pending') {
            throw new InvalidOrderStatusException('approve transfer', $transfer->status);
        }

        foreach ($transfer->items as $item) {
            $inventory = Inventory::where('rdc_center_id', $transfer->from_rdc_id)
                ->where('product_id', $item->product_id)
                ->first();

            if (!$inventory || $inventory->quantity_available < $item->quantity_requested) {
                throw new InsufficientStockException(
                    $item->product_id,
                    $transfer->from_rdc_id,
                    $item->quantity_requested,
                    $inventory?->quantity_available ?? 0
                );
            }

            // Reserve the stock
            $this->inventoryService->reserveStock(
                $transfer->from_rdc_id,
                $item->product_id,
                $item->quantity_requested
            );
        }

        $transfer->update([
            'status'      => 'approved',
            'approved_by' => $approvedBy->id,
            'approved_at' => now(),
        ]);

        event(new StockTransferApproved($transfer, $approvedBy));

        return $transfer->fresh();
    }

    public function dispatchTransfer(StockTransfer $transfer, User $dispatcher): StockTransfer
    {
        if ($transfer->status !== 'approved') {
            throw new InvalidOrderStatusException('dispatch transfer', $transfer->status);
        }

        return DB::transaction(function () use ($transfer, $dispatcher) {
            foreach ($transfer->items as $item) {
                $this->inventoryService->commitStock(
                    $transfer->from_rdc_id,
                    $item->product_id,
                    $item->quantity_requested,
                    'stock_transfer',
                    $transfer->id,
                    $dispatcher->id
                );

                $item->update(['quantity_sent' => $item->quantity_requested]);
            }

            $transfer->update([
                'status'        => 'in_transit',
                'dispatched_at' => now(),
                'dispatched_by' => $dispatcher->id,
            ]);

            return $transfer->fresh()->load('items.product');
        });
    }

    public function receiveTransfer(StockTransfer $transfer, User $receiver): StockTransfer
    {
        if ($transfer->status !== 'in_transit') {
            throw new InvalidOrderStatusException('receive transfer', $transfer->status);
        }

        return DB::transaction(function () use ($transfer, $receiver) {
            foreach ($transfer->items as $item) {
                $this->inventoryService->receiveStock(
                    $transfer->to_rdc_id,
                    $item->product_id,
                    $item->quantity_sent,
                    $receiver->id,
                    "Transfer #{$transfer->id} received"
                );

                $item->update(['quantity_received' => $item->quantity_sent]);
            }

            $transfer->update([
                'status'      => 'completed',
                'received_at' => now(),
                'received_by' => $receiver->id,
            ]);

            event(new StockTransferCompleted($transfer));

            return $transfer->fresh()->load('items.product');
        });
    }
}
