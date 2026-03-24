<?php // app/Http/Controllers/Web/Admin/ReportController.php
namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\RdcCenter;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function index(): View
    {
        $rdcCenters = RdcCenter::all();
        return view('admin.reports.index', compact('rdcCenters'));
    }

    public function sales(Request $request): View
    {
        $request->validate([
            'date_from'     => 'required|date',
            'date_to'       => 'required|date|after_or_equal:date_from',
            'rdc_center_id' => 'nullable|exists:rdc_centers,id',
        ]);

        $from = now()->parse($request->date_from)->startOfDay();
        $to   = now()->parse($request->date_to)->endOfDay();

        $data = $this->reportService->getSalesSummary($from, $to, $request->rdc_center_id);

        return view('admin.reports.sales', compact('data'));
    }

    public function inventory(Request $request): View
    {
        $data = $this->reportService->getInventorySummary($request->rdc_center_id);
        return view('admin.reports.inventory', compact('data'));
    }

    public function delivery(Request $request): View
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to'   => 'required|date|after_or_equal:date_from',
        ]);

        $from = now()->parse($request->date_from)->startOfDay();
        $to   = now()->parse($request->date_to)->endOfDay();

        $data = $this->reportService->getDeliveryPerformance($from, $to);

        return view('admin.reports.delivery', compact('data'));
    }

    public function export(Request $request): BinaryFileResponse
    {
        $request->validate([
            'date_from'     => 'required|date',
            'date_to'       => 'required|date|after_or_equal:date_from',
            'rdc_center_id' => 'nullable|exists:rdc_centers,id',
        ]);

        $from = now()->parse($request->date_from)->startOfDay();
        $to   = now()->parse($request->date_to)->endOfDay();

        return $this->reportService->exportSalesReport($from, $to, $request->rdc_center_id);
    }
}
