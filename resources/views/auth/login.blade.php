<x-app-layout>
    <div class="min-h-[60vh] flex flex-col justify-center items-center">
        <div class="w-full max-w-md bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-8 shadow-sm">
            <h2 class="text-2xl font-bold tracking-tight mb-2 text-center uppercase">{{ __('Login') }}</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 text-center mb-6">Enter your details to log in to your account.</p>

            @if(session('status'))
                <div class="mb-4 p-3 bg-green-50 dark:bg-green-950 border border-green-200 dark:border-green-800 text-green-600 dark:text-green-400 text-xs font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-xs font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('auth.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Email Address') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="password" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400">{{ __('Password') }}</label>
                        <a href="{{ route('auth.forgot-password') }}" class="text-[10px] text-gray-400 hover:text-red-500 transition-colors uppercase tracking-wider font-semibold">{{ __('Forgot Password?') }}</a>
                    </div>
                    <input type="password" id="password" name="password" required class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="h-3 w-3 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-[10px] uppercase tracking-wider text-gray-400 font-semibold select-none">{{ __('Remember Me') }}</label>
                </div>

                <button type="submit" class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                    {{ __('Login') }}
                </button>
            </form>

            <div class="mt-6 text-center border-t border-[#e5e5e5] dark:border-[#262626] pt-4">
                <span class="text-xs text-gray-500">{{ __("Don't have an account?") }}</span>
                <a href="{{ route('auth.register') }}" class="text-xs font-bold text-[#1a1a1a] dark:text-[#f3f3f3] hover:text-red-500 transition-colors ml-1">{{ __('Register') }}</a>
            </div>
        </div>
    </div>
</x-app-layout>
