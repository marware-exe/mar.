<x-app-layout>
    
    <div class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6 sm:p-8 mb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 sm:gap-12">
            
            <!-- Product Images -->
            <div class="relative bg-gray-50 dark:bg-[#1b1b1b] aspect-[3/4] overflow-hidden border border-[#e5e5e5] dark:border-[#262626]">
                @if($product->hasMedia('gallery'))
                    <img src="{{ $product->getFirstMediaUrl('gallery') }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex flex-col justify-center items-center text-gray-300 dark:text-gray-700 bg-gray-100 dark:bg-[#1a1a1a] p-4 text-center">
                        <svg class="w-20 h-20 mb-2" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        <span class="text-xs uppercase tracking-wider font-semibold text-gray-400">{{ $product->brand }}</span>
                    </div>
                @endif

                <!-- Wishlist Toggle floating overlay -->
                <div class="absolute top-4 right-4 z-10" 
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
                    " class="p-3 rounded-full bg-white dark:bg-black border border-[#e5e5e5] dark:border-[#262626] shadow-md focus:outline-none hover:scale-105 transition-transform duration-200">
                        <svg :class="wishlisted ? 'fill-red-500 stroke-red-500 scale-120' : 'fill-none stroke-current hover:text-red-500'" 
                             class="w-5 h-5 transition-all duration-300 transform" 
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Product Details -->
            <div class="flex flex-col justify-between">
                <div>
                    <!-- Brand & Category -->
                    <div class="flex justify-between items-center mb-2 text-xs font-bold uppercase tracking-widest text-gray-400">
                        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-red-500 transition-colors">{{ __($product->category->name) }}</a>
                        <span>{{ $product->brand }}</span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-3xl font-extrabold tracking-tight uppercase text-[#1a1a1a] dark:text-[#f3f3f3] leading-none mb-3">
                        {{ $product->name }}
                    </h1>

                    <!-- Seller info -->
                    <div class="text-xs text-gray-500 uppercase tracking-widest mb-4">
                        {{ __('Sold by') }} <span class="font-bold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ $product->sellerProfile->store_name }}</span>
                    </div>

                    <!-- Star Rating Summary -->
                    <div class="flex items-center space-x-2 mb-6">
                        <div class="flex text-amber-400">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $avgRating ? 'fill-current' : 'text-gray-300 dark:text-gray-700 fill-none stroke-current' }}" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.246.577 1.812l-3.97 2.887a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.97-2.887a1 1 0 00-1.176 0l-3.97 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118l-3.97-2.888c-.784-.57-.385-1.812.577-1.812h4.907a1 1 0 00.95-.69l1.519-4.674z"></path>
                                </svg>
                            @endfor
                        </div>
                        <span class="text-xs font-semibold text-gray-500">({{ $reviews->total() }} {{ __('reviews') }})</span>
                    </div>

                    <!-- Price -->
                    <div class="text-2xl mb-6">
                        @if($product->compare_at_price)
                            <span class="font-extrabold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ number_format($product->price, 2) }} MAD</span>
                            <span class="text-base text-gray-400 line-through ml-2">{{ number_format($product->compare_at_price, 2) }} MAD</span>
                        @else
                            <span class="font-extrabold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ number_format($product->price, 2) }} MAD</span>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="prose prose-xs dark:prose-invert text-gray-600 dark:text-gray-400 mb-6 max-w-none text-xs leading-relaxed">
                        @php
                            $locale = app()->getLocale();
                            $descKey = 'description_' . $locale;
                            $desc = ($locale !== 'en' && !empty($product->$descKey))
                                ? $product->$descKey
                                : $product->description;
                        @endphp
                        <p>{{ $desc }}</p>
                    </div>

                    <!-- Tags -->
                    @if($product->tags)
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach(explode(',', $product->tags) as $tag)
                                <span class="bg-gray-100 dark:bg-[#1c1c1c] text-gray-600 dark:text-gray-400 px-2.5 py-1 text-[9px] font-bold uppercase tracking-widest">
                                    #{{ trim($tag) }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Add to Cart Form -->
                <div class="pt-6 border-t border-[#e5e5e5] dark:border-[#262626]">
                    @if($product->stock > 0)
                        <form x-data="{ loading: false, qty: 1 }"
                              @submit.prevent="
                                  loading = true;
                                  fetch('{{ route('cart.add', $product) }}', {
                                      method: 'POST',
                                      headers: {
                                          'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                          'Accept': 'application/json',
                                          'Content-Type': 'application/json'
                                      },
                                      body: JSON.stringify({ quantity: qty })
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
                              class="space-y-4">
                            
                            <div class="flex items-center space-x-4">
                                <label for="quantity" class="text-[10px] font-bold uppercase tracking-widest text-gray-400">{{ __('Quantity') }}</label>
                                <div class="relative w-20">
                                    <select name="quantity" id="quantity" x-model="qty" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] pl-3 pr-8 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none appearance-none font-bold">
                                        @for($i = 1; $i <= min($product->stock, 10); $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                        <svg class="fill-current h-4 w-4" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                    </div>
                                </div>
                                <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider">({{ $product->stock }} {{ __('left in stock') }})</span>
                            </div>

                            <button type="submit" :disabled="loading" class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-3.5 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none disabled:opacity-50 flex items-center justify-center space-x-2">
                                <span x-show="!loading">{{ __('Add to Cart') }}</span>
                                <span x-show="loading" x-cloak>{{ __('Adding...') }}</span>
                                <svg x-show="loading" class="w-4 h-4 animate-spin ml-2" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </button>
                        </form>
                    @else
                        @php
                            $isSubscribed = false;
                            if (Auth::check()) {
                                $isSubscribed = \App\Models\StockSubscription::where('product_id', $product->id)
                                    ->where('email', Auth::user()->email)
                                    ->whereNull('notified_at')
                                    ->exists();
                            }
                        @endphp
                        
                        @if($isSubscribed)
                            <div class="p-3 bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 text-green-600 dark:text-green-400 text-xs font-bold text-center uppercase tracking-wider">
                                {{ __("You'll be notified when restocked") }}
                            </div>
                        @else
                            <div class="p-4 bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626]">
                                <h4 class="text-[10px] font-bold uppercase tracking-widest text-red-500 mb-3">{{ __('Sold Out') }}</h4>
                                <p class="text-[11px] text-gray-500 mb-4">{{ __('Get notified when this item is back in stock.') }}</p>
                                <form action="{{ route('products.subscribe', $product) }}" method="POST" class="flex flex-col space-y-3">
                                    @csrf
                                    <input type="email" name="email" value="{{ Auth::check() ? Auth::user()->email : '' }}" required placeholder="{{ __('Your email address') }}" class="w-full bg-white dark:bg-[#121212] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                                    <button type="submit" class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-2.5 text-[10px] font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                                        {{ __('Notify me when back in stock') }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- Recommendations Tabs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
        <!-- You might also like -->
        <section class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6">
            <h3 class="text-xs font-bold uppercase tracking-[0.2em] border-b border-[#e5e5e5] dark:border-[#262626] pb-3 mb-6">{{ __('You might also like') }}</h3>
            <div class="grid grid-cols-2 gap-4">
                @forelse($youMightAlsoLike as $rec)
                    @include('partials.product-card', ['product' => $rec])
                @empty
                    <p class="text-[10px] text-gray-500 uppercase col-span-2 text-center py-6">{{ __('No recommendations available.') }}</p>
                @endforelse
            </div>
        </section>

        <!-- Customers also bought -->
        <section class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6">
            <h3 class="text-xs font-bold uppercase tracking-[0.2em] border-b border-[#e5e5e5] dark:border-[#262626] pb-3 mb-6">{{ __('Customers also bought') }}</h3>
            <div class="grid grid-cols-2 gap-4">
                @forelse($customersAlsoBought as $rec)
                    @include('partials.product-card', ['product' => $rec])
                @empty
                    <p class="text-[10px] text-gray-500 uppercase col-span-2 text-center py-6">{{ __('No order correlation recommendations yet.') }}</p>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Reviews Section -->
    <section class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6 sm:p-8">
        <h3 class="text-sm font-bold uppercase tracking-[0.2em] border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-6">{{ __('Reviews') }}</h3>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Side: Review Listing -->
            <div class="lg:col-span-2 space-y-6">
                @forelse($reviews as $rev)
                    <div class="border-b border-[#e5e5e5] dark:border-[#262626] pb-4 last:border-b-0">
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold text-[#1a1a1a] dark:text-[#f3f3f3]">{{ $rev->user->name }}</span>
                                @if($rev->verified_purchase)
                                    <span class="bg-green-100 dark:bg-green-950 text-green-700 dark:text-green-400 px-2 py-0.5 text-[8px] font-bold uppercase tracking-wider">
                                        {{ __('Verified Purchase') }}
                                    </span>
                                @endif
                            </div>
                            <span class="text-[10px] text-gray-400">{{ $rev->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="flex text-amber-400 mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= $rev->rating ? 'fill-current' : 'text-gray-300 dark:text-gray-700 fill-none stroke-current' }}" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.246.577 1.812l-3.97 2.887a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.97-2.887a1 1 0 00-1.176 0l-3.97 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118l-3.97-2.888c-.784-.57-.385-1.812.577-1.812h4.907a1 1 0 00.95-.69l1.519-4.674z"></path>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">{{ $rev->comment }}</p>
                    </div>
                @empty
                    <p class="text-xs text-gray-500 uppercase py-6">{{ __('No reviews yet for this product.') }}</p>
                @endforelse

                <div class="mt-4">
                    {{ $reviews->links() }}
                </div>
            </div>

            <!-- Right Side: Write Review Form -->
            <div>
                <div class="border border-[#e5e5e5] dark:border-[#262626] p-6 bg-gray-50 dark:bg-[#151515] sticky top-24">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-[#1a1a1a] dark:text-[#f3f3f3] mb-4">{{ __('Write a Review') }}</h4>
                    
                    <form action="{{ route('reviews.store', $product) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="rating" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Rating') }}</label>
                            <div class="relative">
                                <select name="rating" id="rating" class="w-full bg-white dark:bg-[#121212] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none appearance-none font-bold">
                                    <option value="5">{{ __('5 Stars - Excellent') }}</option>
                                    <option value="4">{{ __('4 Stars - Very Good') }}</option>
                                    <option value="3">{{ __('3 Stars - Good') }}</option>
                                    <option value="2">{{ __('2 Stars - Fair') }}</option>
                                    <option value="1">{{ __('1 Star - Poor') }}</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                    <svg class="fill-current h-4 w-4" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="comment" class="block text-[9px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Your Comment') }}</label>
                            <textarea name="comment" id="comment" rows="4" required placeholder="{{ __('Describe your experience with the product...') }}" class="w-full bg-white dark:bg-[#121212] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none" minlength="5"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-2.5 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                            {{ __('Submit Review') }}
                        </button>
                    </form>
                    <p class="text-[9px] text-gray-400 uppercase tracking-wider text-center mt-3">{{ __('Only verified purchasers of this item can leave reviews.') }}</p>
                </div>
            </div>

        </div>
    </section>

</x-app-layout>
