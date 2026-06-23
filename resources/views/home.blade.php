<x-app-layout>
    
<<<<<<< HEAD
    <!-- Hero Banner (Inspired by theordinary.com) -->
    <div class="relative bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] mb-12 overflow-hidden py-24 sm:py-32 px-6 sm:px-12 flex flex-col justify-center">
        <div class="max-w-xl">
            <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-red-500">{{ __('Mar. Clothing Marketplace') }}</span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mt-4 uppercase leading-none">
                {{ __('SIMPLICITY IS THE ULTIMATE SOPHISTICATION') }}
            </h1>
            <p class="mt-4 text-xs text-gray-500 dark:text-gray-400 uppercase tracking-widest leading-relaxed">
                {{ __('Discover independent labels and premium vintage curators, all in one clean place.') }}
            </p>
            <a href="{{ route('products.index') }}" class="inline-block mt-8 bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] px-8 py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
=======
    <!-- Hero Banner -->
    <div class="relative mb-12 overflow-hidden py-28 sm:py-36 px-6 sm:px-12 flex flex-col justify-center bg-cover bg-center"
         style="background-image: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=1600&auto=format&fit=crop');">
        <!-- Dark overlay — always on, strong enough to guarantee contrast -->
        <div class="absolute inset-0 bg-black/65"></div>

        <div class="max-w-2xl relative z-10">
            <span class="text-[10px] font-bold tracking-[0.25em] uppercase text-red-400">{{ __('Mar. Clothing Marketplace') }}</span>
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight mt-4 uppercase leading-none text-white drop-shadow-lg">
                {{ __('SIMPLICITY IS THE ULTIMATE SOPHISTICATION') }}
            </h1>
            <p class="mt-5 text-xs text-gray-200 uppercase tracking-widest leading-relaxed max-w-lg">
                {{ __('Discover independent labels and premium vintage curators, all in one clean place.') }}
            </p>
            <a href="{{ route('products.index') }}" class="inline-block mt-8 bg-white text-[#1a1a1a] px-8 py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 hover:text-white transition-colors duration-300 rounded-none">
>>>>>>> fb37c74 (Fix)
                {{ __('Shop Collection') }}
            </a>
        </div>
    </div>

    <!-- Featured Section -->
    <section class="mb-16">
        <div class="flex justify-between items-end border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-8">
            <h2 class="text-xs font-bold uppercase tracking-[0.3em]">{{ __('Featured') }}</h2>
            <a href="{{ route('products.index', ['featured' => 1]) }}" class="text-[10px] font-bold text-gray-400 hover:text-red-500 transition-colors uppercase tracking-widest">{{ __('View All') }}</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @forelse($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="text-xs text-gray-500 uppercase tracking-wider col-span-full py-8 text-center">{{ __('No featured products yet.') }}</p>
            @endforelse
        </div>
    </section>

    <!-- New Arrivals Section -->
    <section class="mb-16">
        <div class="flex justify-between items-end border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-8">
            <h2 class="text-xs font-bold uppercase tracking-[0.3em]">{{ __('New Arrivals') }}</h2>
            <a href="{{ route('products.index', ['new_arrivals' => 1]) }}" class="text-[10px] font-bold text-gray-400 hover:text-red-500 transition-colors uppercase tracking-widest">{{ __('View All') }}</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @forelse($newArrivals as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="text-xs text-gray-500 uppercase tracking-wider col-span-full py-8 text-center">{{ __('No new arrivals yet.') }}</p>
            @endforelse
        </div>
    </section>

    <!-- Bestsellers Section -->
    <section class="mb-16">
        <div class="flex justify-between items-end border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-8">
            <h2 class="text-xs font-bold uppercase tracking-[0.3em]">{{ __('Bestsellers') }}</h2>
            <a href="{{ route('products.index') }}" class="text-[10px] font-bold text-gray-400 hover:text-red-500 transition-colors uppercase tracking-widest">{{ __('View All') }}</a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            @forelse($bestsellers as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="text-xs text-gray-500 uppercase tracking-wider col-span-full py-8 text-center">{{ __('No bestsellers yet.') }}</p>
            @endforelse
        </div>
    </section>

    <!-- Personalized "For You" Section (Visible to Logged-in Users) -->
    @auth
        <section class="mb-16">
            <div class="flex justify-between items-end border-b border-[#e5e5e5] dark:border-[#262626] pb-4 mb-8">
                <h2 class="text-xs font-bold uppercase tracking-[0.3em]">{{ __('Recommended For You') }}</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                @forelse($personalized as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <p class="text-xs text-gray-500 uppercase tracking-wider col-span-full py-8 text-center">{{ __('Check back after exploring some categories!') }}</p>
                @endforelse
            </div>
        </section>
    @endauth

</x-app-layout>
