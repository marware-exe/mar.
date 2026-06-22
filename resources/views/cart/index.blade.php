<x-app-layout>
    
    <div class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6 sm:p-8">
        <h2 class="text-xl font-bold tracking-tight uppercase border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-6">{{ __('Shopping Cart') }}</h2>

        @if($groupedItems->isEmpty())
            <div class="py-20 flex flex-col justify-center items-center text-center">
                <svg class="w-16 h-16 text-gray-300 dark:text-gray-700 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <h3 class="text-sm font-bold uppercase tracking-widest text-[#1a1a1a] dark:text-[#f3f3f3] mb-1">{{ __('Your cart is empty') }}</h3>
                <p class="text-xs text-gray-400 mb-6 font-medium">{{ __('Add items from the store to proceed.') }}</p>
                <a href="{{ route('products.index') }}" class="bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] px-8 py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">{{ __('Shop Collection') }}</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Cart Items List (Grouped by Vendor) -->
                <div class="lg:col-span-2 space-y-8">
                    @foreach($groupedItems as $sellerName => $items)
                        <div class="border border-[#e5e5e5] dark:border-[#262626] p-4 bg-gray-50/55 dark:bg-[#151515]/30">
                            <!-- Seller Header -->
                            <div class="flex items-center space-x-2 border-b border-[#e5e5e5] dark:border-[#262626] pb-2 mb-4">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">{{ __('Shipped by:') }}</span>
                                <span class="text-xs font-bold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ $sellerName }}</span>
                            </div>

                            <!-- Items under this seller -->
                            <div class="space-y-4">
                                @foreach($items as $item)
                                    @php $product = $item['product']; @endphp
                                    <div class="flex gap-4 items-center">
                                        
                                        <!-- Product Image -->
                                        <div class="w-16 h-20 bg-gray-100 dark:bg-[#1e1e1e] flex-shrink-0 overflow-hidden border border-[#e5e5e5] dark:border-[#262626]">
                                            @if($product->hasMedia('gallery'))
                                                <img src="{{ $product->getFirstMediaUrl('gallery') }}" class="w-full h-full object-cover" alt="{{ $product->name }}">
                                            @else
                                                <div class="w-full h-full flex justify-center items-center text-gray-400 text-xs">Mar.</div>
                                            @endif
                                        </div>

                                        <!-- Product Meta -->
                                        <div class="flex-grow min-w-0">
                                            <h4 class="text-xs font-bold uppercase tracking-tight text-[#1a1a1a] dark:text-[#f3f3f3] truncate">
                                                <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                            </h4>
                                            <p class="text-[9px] uppercase tracking-wider text-gray-400 mb-1">{{ $product->brand }}</p>
                                            <p class="text-xs font-bold">{{ number_format($item['price'], 2) }} MAD</p>
                                        </div>

                                        <!-- Quantity Controls Form -->
                                        <div class="flex items-center space-x-2">
                                            <form action="{{ route('cart.update', $product->id) }}" method="POST" class="flex items-center m-0">
                                                @csrf
                                                <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" class="px-2 py-1 bg-gray-100 dark:bg-[#1e1e1e] hover:bg-gray-200 border border-gray-200 dark:border-[#262626] text-xs font-bold focus:outline-none">-</button>
                                                <span class="px-3 py-1 bg-white dark:bg-black border-y border-gray-200 dark:border-[#262626] text-xs font-bold">{{ $item['quantity'] }}</span>
                                                <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" class="px-2 py-1 bg-gray-100 dark:bg-[#1e1e1e] hover:bg-gray-200 border border-gray-200 dark:border-[#262626] text-xs font-bold focus:outline-none">+</button>
                                            </form>
                                        </div>

                                        <!-- Subtotal and Remove -->
                                        <div class="text-right pl-4">
                                            <p class="text-xs font-bold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ number_format($item['subtotal'], 2) }} MAD</p>
                                            <form action="{{ route('cart.remove', $product->id) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="text-[9px] font-bold text-gray-400 hover:text-red-500 uppercase tracking-widest mt-1">{{ __('Remove') }}</button>
                                            </form>
                                        </div>

                                    </div>
                                    @if(!$loop->last)
                                        <hr class="border-gray-200 dark:border-[#222]">
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div>
                    <div class="border border-[#e5e5e5] dark:border-[#262626] p-6 bg-gray-50 dark:bg-[#151515] sticky top-24">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-[#1a1a1a] dark:text-[#f3f3f3] border-b border-[#e5e5e5] dark:border-[#262626] pb-3 mb-4">{{ __('Summary') }}</h3>
                        
                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between">
                                <span class="text-gray-500">{{ __('Subtotal') }}</span>
                                <span class="font-bold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ number_format($total, 2) }} MAD</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">{{ __('Shipping') }}</span>
                                <span class="text-green-500 font-bold uppercase tracking-wider">{{ __('Free (Mar Express)') }}</span>
                            </div>
                            <hr class="border-gray-200 dark:border-[#262626]">
                            <div class="flex justify-between text-sm">
                                <span class="font-bold uppercase tracking-widest text-gray-500">{{ __('Total') }}</span>
                                <span class="font-extrabold text-lg text-[#1a1a1a] dark:text-[#f3f3f3]">{{ number_format($total, 2) }} MAD</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="block text-center mt-6 w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                            {{ __('Proceed to Checkout') }}
                        </a>
                    </div>
                </div>

            </div>
        @endif
    </div>

</x-app-layout>
