<x-app-layout>
    
    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Filter Sidebar -->
        <aside class="w-full md:w-64 flex-shrink-0">
            <div class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6 sticky top-24">
                <h2 class="text-sm font-bold uppercase tracking-widest text-[#1a1a1a] dark:text-[#f3f3f3] border-b border-[#e5e5e5] dark:border-[#262626] pb-3 mb-4">{{ __('Filters') }}</h2>
                
                <form action="{{ route('products.index') }}" method="GET" class="space-y-6">
                    <!-- Preserve search parameter -->
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    <!-- Categories Filter -->
                    <div>
                        <h3 class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">{{ __('Categories') }}</h3>
                        <div class="space-y-1 max-h-48 overflow-y-auto pr-2 text-xs">
                            <a href="{{ route('products.index', request()->except('category')) }}" class="block py-1 hover:text-red-500 transition-colors {{ !request('category') ? 'text-red-500 font-bold' : 'text-gray-600 dark:text-gray-400' }}">
                                {{ __('All Categories') }}
                            </a>
                            @foreach($categories as $cat)
                                <div class="pl-2">
                                    <a href="{{ route('products.index', array_merge(request()->query(), ['category' => $cat->slug])) }}" class="block py-1 hover:text-red-500 transition-colors font-semibold {{ request('category') === $cat->slug ? 'text-red-500 font-bold' : 'text-gray-700 dark:text-gray-300' }}">
<<<<<<< HEAD
                                        {{ $cat->name }}
                                    </a>
                                    @foreach($cat->children as $sub)
                                        <a href="{{ route('products.index', array_merge(request()->query(), ['category' => $sub->slug])) }}" class="block py-1 pl-3 hover:text-red-500 transition-colors {{ request('category') === $sub->slug ? 'text-red-500 font-bold' : 'text-gray-500 dark:text-gray-400' }}">
                                            &mdash; {{ $sub->name }}
=======
                                        {{ __($cat->name) }}
                                    </a>
                                    @foreach($cat->children as $sub)
                                        <a href="{{ route('products.index', array_merge(request()->query(), ['category' => $sub->slug])) }}" class="block py-1 pl-3 hover:text-red-500 transition-colors {{ request('category') === $sub->slug ? 'text-red-500 font-bold' : 'text-gray-500 dark:text-gray-400' }}">
                                            &mdash; {{ __($sub->name) }}
>>>>>>> fb37c74 (Fix)
                                        </a>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Brands Filter -->
                    <div>
                        <h3 class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">{{ __('Brands') }}</h3>
                        <div class="space-y-1.5 max-h-40 overflow-y-auto pr-2 text-xs">
                            <div class="flex items-center">
                                <input type="radio" id="brand-all" name="brand" value="" class="h-3 w-3 text-red-600 focus:ring-red-500 border-gray-300 rounded" {{ !request('brand') ? 'checked' : '' }}>
                                <label for="brand-all" class="ml-2 text-gray-600 dark:text-gray-400 cursor-pointer">{{ __('All Brands') }}</label>
                            </div>
                            @foreach($brands as $b)
                                <div class="flex items-center">
                                    <input type="radio" id="brand-{{ Str::slug($b) }}" name="brand" value="{{ $b }}" class="h-3 w-3 text-red-600 focus:ring-red-500 border-gray-300 rounded" {{ request('brand') === $b ? 'checked' : '' }}>
                                    <label for="brand-{{ Str::slug($b) }}" class="ml-2 text-gray-600 dark:text-gray-400 cursor-pointer">{{ $b }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Price Filter -->
                    <div>
                        <h3 class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">{{ __('Price Range') }} (MAD)</h3>
                        <div class="flex gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-1/2 bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-2 py-1 text-xs focus:outline-none focus:border-red-500 rounded-none">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-1/2 bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-2 py-1 text-xs focus:outline-none focus:border-red-500 rounded-none">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-2.5 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                        {{ __('Apply Filters') }}
                    </button>
                    
                    @if(request()->anyFilled(['category', 'brand', 'min_price', 'max_price', 'search']))
                        <a href="{{ route('products.index') }}" class="block text-center text-[10px] font-bold uppercase tracking-widest text-gray-400 hover:text-red-500 mt-2 transition-colors">
                            {{ __('Clear All Filters') }}
                        </a>
                    @endif
                </form>
            </div>
        </aside>

        <!-- Product Grid Content -->
        <div class="flex-grow">
            <!-- Header/Results Count -->
            <div class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-4 mb-6 flex flex-col sm:flex-row justify-between sm:items-center">
                <div class="text-xs uppercase tracking-widest font-semibold text-gray-500">
                    @if(request('search'))
                        {{ __('Search results for') }} "<span class="text-[#1a1a1a] dark:text-[#f3f3f3] font-bold">{{ request('search') }}</span>"
                    @else
                        {{ __('Browsing Collection') }}
                    @endif
                    <span class="text-[10px] text-gray-400 ml-1">({{ $products->total() }} {{ __('items found') }})</span>
                </div>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @forelse($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <div class="col-span-full py-20 bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] flex flex-col justify-center items-center text-center p-6">
                        <svg class="w-16 h-16 text-gray-300 dark:text-gray-700 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h3 class="text-sm font-bold uppercase tracking-widest text-[#1a1a1a] dark:text-[#f3f3f3] mb-1">{{ __('No products found') }}</h3>
                        <p class="text-xs text-gray-400">{{ __('Try adjusting your filters or search keywords.') }}</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>

    </div>

</x-app-layout>
