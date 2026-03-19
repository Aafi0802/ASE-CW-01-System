<?php

namespace App\Http\Controllers;

use App\Models\ReturnRequest;
use App\Models\Order;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturnRequestController extends Controller
{
    public function index()
    {
        $requests = ReturnRequest::with(['order.user', 'product'])->latest()->paginate(10);
        return view('isdn.returns.index', compact('requests'));
    }

    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $order->returnRequests()->create($data);

        return back()->with('status', 'Log: Return request captured for administrative review.');
    }

    public function updateStatus(Request $request, ReturnRequest $returnRequest)
    {
        $data = $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        DB::transaction(function() use ($returnRequest, $data) {
            $returnRequest->update($data);

            if ($data['status'] === 'Approved') {
                $inventory = Inventory::where('rdc_center_id', $returnRequest->order->rdc_center_id)
                    ->where('product_id', $returnRequest->product_id)
                    ->first();
                
                if ($inventory) {
                    $inventory->increment('quantity', $returnRequest->quantity);
                }
            }
        });

        return back()->with('status', 'Inventory adjusted and request processed.');
    }
}
