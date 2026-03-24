<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Stripe\Checkout\Session as StripeCheckoutSession;
use Stripe\Stripe;

class StripeCheckoutController extends Controller
{
    public function checkout(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        if (! $user?->hasRole('retail_customer') || $order->user_id !== $user->id) {
            abort(403);
        }

        $order->load('payment');

        if (! $order->payment) {
            abort(422, 'No payment record found for this order.');
        }

        if ($order->payment->status === 'Paid') {
            return redirect()->route('orders.invoice', $order)->with('status', 'This order is already paid.');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        $amountCents = (int) round(((float) $order->payment->amount) * 100);

       
        if ($amountCents < 20000) { 
            return back()->withErrors(['stripe' => 'Online payments are only available for orders above Rs. 200.00. Please pay the driver in cash upon delivery.']);
        }

        $session = StripeCheckoutSession::create([
            'mode' => 'payment',
            'payment_method_types' => ['card'],
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => 'lkr',
                    'unit_amount' => $amountCents,
                    'product_data' => [
                        'name' => 'ISDN Order '.$order->order_number,
                    ],
                ],
            ]],
            'customer_email' => $user->email,
            'success_url' => route('orders.pay.stripe.success', $order).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('orders.pay.stripe.cancel', $order),
            'metadata' => [
                'order_id' => (string) $order->id,
                'payment_id' => (string) $order->payment->id,
                'order_number' => (string) $order->order_number,
            ],
        ]);

        $order->payment->update([
            'method' => 'stripe',
            'stripe_checkout_session_id' => $session->id,
            'checkout_started_at' => now(),
        ]);

        return redirect()->away($session->url);
    }

    public function success(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        if (! $user?->hasRole('retail_customer') || $order->user_id !== $user->id) {
            abort(403);
        }

        $sessionId = $request->query('session_id');
        if ($sessionId && $order->payment && $order->payment->status !== 'Paid') {
            try {
                Stripe::setApiKey(config('services.stripe.secret'));
                $session = StripeCheckoutSession::retrieve($sessionId);

                if ($session->payment_status === 'paid') {
                    $order->payment->update([
                        'status' => 'Paid',
                        'paid_at' => now(),
                        'stripe_payment_intent_id' => $session->payment_intent ?? null,
                        'method' => 'stripe',
                    ]);

                    if ($order->status === 'Pending') {
                        $order->update(['status' => 'Confirmed']);
                    }
                }
            } catch (\Exception $e) {
            }
        }

        return redirect()->route('orders.invoice', $order)->with('status', 'Payment confirmed successfully!');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        if (! $user?->hasRole('retail_customer') || $order->user_id !== $user->id) {
            abort(403);
        }

        return redirect()->route('orders.invoice', $order)->with('status', 'Payment cancelled.');
    }
}
