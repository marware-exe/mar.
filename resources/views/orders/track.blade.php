<x-app-layout>
    <div class="min-h-[60vh] flex flex-col justify-center items-center">
        <div class="w-full max-w-md bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-8 shadow-sm">
            <h2 class="text-2xl font-bold tracking-tight mb-2 text-center uppercase">{{ __('Track Order') }}</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 text-center mb-6">Enter your Mar Express tracking number (e.g. MAR-XXXXXXXX) to view the delivery status.</p>

            <form action="#" method="GET" class="space-y-4" onsubmit="
                event.preventDefault();
                const code = document.getElementById('tracking_number').value.trim();
                if(code) {
                    window.location.href = '/orders/track/' + code;
                }
            ">
                <div>
                    <label for="tracking_number" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Tracking Number') }}</label>
                    <input type="text" id="tracking_number" name="tracking_number" placeholder="MAR-XXXXXXXX" required autofocus class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none uppercase text-center font-bold tracking-wider">
                    @error('tracking_number')
                        <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                    {{ __('Track Delivery') }}
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
