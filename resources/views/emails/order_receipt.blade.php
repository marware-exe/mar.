<x-mail::message>
# {{ __('Order Receipt') }}

{{ __('Hi there,') }}

{{ __('Thank you for your purchase from Mar. Store! We have received your order') }} `#{{ $order->tracking_number }}`.

### {{ __('Order Summary') }}

<x-mail::table>
| {{ __('Product') }} | {{ __('Quantity') }} | {{ __('Price') }} |
| ------------- |:-------------:| --------:|
@foreach($order->items as $item)
| {{ $item->product->name }} | {{ $item->quantity }} | {{ number_format($item->price, 2) }} {{ __('MAD') }} |
@endforeach
</x-mail::table>

**{{ __('Total Price:') }}** {{ number_format($order->total_price, 2) }} {{ __('MAD') }}

{{ __('We will notify you once your order has been shipped. You can track your order using your tracking number:') }} **{{ $order->tracking_number }}**.

<x-mail::button :url="route('orders.track', ['tracking_number' => $order->tracking_number])">
{{ __('Track Order') }}
</x-mail::button>

{{ __('Thanks,') }}<br>
{{ __('Mar team') }}
</x-mail::message>
