<x-mail::message>
# {{ __('Hello!') }}

{{ __('Good news! The product you were waiting for ":name" is back in stock.', ['name' => $product->name]) }}

<x-mail::button :url="route('products.show', $product->slug)">
{{ __('View Product') }}
</x-mail::button>

{{ __('Thank you for shopping with us!') }}

{{ __('Thanks,') }}<br>
The {{ config('app.name') }} Team
</x-mail::message>
