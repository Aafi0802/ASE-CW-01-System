<?php // app/Http/Controllers/Web/Staff/InventoryController.php
namespace App\Http\Controllers\Web\Staff;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\InventoryMovement;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(protected InventoryService $inventoryService) {}

    public function index(Request $request): View
    {
        $rdcId = auth()->user()->rdc_center_id;

        $query = Inventory::where('rdc_center_id', $rdcId)
                          ->with(['product.category'])
                          ->latest();

        if ($request->search) {
            $query->whereHas('product', fn($q) => $q->where('name', 'like', "%{$request->search}%")
                                                    ->orWhere('sku', 'like', "%{$request->search}%"));
        }

        if ($request->low_stock) {
            $query->whereColumn('quantity_available', '<=', 'reorder_level');
        }

        $inventories = $query->paginate(30)->withQueryString();

        return view('staff.inventory.index', compact('inventories'));
    }

    public function adjust(Request $request, Inventory $inventory): RedirectResponse
    {
        $this->authorize('adjust', $inventory);

        $request->validate([
            'new_quantity' => 'required|integer|min:0',
            'reason'       => 'required|string|max:500',
        ]);

        $this->inventoryService->adjustStock(
            $inventory->rdc_center_id, 
            $inventory->product_id, 
            $request->new_quantity, 
            auth()->id(), 
            $request->reason
        );

        return back()->with('success', "Stock for {$inventory->product->name} adjusted successfully.");
    }

    public function movements(Inventory $inventory): View
    {
        $this->authorize('viewMovements', $inventory);

        $movements = InventoryMovement::where('product_id', $inventory->product_id)
                                    ->where('rdc_center_id', $inventory->rdc_center_id)
                                    ->with('user')
                                    ->latest()
                                    ->paginate(30);

        return view('staff.inventory.movements', compact('inventory', 'movements'));
    }
}
