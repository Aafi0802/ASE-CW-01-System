<x-mail::message>
# Order {{ $order->order_number }} Status Updated

Hello {{ $order->user->name }},

Good news! The status of your order **#{{ $order->order_number }}** has been updated to:

<x-mail::panel>
**Current Status:** {{ strtoupper($order->status) }}
</x-mail::panel>

You can track your order's real-time position and delivery history from the ISDN portal at any time.

<x-mail::button :url="route('orders.show', $order)">
View Order Progress
</x-mail::button>

Thank you for shopping with ISDN Distribution,  
{{ config('app.name') }}
</x-mail::message>
