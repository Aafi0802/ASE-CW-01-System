<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public static function sendOrderStatusUpdate(Order $order)
    {
        $user = $order->user;
        $status = $order->status;
        
        // Log locally (simulating real SMS/Email)
        Log::info("NOTIFICATION to [{$user->email}]: Your order #{$order->order_number} is now {$status}.");
        
        // Configuration endpoint for Mailer (requires .env config)
        try {
            // Mail::to($user->email)->send(new \App\Mail\OrderStatusMail($order));
        } catch (\Exception $e) {
            Log::error("Failed to send email to {$user->email}");
        }
        
        // SMS Integration Point
        if ($status === 'Shipped') {
            Log::info("SMS ALERT to [{$user->phone}]: Your order #{$order->order_number} is Out for Delivery.");
        }
    }
}
