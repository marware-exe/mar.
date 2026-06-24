<x-app-layout>
    
    <div class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6 sm:p-8"
         x-data="{
             addresses: {{ $addresses->toJson() }},
             email: '{{ Auth::check() ? Auth::user()->email : '' }}',
             name: '{{ Auth::check() ? Auth::user()->name : '' }}',
             address_line1: '',
             address_line2: '',
             city: '',
             state: '',
             postal_code: '',
             country: 'Morocco',
             paymentMethod: 'Direct Payment',
             promoCode: '',
             discountPercentage: 0,
             promoLoading: false,
             promoError: '',
             promoSuccess: '',
             subtotal: {{ $total }},
             get total() {
                 return this.subtotal - (this.subtotal * this.discountPercentage / 100);
             },
             applyPromo() {
                 if(!this.promoCode) return;
                 this.promoLoading = true;
                 this.promoError = '';
                 this.promoSuccess = '';
                 fetch('{{ route('cart.promo.apply') }}', {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': '{{ csrf_token() }}',
                         'Accept': 'application/json'
                     },
                     body: JSON.stringify({ code: this.promoCode })
                 })
                 .then(res => res.json().then(data => ({status: res.status, body: data})))
                 .then(response => {
                     this.promoLoading = false;
                     if(response.status === 200) {
                         this.discountPercentage = response.body.discount_percentage;
                         this.promoSuccess = response.body.message;
                         window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: response.body.message, type: 'success' } }));
                     } else {
                         this.promoError = response.body.message;
                         this.discountPercentage = 0;
                     }
                 })
                 .catch(() => {
                     this.promoLoading = false;
                     this.promoError = '{{ __('An error occurred') }}';
                 });
             },
             selectAddress(addr) {
                 this.address_line1 = addr.address_line1;
                 this.address_line2 = addr.address_line2 || '';
                 this.city = addr.city;
                 this.state = addr.state || '';
                 this.postal_code = addr.postal_code;
                 this.country = addr.country;
             }
         }">
        <h2 class="text-xl font-bold tracking-tight uppercase border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-6">{{ __('Checkout') }}</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Shipping Info Form -->
            <div class="lg:col-span-2 space-y-6">
                
                @if(Auth::check() && $addresses->isNotEmpty())
                    <!-- Saved Addresses Selector -->
                    <div class="border border-[#e5e5e5] dark:border-[#262626] p-4 bg-gray-50/50 dark:bg-[#151515]/30 mb-4">
                        <h3 class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-3">{{ __('Use Saved Address') }}</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($addresses as $addr)
                                <button type="button" 
                                        @click="selectAddress({{ $addr }})"
                                        class="text-left p-3 border border-gray-200 dark:border-[#262626] hover:border-red-500 hover:bg-white dark:hover:bg-black transition-all duration-200 focus:outline-none">
                                    <span class="block text-xs font-bold uppercase tracking-wider mb-1">{{ $addr->label }}</span>
                                    <span class="block text-[10px] text-gray-500 leading-normal">
                                        {{ $addr->address_line1 }}<br>
                                        @if($addr->address_line2){{ $addr->address_line2 }}<br>@endif
                                        {{ $addr->city }}, {{ $addr->postal_code }}<br>
                                        {{ $addr->country }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="payment_method" :value="paymentMethod">
                    <input type="hidden" name="promo_code" :value="discountPercentage > 0 ? promoCode : ''">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Full Name') }}</label>
                            <input type="text" id="name" name="name" x-model="name" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                        </div>
                        <div>
                            <label for="email" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Email Address') }}</label>
                            <input type="email" id="email" name="email" x-model="email" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                        </div>
                    </div>

                    <div>
                        <label for="address_line1" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Address Line 1') }}</label>
                        <input type="text" id="address_line1" name="address_line1" x-model="address_line1" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                    </div>

                    <div>
                        <label for="address_line2" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Address Line 2') }} (Optional)</label>
                        <input type="text" id="address_line2" name="address_line2" x-model="address_line2" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="col-span-2">
                            <label for="city" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('City') }}</label>
                            <input type="text" id="city" name="city" x-model="city" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                        </div>
                        <div>
                            <label for="state" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('State') }}</label>
                            <input type="text" id="state" name="state" x-model="state" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                        </div>
                        <div>
                            <label for="postal_code" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Postal Code') }}</label>
                            <input type="text" id="postal_code" name="postal_code" x-model="postal_code" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                        </div>
                    </div>

                    <div>
                        <label for="country" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Country') }}</label>
                        <input type="text" id="country" name="country" x-model="country" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                    </div>
                </form>

                <!-- Payment Method / Visual Wrapper -->
                <div class="border border-[#e5e5e5] dark:border-[#262626] p-4 bg-gray-50/50 dark:bg-[#151515]/30">
                    <h3 class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-4">{{ __('Payment Method') }}</h3>
                    
                    <div class="p-4 border border-red-500 bg-white dark:bg-black flex items-center justify-between">
                        <div>
                            <span class="block text-xs font-bold uppercase tracking-wider text-[#1a1a1a] dark:text-[#f3f3f3]">{{ __('Direct Payment / Cash on Delivery') }}</span>
                            <span class="block text-[10px] text-gray-500 dark:text-gray-400 mt-1 uppercase tracking-wide">{{ __('Pay in cash or direct transfer upon delivery.') }}</span>
                        </div>
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>

                    <!-- Place Order Button -->
                    <div class="mt-6">
                        <button type="button" 
                                @click="
                                    if(document.getElementById('checkout-form').reportValidity()) {
                                        document.getElementById('checkout-form').submit();
                                    }
                                "
                                class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300">
                            {{ __('Place Order') }}
                        </button>
                    </div>
                </div>

            </div>

            <!-- Order Summary Sidebar -->
            <div>
                <div class="border border-[#e5e5e5] dark:border-[#262626] p-6 bg-gray-50 dark:bg-[#151515] sticky top-24">
                    <h3 class="text-xs font-bold uppercase tracking-widest text-[#1a1a1a] dark:text-[#f3f3f3] border-b border-[#e5e5e5] dark:border-[#262626] pb-3 mb-4">{{ __('Summary') }}</h3>
                    
                    <div class="space-y-4 mb-6">
                        @foreach($cartItems as $item)
                            <div class="flex justify-between items-center text-xs">
                                <div class="min-w-0 pr-2">
                                    <p class="font-bold uppercase tracking-tight text-[#1a1a1a] dark:text-[#f3f3f3] truncate">{{ $item['product']->name }}</p>
                                    <p class="text-[9px] text-gray-400">{{ __('Qty:') }} {{ $item['quantity'] }}</p>
                                </div>
                                <span class="font-bold text-gray-700 dark:text-gray-300 flex-shrink-0">{{ number_format($item['subtotal'], 2) }} MAD</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-3 text-xs border-t border-[#e5e5e5] dark:border-[#262626] pt-4">
                        <!-- Promo Code Input -->
                        <div class="mb-4">
                            <label class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-2">{{ __('Promo Code') }}</label>
                            <div class="flex space-x-2">
                                <input type="text" x-model="promoCode" placeholder="{{ __('Enter code') }}" class="w-full bg-white dark:bg-[#121212] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none uppercase">
                                <button type="button" @click="applyPromo" :disabled="promoLoading || discountPercentage > 0" class="bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] px-4 py-2 text-[10px] font-bold tracking-widest uppercase hover:bg-red-500 transition-colors duration-300 disabled:opacity-50">
                                    <span x-show="!promoLoading">{{ __('Apply') }}</span>
                                    <span x-show="promoLoading" x-cloak>...</span>
                                </button>
                            </div>
                            <p x-show="promoError" x-text="promoError" class="text-[10px] text-red-500 mt-1 uppercase" x-cloak></p>
                            <p x-show="promoSuccess" x-text="promoSuccess" class="text-[10px] text-green-500 mt-1 uppercase" x-cloak></p>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">{{ __('Subtotal') }}</span>
                            <span class="font-bold text-[#1a1a1a] dark:text-[#f3f3f3]" x-text="subtotal.toFixed(2) + ' MAD'"></span>
                        </div>
                        <div class="flex justify-between text-red-500" x-show="discountPercentage > 0" x-cloak>
                            <span class="uppercase tracking-wider font-bold">{{ __('Discount') }} (<span x-text="discountPercentage"></span>%)</span>
                            <span class="font-bold">-<span x-text="(subtotal * discountPercentage / 100).toFixed(2)"></span> MAD</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">{{ __('Shipping') }}</span>
                            <span class="text-green-500 font-bold uppercase tracking-wider">{{ __('Free (Mar Express)') }}</span>
                        </div>
                        <hr class="border-gray-200 dark:border-[#262626]">
                        <div class="flex justify-between text-sm">
                            <span class="font-bold uppercase tracking-widest text-gray-500">{{ __('Total') }}</span>
                            <span class="font-extrabold text-lg text-[#1a1a1a] dark:text-[#f3f3f3]" x-text="total.toFixed(2) + ' MAD'"></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
