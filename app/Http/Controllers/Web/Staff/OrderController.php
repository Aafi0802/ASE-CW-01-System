<?php // app/Http/Controllers/Web/Staff/OrderController.php
namespace App\Http\Controllers\Web\Staff;

use App\Exceptions\InvalidOrderStatusException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\InvoiceService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected InvoiceService $invoiceService
    ) {}

    public function index(Request $request): View
    {
        $rdcId = auth()->user()->rdc_center_id;

        $filters = [
            'status'    => $request->status,
            'date_from' => $request->date_from,
            'date_to'   => $request->date_to,
            'search'    => $request->search,
        ];

        $orders = $this->orderService->getOrdersForRdc($rdcId, $filters)
                       ->withQueryString();

        return view('staff.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);

        $order->load([
            'orderItems.product', 
            'user', 
            'delivery.deliveryRoute.driver',
            'invoice', 
            'payments'
        ]);

        return view('staff.orders.show', compact('order'));
    }

    public function confirm(Order $order): RedirectResponse
    {
        $this->authorize('confirm', $order);

        try {
            $this->orderService->confirmOrder($order, auth()->user());
            $this->invoiceService->generateInvoice($order);
            return back()->with('success', "Order #{$order->order_number} confirmed and invoice generated.");
        } catch (InvalidOrderStatusException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Order $order): RedirectResponse
    {
        $this->authorize('cancel', $order);

        try {
            $this->orderService->cancelOrder($order, auth()->user());
            return back()->with('success', "Order #{$order->order_number} cancelled successfully.");
        } catch (InvalidOrderStatusException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function generateInvoice(Order $order): RedirectResponse
    {
        $this->authorize('generateInvoice', $order);

        if ($order->invoice) {
            return back()->with('warning', "Invoice already exists for this order.");
        }

        $this->invoiceService->generateInvoice($order);
        return back()->with('success', "Invoice generated for Order #{$order->order_number}.");
    }
}
