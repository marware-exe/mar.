<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" 
      dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"
      x-data="{ 
          darkMode: localStorage.getItem('theme') === 'dark',
          scrolled: false,
          searchOpen: false,
          cartOpen: false
      }"
      x-init="
          $watch('darkMode', val => {
              localStorage.setItem('theme', val ? 'dark' : 'light');
              if (val) document.documentElement.classList.add('dark');
              else document.documentElement.classList.remove('dark');
          });
          if (darkMode) document.documentElement.classList.add('dark');
          else document.documentElement.classList.remove('dark');
      "
      @scroll.window="scrolled = window.scrollY > 40"
      class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Mar.') }}</title>

    <!-- Dark Mode Init Script -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&family=Outfit:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', 'Cairo', sans-serif;
        }
        [x-cloak] { display: none !important; }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f9f9f9] text-[#1a1a1a] dark:bg-[#0d0d0d] dark:text-[#f3f3f3] transition-colors duration-300 min-h-full flex flex-col antialiased">

    <!-- Header Spacing to prevent content jumping when logo is large -->
    <div class="h-24"></div>

    <!-- Sticky Header Wrapper -->
    <header class="fixed top-0 left-0 right-0 z-40 transition-all duration-300 border-b border-[#e5e5e5]/80 dark:border-[#262626]/80 bg-[#f9f9f9]/90 dark:bg-[#0d0d0d]/90 backdrop-blur-md"
            :class="scrolled ? 'h-16' : 'h-24'">
        <div class="max-w-7xl mx-auto h-full px-4 sm:px-6 lg:px-8 flex items-center justify-between relative">
            
            <!-- Floating Logo Placeholder (takes space) -->
            <div class="w-24 sm:w-32"></div>

            <!-- Main Logo "Mar." with scroll animation -->
            <a href="{{ route('home') }}" 
               class="font-extrabold tracking-tighter transition-all duration-500 ease-in-out select-none"
               :class="scrolled 
                   ? 'fixed text-2xl z-50 {{ app()->getLocale() == 'ar' ? 'right-4 sm:right-8' : 'left-4 sm:left-8' }} top-4' 
                   : 'absolute text-5xl sm:text-6xl {{ app()->getLocale() == 'ar' ? 'right-4 sm:right-8' : 'left-4 sm:left-8' }} top-5'">
                Mar<span class="text-red-500">.</span>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex space-x-8 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }} text-xs font-semibold tracking-widest uppercase">
                <a href="{{ route('home') }}" class="hover:text-red-500 transition-colors duration-200">{{ __('Home') }}</a>
                
                <!-- Categories Dropdown Trigger -->
                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                    <button class="hover:text-red-500 focus:outline-none transition-colors duration-200 flex items-center uppercase">
                        {{ __('Categories') }}
                        <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <!-- Dropdown Panel -->
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute left-1/2 -translate-x-1/2 top-4 pt-4 w-56 rounded-none bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] shadow-xl z-50"
                         x-cloak>
                        <div class="p-2">
                            @php
                                $menuCategories = \App\Models\Category::whereNull('parent_id')->with('children')->get();
                            @endphp
                            @foreach($menuCategories as $cat)
                                <div class="px-3 py-2">
                                    <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="block font-bold text-[#1a1a1a] dark:text-[#f3f3f3] hover:text-red-500 transition-colors duration-200">
<<<<<<< HEAD
                                        {{ $cat->name }}
=======
                                        {{ __($cat->name) }}
>>>>>>> fb37c74 (Fix)
                                    </a>
                                    @if($cat->children->count() > 0)
                                        <div class="mt-1 ml-3 border-l border-[#e5e5e5] dark:border-[#262626] pl-2 space-y-1">
                                            @foreach($cat->children as $sub)
                                                <a href="{{ route('products.index', ['category' => $sub->slug]) }}" class="block text-[10px] text-gray-500 dark:text-gray-400 hover:text-red-500 transition-colors duration-200">
<<<<<<< HEAD
                                                    {{ $sub->name }}
=======
                                                    {{ __($sub->name) }}
