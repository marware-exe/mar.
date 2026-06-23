<x-app-layout>
    
    @php
        $statusSteps = [
            'Order Placed' => ['label' => 'Placed', 'step' => 1],
            'Processing' => ['label' => 'Processing', 'step' => 2],
            'Shipped' => ['label' => 'Shipped', 'step' => 3],
            'Out for Delivery' => ['label' => 'Out for Delivery', 'step' => 4],
            'Delivered' => ['label' => 'Delivered', 'step' => 5],
        ];
        
        $currentStep = $statusSteps[$order->status]['step'] ?? 1;
    @endphp

    <div class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6 sm:p-8 max-w-3xl mx-auto">
        <div class="border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-8 flex justify-between items-center">
            <div>
                <span class="text-[9px] font-bold uppercase tracking-widest text-gray-400">Mar Express Delivery</span>
                <h2 class="text-xl font-bold uppercase tracking-wider text-[#1a1a1a] dark:text-[#f3f3f3] mt-1">Order #{{ $order->tracking_number }}</h2>
            </div>
            <div class="text-right">
                <span class="bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] px-3 py-1 text-[9px] font-bold uppercase tracking-wider">
                    {{ $order->status }}
                </span>
            </div>
        </div>

        <!-- Visual Step Tracker Timeline -->
        <div class="mb-12 py-4">
            <div class="flex items-center justify-between relative">
                
                <!-- Background Connection Line -->
                <div class="absolute left-0 right-0 top-1/2 -translate-y-1/2 h-1 bg-gray-200 dark:bg-gray-800 z-0"></div>
                <!-- Active Connection Line -->
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-green-500 z-0 transition-all duration-500" 
                     style="width: {{ (($currentStep - 1) / 4) * 100 }}%"></div>

                <!-- Steps -->
                @foreach($statusSteps as $statusName => $meta)
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center font-bold text-xs transition-all duration-300
                             {{ $currentStep >= $meta['step'] 
                                 ? 'bg-green-500 border-green-500 text-white' 
                                 : 'bg-white dark:bg-[#121212] border-gray-300 dark:border-gray-700 text-gray-400' }}">
                            @if($currentStep > $meta['step'])
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                            @else
                                {{ $meta['step'] }}
                            @endif
                        </div>
                        <span class="text-[9px] font-bold uppercase tracking-wider mt-2 bg-white dark:bg-[#121212] px-1 
                             {{ $currentStep >= $meta['step'] ? 'text-green-600 dark:text-green-400 font-extrabold' : 'text-gray-400' }}">
                            {{ $meta['label'] }}
                        </span>
                    </div>
                @endforeach

            </div>
        </div>

        <!-- Order Information Details -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-xs border-t border-[#e5e5e5] dark:border-[#262626] pt-8">
            
            <!-- Shipping Details -->
            <div>
                <h3 class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-3">Delivery Address</h3>
                @php $addr = $order->shipping_address; @endphp
                <p class="font-bold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ $addr['name'] }}</p>
                <p class="text-gray-500 mt-1">
                    {{ $addr['address_line1'] }}<br>
                    @if($addr['address_line2']){{ $addr['address_line2'] }}<br>@endif
                    {{ $addr['city'] }}, {{ $addr['postal_code'] }}<br>
                    {{ $addr['country'] }}
                </p>
                <div class="mt-4 pt-4 border-t border-gray-150 dark:border-[#222]">
                    <span class="text-[9px] font-bold uppercase tracking-widest text-gray-400 block mb-1">Carrier Name</span>
                    <span class="font-semibold text-gray-600 dark:text-gray-400">Mar Express (In-House)</span>
                </div>
            </div>

            <!-- Items summary -->
            <div>
                <h3 class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-3">Items in Package</h3>
                <div class="space-y-3 mb-4">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600 dark:text-gray-400">
                                <strong class="text-[#1a1a1a] dark:text-[#f3f3f3]">{{ $item->product->name }}</strong> (Qty: {{ $item->quantity }})
                            </span>
                            <span class="font-bold">{{ number_format($item->price, 2) }} MAD</span>
                        </div>
                    @endforeach
                </div>
                <div class="border-t border-[#e5e5e5] dark:border-[#262626] pt-3 flex justify-between text-sm">
                    <span class="font-bold uppercase tracking-widest text-gray-400 text-xs">Total Amount</span>
                    <span class="font-extrabold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ number_format($order->total_price, 2) }} MAD</span>
                </div>
            </div>

        </div>

    </div>

</x-app-layout>
