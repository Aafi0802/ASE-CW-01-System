<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $sigHeader = (string) $request->header('Stripe-Signature');
        $secret = (string) config('services.stripe.webhook_secret');

        if ($secret === '') {
            return response()->json(['error' => 'Webhook secret not configured'], 500);
        }

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Invalid webhook signature'], 400);
        }

        if (($event->type ?? '') === 'checkout.session.completed') {
            $session = $event->data->object;

            $payment = Payment::query()
                ->where('stripe_checkout_session_id', $session->id)
                ->first();

            if ($payment && $payment->status !== 'Paid') {
                $payment->update([
                    'status' => 'Paid',
                    'paid_at' => now(),
                    'stripe_payment_intent_id' => $session->payment_intent ?? null,
                    'method' => 'stripe',
                ]);

                if ($payment->order && $payment->order->status === 'Pending') {
                    $payment->order->update(['status' => 'Confirmed']);
                }
            }
        }

        return response()->json(['received' => true]);
    }
}
