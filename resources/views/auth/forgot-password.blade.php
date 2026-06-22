<x-app-layout>
    <div class="min-h-[60vh] flex flex-col justify-center items-center">
        <div class="w-full max-w-md bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-8 shadow-sm">
            <h2 class="text-2xl font-bold tracking-tight mb-2 text-center uppercase">{{ __('Forgot Password') }}</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 text-center mb-6">Enter your email and we'll send you a password reset code.</p>

            @if(session('error'))
                <div class="mb-4 p-3 bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-xs font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('auth.forgot-password.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('Email Address') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-2 text-xs focus:outline-none focus:border-red-500 rounded-none @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-[#1a1a1a] text-white dark:bg-[#f3f3f3] dark:text-[#1a1a1a] py-3 text-xs font-bold tracking-widest uppercase hover:bg-red-500 dark:hover:bg-red-500 dark:hover:text-white transition-colors duration-300 rounded-none">
                    {{ __('Send Reset Code') }}
                </button>
            </form>

            <div class="mt-6 text-center border-t border-[#e5e5e5] dark:border-[#262626] pt-4">
                <span class="text-xs text-gray-500">{{ __('Back to') }}</span>
                <a href="{{ route('auth.login') }}" class="text-xs font-bold text-[#1a1a1a] dark:text-[#f3f3f3] hover:text-red-500 transition-colors ml-1">{{ __('Login') }}</a>
            </div>
        </div>
    </div>
</x-app-layout>
