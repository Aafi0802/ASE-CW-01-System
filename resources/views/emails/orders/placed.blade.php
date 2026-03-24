<x-mail::message>
# Order {{ $order->order_number }} Confirmation

Thank you for your order. Here is a summary of your purchase.

**RDC Centre:** {{ $order->rdcCenter?->code ?? '-' }}  
**Status:** {{ $order->status }}  
**Total:** {{ number_format($order->total_amount, 2) }}

## Items

@foreach($order->orderItems as $item)
- {{ $item->product->name }} &times; {{ $item->quantity }} @ {{ number_format($item->unit_price, 2) }} = {{ number_format($item->line_total, 2) }}
@endforeach

You can view your order online at any time from the ISDN portal.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
