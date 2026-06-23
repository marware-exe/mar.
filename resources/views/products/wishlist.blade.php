<x-app-layout>
    
    <div class="bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-6 sm:p-8">
        <h2 class="text-xl font-bold tracking-tight uppercase border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-6">{{ __('My Wishlist') }}</h2>

        @if($wishlist->isEmpty())
            <div class="py-20 flex flex-col justify-center items-center text-center">
                <svg class="w-16 h-16 text-gray-300 dark:text-gray-700 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                <h3 class="text-sm font-bold uppercase tracking-widest text-[#1a1a1a] dark:text-[#f3f3f3] mb-1">Your wishlist is empty</h3>
                <p class="text-xs text-gray-400 mb-6">Explore our collection and add your favorite pieces here.</p>
                <a href="{{ route('products.index') }}" class="bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] px-8 py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">Shop Collection</a>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                @foreach($wishlist as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </div>

</x-app-layout>