>>>>>>> fb37c74 (Fix)
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ route('products.index') }}" class="hover:text-red-500 transition-colors duration-200">{{ __('Shop') }}</a>
            </nav>

            <!-- Utility Icons -->
            <div class="flex items-center space-x-4 {{ app()->getLocale() == 'ar' ? 'space-x-reverse' : '' }}">
                
                <!-- Language Switcher -->
                <div class="relative text-xs" x-data="{ open: false }" @click.away="open = false">
                    <button @click="open = !open" class="hover:text-red-500 uppercase font-semibold tracking-wider flex items-center focus:outline-none">
                        {{ strtoupper(app()->getLocale()) }}
                        <svg class="w-3 h-3 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" class="absolute right-0 top-6 bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] py-1 shadow-lg w-20 z-50 text-center uppercase" x-cloak>
                        <a href="?lang=en" class="block px-2 py-1 hover:bg-gray-100 dark:hover:bg-[#1e1e1e] font-medium {{ app()->getLocale() == 'en' ? 'text-red-500 font-bold' : '' }}">EN</a>
                        <a href="?lang=fr" class="block px-2 py-1 hover:bg-gray-100 dark:hover:bg-[#1e1e1e] font-medium {{ app()->getLocale() == 'fr' ? 'text-red-500 font-bold' : '' }}">FR</a>
                        <a href="?lang=ar" class="block px-2 py-1 hover:bg-gray-100 dark:hover:bg-[#1e1e1e] font-medium {{ app()->getLocale() == 'ar' ? 'text-red-500 font-bold' : '' }}">AR</a>
                    </div>
                </div>

                <!-- Dark Mode Toggle -->
                <button @click="darkMode = !darkMode" class="p-1 hover:text-red-500 focus:outline-none transition-colors duration-200" aria-label="Toggle Dark Mode">
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" x-cloak><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M14 12a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </button>

                <!-- Search Icon -->
                <button @click="searchOpen = true" class="p-1 hover:text-red-500 focus:outline-none transition-colors duration-200" aria-label="Open Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>

                <!-- Wishlist Icon -->
                <a href="{{ route('wishlist.index') }}" class="p-1 hover:text-red-500 focus:outline-none transition-colors duration-200 relative" aria-label="Wishlist">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    @auth
                        @php $wishlistCount = Auth::user()->wishlistProducts()->count(); @endphp
                        @if($wishlistCount > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[8px] font-bold rounded-full w-4 h-4 flex items-center justify-center">{{ $wishlistCount }}</span>
                        @endif
                    @endauth
                </a>

                <!-- Cart Icon -->
                <a href="{{ route('cart.index') }}" class="p-1 hover:text-red-500 focus:outline-none transition-colors duration-200 relative" aria-label="Shopping Cart">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    @php
                        $cartItems = session('cart', []);
                        $cartCount = collect($cartItems)->sum('quantity');
                    @endphp
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[8px] font-bold rounded-full w-4 h-4 flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- Profile Menu -->
                @auth
                    <div class="relative text-xs" x-data="{ open: false }" @click.away="open = false">
                        <button @click="open = !open" class="hover:text-red-500 focus:outline-none flex items-center">
                            @if(Auth::user()->hasMedia('avatar'))
                                <img src="{{ Auth::user()->getFirstMediaUrl('avatar') }}" class="w-6 h-6 rounded-full object-cover border border-gray-300" alt="Avatar">
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            @endif
                        </button>
<<<<<<< HEAD
                        <div x-show="open" class="absolute right-0 top-6 bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] py-1 shadow-lg w-40 z-50 text-left px-2" x-cloak>
=======
                        {{-- RTL: align dropdown to left edge (start); LTR: right edge (end) --}}
                        <div x-show="open"
                             class="absolute top-6 bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] py-1 shadow-lg w-44 z-50 text-left px-2
                                    {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }}"
                             x-cloak>
>>>>>>> fb37c74 (Fix)
                            <span class="block px-2 py-1 text-gray-400 font-bold truncate">{{ Auth::user()->name }}</span>
                            <hr class="border-gray-200 dark:border-[#262626] my-1">
                            <a href="{{ route('profile.index') }}" class="block px-2 py-1.5 hover:bg-gray-100 dark:hover:bg-[#1e1e1e]">{{ __('Profile') }}</a>
                            @if(Auth::user()->hasRole('seller') && Auth::user()->sellerProfile?->status == 'approved')
<<<<<<< HEAD
                                <a href="/seller" class="block px-2 py-1.5 hover:bg-gray-100 dark:hover:bg-[#1e1e1e] font-bold text-indigo-500">Seller Dashboard</a>
                            @endif
                            @if(Auth::user()->hasRole('super_admin'))
                                <a href="/admin" class="block px-2 py-1.5 hover:bg-gray-100 dark:hover:bg-[#1e1e1e] font-bold text-red-500">Admin Panel</a>
=======
                                <a href="/seller" class="block px-2 py-1.5 hover:bg-gray-100 dark:hover:bg-[#1e1e1e] font-bold text-indigo-500">{{ __('Seller Dashboard') }}</a>
                            @endif
                            @if(Auth::user()->hasRole('super_admin'))
                                <a href="/admin" class="block px-2 py-1.5 hover:bg-gray-100 dark:hover:bg-[#1e1e1e] font-bold text-red-500">{{ __('Admin Panel') }}</a>
