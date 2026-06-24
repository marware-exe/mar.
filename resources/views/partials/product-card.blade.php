<div class="group relative bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] flex flex-col justify-between transition-shadow duration-300 hover:shadow-md">
    
    <!-- Wishlist Button (Heart) with micro-animation -->
    <div class="absolute top-2 right-2 z-10" 
         x-data="{ wishlisted: {{ Auth::check() && Auth::user()->wishlistProducts->contains($product->id) ? 'true' : 'false' }} }">
        <button @click.prevent="
            @auth
                fetch('{{ route('wishlist.toggle', $product) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    wishlisted = data.status === 'added';
                    window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: data.message, type: 'success' } }));
                });
            @else
                window.location.href = '{{ route('auth.login') }}';
            @endauth
        " class="p-1.5 rounded-full bg-white/80 dark:bg-black/80 hover:bg-white dark:hover:bg-black transition-colors duration-200 focus:outline-none">
            <svg :class="wishlisted ? 'fill-red-500 stroke-red-500 scale-120' : 'fill-none stroke-current hover:text-red-500'" 
                 class="w-4 h-4 transition-all duration-300 transform" 
                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
            </svg>
        </button>
    </div>

    <!-- Product Image -->
    <a href="{{ route('products.show', $product) }}" class="block overflow-hidden bg-gray-50 dark:bg-[#1b1b1b] aspect-[3/4]">
        @if($product->hasMedia('gallery'))
            <img src="{{ $product->getFirstMediaUrl('gallery') }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <!-- Minimalist placeholder SVG -->
            <div class="w-full h-full flex flex-col justify-center items-center text-gray-300 dark:text-gray-700 bg-gray-100 dark:bg-[#1a1a1a] p-4 text-center">
                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                <span class="text-[9px] uppercase tracking-wider font-semibold text-gray-400">{{ $product->brand }}</span>
            </div>
        @endif
    </a>

    <!-- Card Body -->
    <div class="p-4 flex flex-col justify-between flex-grow">
        <div>
            <!-- Category and Brand -->
            <div class="flex justify-between items-center mb-1 text-[9px] font-bold uppercase tracking-widest text-gray-400">
                <span>{{ __($product->category->name) }}</span>
                <span>{{ $product->brand }}</span>
            </div>

            <!-- Product Title -->
            <h3 class="text-xs font-semibold text-[#1a1a1a] dark:text-[#f3f3f3] hover:text-red-500 transition-colors tracking-tight line-clamp-1 mb-1">
                <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
            </h3>

            <!-- Seller Tag -->
            <span class="text-[8px] text-gray-500 uppercase tracking-widest mb-2 block">
                by <span class="font-bold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ $product->sellerProfile->store_name }}</span>
            </span>
        </div>

        <!-- Price and Quick Add -->
        <div class="flex justify-between items-center mt-2 pt-2 border-t border-[#f0f0f0] dark:border-[#222]">
            <div class="text-xs">
                @if($product->compare_at_price)
                    <span class="text-[#1a1a1a] dark:text-[#f3f3f3] font-bold">{{ number_format($product->price, 2) }} MAD</span>
                    <span class="text-[10px] text-gray-400 line-through ml-1.5">{{ number_format($product->compare_at_price, 2) }} MAD</span>
                @else
                    <span class="text-[#1a1a1a] dark:text-[#f3f3f3] font-bold">{{ number_format($product->price, 2) }} MAD</span>
                @endif
            </div>

            <!-- Quick Add to Cart Button -->
            <form x-data="{ loading: false }" 
                  @submit.prevent="
                      loading = true;
                      fetch('{{ route('cart.add', $product) }}', {
                          method: 'POST',
                          headers: {
                              'X-CSRF-TOKEN': '{{ csrf_token() }}',
                              'Accept': 'application/json',
                              'Content-Type': 'application/json'
                          },
                          body: JSON.stringify({ quantity: 1 })
                      })
                      .then(res => res.json().then(data => ({status: res.status, body: data})))
                      .then(response => {
                          loading = false;
                          if (response.status === 200) {
                              window.dispatchEvent(new CustomEvent('cart-updated', { detail: { count: response.body.cartCount } }));
                              window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: response.body.message, type: 'success' } }));
                          } else {
                              window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: response.body.message, type: 'error' } }));
                          }
                      })
                      .catch(error => {
                          loading = false;
                          window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: '{{ __('An error occurred') }}', type: 'error' } }));
                      });
                  " 
                  class="m-0">
                <button type="submit" :disabled="loading" class="p-1.5 bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-200 focus:outline-none disabled:opacity-50" title="Quick Add to Cart">
                    <!-- Cart + Plus SVG -->
                    <svg x-show="!loading" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m-2-2h4"></path>
                    </svg>
                    <!-- Spinner -->
                    <svg x-show="loading" class="w-4 h-4 animate-spin" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </form>
        </div>
    </div>

</div>
