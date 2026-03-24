<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RdcCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $role = auth()->user()?->primaryRole?->slug;
        if ($role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Global statistics
        $totalRevenue = Order::where('status', '!=', 'Cancelled')->sum('total_amount');
        $totalOrders = Order::count();
        $deliveredOrders = Order::where('status', 'Delivered')->count();

        // Sub Outlet (RDC) specific reports
        $outlets = RdcCenter::withCount('orders')->get()->map(function($outlet) {
            $outlet->revenue = Order::where('rdc_center_id', $outlet->id)
                ->where('status', '!=', 'Cancelled')
                ->sum('total_amount');
            
            $outlet->completed = Order::where('rdc_center_id', $outlet->id)
                ->where('status', 'Delivered')
                ->count();
                
            return $outlet;
        });

        return view('isdn.reports.index', compact('totalRevenue', 'totalOrders', 'deliveredOrders', 'outlets'));
    }
}