>>>>>>> fb37c74 (Fix)
                            @endif
                            <form action="{{ route('auth.logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="w-full text-left px-2 py-1.5 hover:bg-gray-100 dark:hover:bg-[#1e1e1e] text-red-500">{{ __('Logout') }}</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('auth.login') }}" class="p-1 hover:text-red-500 focus:outline-none transition-colors duration-200" aria-label="Login">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    </a>
                @endauth

            </div>
        </div>
    </header>

    <!-- Full-screen Search Overlay -->
    <div x-show="searchOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-[#f9f9f9]/98 dark:bg-[#0d0d0d]/98 flex flex-col justify-center items-center px-4" 
         x-cloak>
        <button @click="searchOpen = false" class="absolute top-6 right-6 text-gray-500 dark:text-gray-400 hover:text-red-500 focus:outline-none">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        <form action="{{ route('products.index') }}" method="GET" class="w-full max-w-2xl text-center">
            <input type="text" 
                   name="search" 
                   placeholder="{{ __('Search products, brands, or categories...') }}" 
                   class="w-full text-3xl sm:text-4xl bg-transparent border-b-2 border-[#1a1a1a] dark:border-[#f3f3f3] py-4 text-center focus:outline-none focus:border-red-500 tracking-wide text-[#1a1a1a] dark:text-[#f3f3f3]" 
                   required
                   x-ref="searchInput">
            <button type="submit" class="mt-8 px-8 py-3 bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 uppercase tracking-widest text-xs font-bold">
                {{ __('Search') }}
            </button>
        </form>
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
<<<<<<< HEAD
=======
        @auth
            @if(Auth::user()->hasRole('seller') && Auth::user()->sellerProfile?->status === 'pending')
                <div class="mb-6 p-4 border-l-4 border-yellow-500 bg-yellow-50 dark:bg-yellow-950/20 text-yellow-800 dark:text-yellow-200 text-xs font-semibold tracking-wide uppercase flex items-center justify-between">
                    <span>
                        {{ __('Your seller account registration is pending approval by the super admin. You will be notified once it is approved.') }}
                    </span>
                </div>
            @endif
        @endauth
        
>>>>>>> fb37c74 (Fix)
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#e5e5e5] dark:border-[#262626] bg-white dark:bg-[#0d0d0d] py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-lg font-bold tracking-tight mb-4 select-none">Mar<span class="text-red-500">.</span></h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed max-w-sm">
<<<<<<< HEAD
                    A premium school project multi-vendor marketplace designed to replicate the sleek aesthetics and high-end visual experience of leading minimal brands.
=======
                    {{ __('A premium school project multi-vendor marketplace designed to replicate the sleek aesthetics and high-end visual experience of leading minimal brands.') }}
>>>>>>> fb37c74 (Fix)
                </p>
            </div>
            <div>
                <h4 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">{{ __('Quick Links') }}</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('home') }}" class="hover:text-red-500 transition-colors duration-200">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-red-500 transition-colors duration-200">{{ __('Shop All') }}</a></li>
                    <li><a href="{{ route('auth.login') }}" class="hover:text-red-500 transition-colors duration-200">{{ __('My Account') }}</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-4">{{ __('Sell with us') }}</h4>
<<<<<<< HEAD
                <form action="{{ route('seller.apply') }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <input type="text" name="store_name" placeholder="{{ __('Store Name') }}" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none" required>
                    </div>
                    <div>
                        <textarea name="description" placeholder="{{ __('Store Description') }}" rows="2" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none" required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-2 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-all duration-300 rounded-none">
                        {{ __('Apply to Sell') }}
                    </button>
                </form>
=======
                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed mb-4">
                    {{ __('Want to sell your curated vintage clothing or independent label products on Mar.? Set up a seller account during registration and submit your shop details for approval.') }}
                </p>
                @guest
                    <a href="{{ route('auth.register') }}" class="inline-block bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] px-4 py-2 text-[10px] font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                        {{ __('Register as Seller') }}
                    </a>
                @else
                    <span class="text-[10px] font-bold uppercase tracking-widest text-red-500">
                        {{ __('Already Registered') }}
                    </span>
                @endguest
>>>>>>> fb37c74 (Fix)
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-6 border-t border-[#e5e5e5] dark:border-[#262626] text-center text-[10px] text-gray-400 tracking-wider">
            &copy; {{ date('Y') }} Mar. {{ __('All rights reserved. School Project.') }}
        </div>
    </footer>

    <!-- Floating Temporary Toasts -->
    <div x-data="{ 
             show: false, 
             message: '', 
             type: 'success' 
         }"
         x-init="
             @if(session('toast'))
<<<<<<< HEAD
                 message = '{{ session('toast.message') }}';
=======
                 message = '{{ __(session('toast.message')) }}';
>>>>>>> fb37c74 (Fix)
                 type = '{{ session('toast.type') }}';
                 show = true;
                 setTimeout(() => show = false, 4000);
             @endif
             window.addEventListener('show-toast', event => {
                 message = event.detail.message;
                 type = event.detail.type || 'success';
                 show = true;
                 setTimeout(() => show = false, 4000);
             });
         "
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:translate-x-2"
         x-transition:enter-end="opacity-100 translate-y-0 sm:translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed bottom-5 right-5 z-50 max-w-sm w-full bg-white dark:bg-[#121212] border-l-4 shadow-2xl p-4 flex items-start"
         :class="{
             'border-green-500': type === 'success',
             'border-red-500': type === 'error',
             'border-blue-500': type === 'info'
         }"
         x-cloak>
        <div class="flex-grow">
            <p class="text-xs font-semibold tracking-wider text-gray-800 dark:text-gray-200" x-text="message"></p>
        </div>
        <button @click="show = false" class="text-gray-400 hover:text-gray-500">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

</body>
</html>
