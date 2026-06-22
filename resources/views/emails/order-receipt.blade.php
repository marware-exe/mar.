<x-mail::message>
# Thank you for your order!

Your order has been placed successfully.

**Tracking Number:** {{ $order->tracking_number }}
**Total Price:** {{ number_format($order->total_price, 2) }} MAD
**Payment Method:** {{ $order->payment_method }}
**Status:** {{ $order->status }}

## Order Items
@foreach($order->items as $item)
- **{{ $item->product->name }}** (Qty: {{ $item->quantity }}) - {{ number_format($item->price, 2) }} MAD
@endforeach

We will email you once your package ships.

Thanks,<br>
The {{ config('app.name') }} Team
</x-mail::message>
