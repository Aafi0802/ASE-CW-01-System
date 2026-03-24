<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\RdcCenter;
use App\Models\StockTransfer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransferController extends Controller
{
    public function index(): View
    {
        $transfers = StockTransfer::with(['product', 'fromRdcCenter', 'toRdcCenter', 'requestedBy', 'approvedBy'])
            ->latest()
            ->paginate(20);

        return view('isdn.transfers.index', compact('transfers'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')->get();
        $rdcCenters = RdcCenter::orderBy('code')->get();

        return view('isdn.transfers.create', compact('products', 'rdcCenters'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'from_rdc_center_id' => ['required', 'different:to_rdc_center_id', 'exists:rdc_centers,id'],
            'to_rdc_center_id' => ['required', 'exists:rdc_centers,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $data['requested_by'] = $request->user()->id;

        DB::transaction(function () use ($data) {
            $inventory = Inventory::lockForUpdate()
                ->where('rdc_center_id', $data['from_rdc_center_id'])
                ->where('product_id', $data['product_id'])
                ->first();

            if (! $inventory || $inventory->quantity < $data['quantity']) {
                abort(422, 'Insufficient stock at source RDC.');
            }

            StockTransfer::create($data);
        });

        return redirect()->route('stock-transfers.index')->with('status', 'Stock transfer requested.');
    }

    public function show(StockTransfer $stockTransfer): View
    {
        $stockTransfer->load(['product', 'fromRdcCenter', 'toRdcCenter', 'requestedBy', 'approvedBy']);

        return view('isdn.transfers.show', compact('stockTransfer'));
    }

    public function update(Request $request, StockTransfer $stockTransfer): RedirectResponse
    {
        $role = $request->user()->primaryRole?->slug;
        if (! in_array($role, ['admin', 'rdc_staff'], true)) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:Pending,Approved,Dispatched,Received,Cancelled'],
        ]);

        DB::transaction(function () use ($stockTransfer, $data, $request) {
            $from = $stockTransfer->fromRdcCenter;
            $to = $stockTransfer->toRdcCenter;

            if ($stockTransfer->status === 'Pending' && $data['status'] === 'Approved') {
                $stockTransfer->approved_by = $request->user()->id;
            }

            if ($stockTransfer->status === 'Approved' && $data['status'] === 'Dispatched') {
                $src = Inventory::lockForUpdate()
                    ->where('rdc_center_id', $from->id)
                    ->where('product_id', $stockTransfer->product_id)
                    ->firstOrFail();

                if ($src->quantity < $stockTransfer->quantity) {
                    abort(422, 'Insufficient stock at source RDC.');
                }

                $src->update(['quantity' => $src->quantity - $stockTransfer->quantity]);
            }

            if ($stockTransfer->status === 'Dispatched' && $data['status'] === 'Received') {
                $dst = Inventory::lockForUpdate()
                    ->firstOrCreate(
                        ['rdc_center_id' => $to->id, 'product_id' => $stockTransfer->product_id],
                        ['quantity' => 0, 'reorder_level' => 10]
                    );

                $dst->update(['quantity' => $dst->quantity + $stockTransfer->quantity]);
            }

            $stockTransfer->update($data);
        });

        return back()->with('status', 'Stock transfer updated.');
    }
}

