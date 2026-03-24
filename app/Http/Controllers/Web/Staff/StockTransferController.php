<?php // app/Http/Controllers/Web/Staff/StockTransferController.php
namespace App\Http\Controllers\Web\Staff;

use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\StockTransfer;
use App\Services\StockTransferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockTransferController extends Controller
{
    public function __construct(protected StockTransferService $stockTransferService) {}

    public function index(Request $request): View
    {
        $user  = auth()->user();
        $query = StockTransfer::with(['fromRdc', 'toRdc', 'requestedBy', 'items']);

        if (!$user->hasRole('hq_manager')) {
            $query->where(fn($q) => $q->where('from_rdc_id', $user->rdc_center_id)
                                      ->orWhere('to_rdc_id', $user->rdc_center_id));
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->direction === 'inbound') {
            $query->where('to_rdc_id', $user->rdc_center_id);
        } elseif ($request->direction === 'outbound') {
            $query->where('from_rdc_id', $user->rdc_center_id);
        }

        $transfers = $query->latest()->paginate(20)->withQueryString();

        return view('staff.transfers.index', compact('transfers'));
    }

    public function create(): View
    {
        $user = auth()->user();
        $rdcCenters = RdcCenter::where('id', '!=', $user->rdc_center_id)->get();
        // Products with active inventory in our RDC
        $products = Product::whereHas('inventories', fn($q) => $q->where('rdc_center_id', $user->rdc_center_id)
                                                                 ->where('quantity_available', '>', 0))
                           ->get();

        return view('staff.transfers.create', compact('rdcCenters', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', StockTransfer::class);
        $rdcId = auth()->user()->rdc_center_id;
        
        $request->validate([
            'to_rdc_id'  => "required|exists:rdc_centers,id|different:{$rdcId}",
            'notes'      => 'nullable|string|max:1000',
            'items'      => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity_requested' => 'required|integer|min:1',
        ]);

        $this->stockTransferService->requestTransfer(auth()->user(), $request->only('to_rdc_id', 'notes', 'items'));

        return redirect()->route('staff.transfers.index')->with('success', "Stock transfer request submitted.");
    }

    public function show(StockTransfer $transfer): View
    {
        $this->authorize('view', $transfer);

        $transfer->load(['fromRdc', 'toRdc', 'requestedBy', 'approvedBy', 'items.product']);

        return view('staff.transfers.show', compact('transfer'));
    }

    public function approve(StockTransfer $transfer): RedirectResponse
    {
        $this->authorize('approve', $transfer);

        try {
            $this->stockTransferService->approveTransfer($transfer, auth()->user());
            return back()->with('success', "Transfer approved. Inventory reserved.");
        } catch (InsufficientStockException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Exception $e) {
             return back()->with('error', $e->getMessage());
        }
    }

    public function dispatch(StockTransfer $transfer): RedirectResponse
    {
        $this->authorize('dispatch', $transfer);

        try {
            $this->stockTransferService->dispatchTransfer($transfer, auth()->user());
            return back()->with('success', "Transfer dispatched. Stock deducted from inventory.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function receive(StockTransfer $transfer): RedirectResponse
    {
        $this->authorize('receive', $transfer);

        try {
            $this->stockTransferService->receiveTransfer($transfer, auth()->user());
            return back()->with('success', "Transfer received. Stock added to destination inventory.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
