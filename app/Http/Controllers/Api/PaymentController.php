<?php // app/Http/Controllers/Api/PaymentController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentResource;
use App\Models\Invoice;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService) {}

    public function store(Request $request, int $invoiceId): JsonResponse
    {
        $request->validate([
            'method'                => 'required|in:cash,card,online_gateway',
            'amount'                => 'required|numeric|min:0.01',
            'transaction_reference' => 'nullable|string|max:255',
        ]);

        $invoice = Invoice::whereHas('order', fn($q) => $q->where('user_id', auth()->id()))
            ->findOrFail($invoiceId);

        $payment = $this->paymentService->recordPayment($invoice, [
            'method'         => $request->method,
            'amount'         => $request->amount,
            'transaction_id' => $request->transaction_reference,
            'payment_date'   => now(),
        ]);

        return (new PaymentResource($payment->load('invoice.order')))->response()->setStatusCode(201);
    }
}
