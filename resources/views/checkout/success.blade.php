<x-app-layout>
    
    <div class="min-h-[60vh] flex flex-col justify-center items-center">
        <div class="w-full max-w-md bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-8 shadow-sm text-center">
            
            <div class="w-16 h-16 bg-green-100 dark:bg-green-950 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
            </div>

            <h2 class="text-2xl font-bold tracking-tight mb-2 uppercase">{{ __('Order Confirmed!') }}</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-6">Thank you for your purchase. We have received your order and sent a receipt email.</p>

            <div class="bg-gray-50 dark:bg-[#151515] p-4 border border-gray-200 dark:border-[#262626] mb-6">
                <span class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Your Tracking Number</span>
                <span class="text-lg font-extrabold tracking-wider text-[#1a1a1a] dark:text-[#f3f3f3]">{{ $trackingNumber }}</span>
            </div>

            <div class="space-y-3">
                <a href="{{ route('orders.track', $trackingNumber) }}" class="block w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                    Track Order (Mar Express)
                </a>
                <a href="{{ route('home') }}" class="block w-full bg-white text-gray-700 dark:bg-[#121212] dark:text-gray-300 border border-gray-200 dark:border-[#262626] py-3 text-xs font-bold tracking-widest uppercase hover:text-red-500 hover:border-red-500 dark:hover:text-white dark:hover:border-white transition-colors duration-300 rounded-none">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>

</x-app-layout>
