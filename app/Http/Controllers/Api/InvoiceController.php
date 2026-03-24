<?php // app/Http/Controllers/Api/InvoiceController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Services\InvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class InvoiceController extends Controller
{
    public function __construct(protected InvoiceService $invoiceService) {}

    public function index(): JsonResponse
    {
        $invoices = Invoice::whereHas('order', fn($q) => $q->where('user_id', auth()->id()))
            ->with('order')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return InvoiceResource::collection($invoices)->response();
    }

    public function show(int $id): JsonResponse
    {
        $invoice = Invoice::with(['order.orderItems.product', 'order.rdcCenter'])
            ->findOrFail($id);

        $this->authorize('view', $invoice);

        return (new InvoiceResource($invoice))->response();
    }

    public function download(int $id): Response
    {
        $invoice = Invoice::findOrFail($id);
        $this->authorize('download', $invoice);

        return $this->invoiceService->generatePdf($invoice);
    }
}
