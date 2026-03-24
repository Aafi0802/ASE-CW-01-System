<?php // app/Services/InventoryService.php
namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function reserveStock(int $rdcId, int $productId, int $qty): void
    {
        DB::transaction(function () use ($rdcId, $productId, $qty) {
            $inventory = Inventory::where('rdc_center_id', $rdcId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($inventory->quantity_available < $qty) {
                throw new InsufficientStockException($productId, $rdcId, $qty, $inventory->quantity_available);
            }

            $inventory->decrement('quantity_available', $qty);
            $inventory->increment('quantity_reserved', $qty);
        });
    }

    public function releaseReservedStock(int $rdcId, int $productId, int $qty): void
    {
        DB::transaction(function () use ($rdcId, $productId, $qty) {
            $inventory = Inventory::where('rdc_center_id', $rdcId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            $inventory->increment('quantity_available', $qty);
            $inventory->decrement('quantity_reserved', $qty);
        });
    }

    public function commitStock(int $rdcId, int $productId, int $qty, string $refType, int $refId, int $performedBy): void
    {
        DB::transaction(function () use ($rdcId, $productId, $qty, $refType, $refId, $performedBy) {
            $inventory = Inventory::where('rdc_center_id', $rdcId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            $inventory->decrement('quantity_on_hand', $qty);
            $inventory->decrement('quantity_reserved', $qty);

            InventoryMovement::create([
                'rdc_center_id'    => $rdcId,
                'product_id'       => $productId,
                'type'             => 'sale',
                'quantity'         => -$qty,
                'reference_type'   => $refType,
                'reference_id'     => $refId,
                'user_id'          => $performedBy,
                'notes'            => 'Stock committed on dispatch',
            ]);
        });
    }

    public function receiveStock(int $rdcId, int $productId, int $qty, int $performedBy, string $notes = ''): void
    {
        DB::transaction(function () use ($rdcId, $productId, $qty, $performedBy, $notes) {
            $inventory = Inventory::where('rdc_center_id', $rdcId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            $inventory->increment('quantity_on_hand', $qty);
            $inventory->increment('quantity_available', $qty);

            InventoryMovement::create([
                'rdc_center_id'  => $rdcId,
                'product_id'     => $productId,
                'type'           => 'receipt',
                'quantity'       => $qty,
                'user_id'        => $performedBy,
                'notes'          => $notes,
            ]);
        });
    }

    public function adjustStock(int $rdcId, int $productId, int $newQty, int $performedBy, string $reason): void
    {
        DB::transaction(function () use ($rdcId, $productId, $newQty, $performedBy, $reason) {
            $inventory = Inventory::where('rdc_center_id', $rdcId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            $delta = $newQty - $inventory->quantity_on_hand;

            $inventory->update([
                'quantity_on_hand'  => $newQty,
                'quantity_available' => max(0, $inventory->quantity_available + $delta),
            ]);

            InventoryMovement::create([
                'rdc_center_id'  => $rdcId,
                'product_id'     => $productId,
                'type'           => 'adjustment',
                'quantity'       => $delta,
                'user_id'        => $performedBy,
                'notes'          => $reason,
            ]);
        });
    }

    public function getLowStockAlerts(int $rdcId = null): Collection
    {
        $query = Inventory::query();
        if ($rdcId) {
            $query->where('rdc_center_id', $rdcId);
        }
        return $query->whereColumn('quantity_available', '<=', 'reorder_level')
            ->with('product')
            ->orderByRaw('quantity_available / NULLIF(reorder_level, 0) ASC')
            ->get();
    }

    public function getStockReport(int $rdcId): array
    {
        $inventories = Inventory::where('rdc_center_id', $rdcId)->with('product')->get();

        $totalValue = $inventories->sum(fn($i) => $i->quantity_on_hand * ($i->product->cost_price ?? 0));

        return [
            'total_products'    => $inventories->count(),
            'total_value'       => round($totalValue, 2),
            'low_stock_count'   => $inventories->filter(fn($i) => $i->quantity_available <= $i->reorder_level)->count(),
            'out_of_stock_count' => $inventories->filter(fn($i) => $i->quantity_on_hand == 0)->count(),
            'items'             => Inventory::where('rdc_center_id', $rdcId)->with('product')->paginate(50),
        ];
    }
}
