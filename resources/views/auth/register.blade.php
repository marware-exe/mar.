<x-app-layout>
    <div class="min-h-[60vh] flex flex-col justify-center items-center">
        <div class="w-full max-w-md bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-8 shadow-sm">
            <h2 class="text-2xl font-bold tracking-tight mb-2 text-center uppercase">{{ __('Register') }}</h2>
<<<<<<< HEAD
            <p class="text-xs text-gray-500 dark:text-gray-400 text-center mb-6">Create a customer account to start shopping.</p>

            <form action="{{ route('auth.register.post') }}" method="POST" class="space-y-4">
=======
            <p class="text-xs text-gray-500 dark:text-gray-400 text-center mb-6">{{ __('Create a customer or seller account.') }}</p>

            <form action="{{ route('auth.register.post') }}" method="POST" class="space-y-4" x-data="{ role: '{{ old('role', 'customer') }}' }">
>>>>>>> fb37c74 (Fix)
                @csrf
                <div>
                    <label for="name" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Full Name') }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Email Address') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Phone Number') }}</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                </div>

<<<<<<< HEAD
=======
                <div class="mb-4">
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-2">{{ __('I want to register as a') }}</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="border border-gray-200 dark:border-[#262626] p-3 text-center cursor-pointer block hover:border-red-500 transition-colors"
                               :class="role === 'customer' ? 'border-red-500 bg-gray-50 dark:bg-black font-bold text-red-500' : 'text-gray-500'">
                            <input type="radio" name="role" value="customer" x-model="role" class="sr-only">
                            <span class="text-xs uppercase tracking-wider">{{ __('Customer') }}</span>
                        </label>
                        <label class="border border-gray-200 dark:border-[#262626] p-3 text-center cursor-pointer block hover:border-red-500 transition-colors"
                               :class="role === 'seller' ? 'border-red-500 bg-gray-50 dark:bg-black font-bold text-red-500' : 'text-gray-500'">
                            <input type="radio" name="role" value="seller" x-model="role" class="sr-only">
                            <span class="text-xs uppercase tracking-wider">{{ __('Seller') }}</span>
                        </label>
                    </div>
                </div>

                <!-- Seller specific fields -->
                <div x-show="role === 'seller'" x-transition class="space-y-4 border-t border-[#e5e5e5] dark:border-[#262626] pt-4 mt-4" x-cloak>
                    <h3 class="text-xs font-bold uppercase tracking-widest text-red-500 mb-2">{{ __('Store Details') }}</h3>
                    
                    <div>
                        <label for="store_name" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Store Name') }}</label>
                        <input type="text" id="store_name" name="store_name" value="{{ old('store_name') }}" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none @error('store_name') border-red-500 @enderror" :required="role === 'seller'">
                        @error('store_name')
                            <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Store Description') }}</label>
                        <textarea id="description" name="description" rows="3" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none @error('description') border-red-500 @enderror" :required="role === 'seller'">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

>>>>>>> fb37c74 (Fix)
                <div>
                    <label for="password" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Password') }}</label>
                    <input type="password" id="password" name="password" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Confirm Password') }}</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                </div>

                <button type="submit" class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                    {{ __('Register') }}
                </button>
            </form>

            <div class="mt-6 text-center border-t border-[#e5e5e5] dark:border-[#262626] pt-4">
                <span class="text-xs text-gray-500">{{ __('Already have an account?') }}</span>
                <a href="{{ route('auth.login') }}" class="text-xs font-bold text-[#1a1a1a] dark:text-[#f3f3f3] hover:text-red-500 transition-colors ml-1">{{ __('Login') }}</a>
            </div>
        </div>
    </div>
</x-app-layout>
