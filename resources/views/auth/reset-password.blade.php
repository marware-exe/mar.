<x-app-layout>
    <div class="min-h-[60vh] flex flex-col justify-center items-center">
        <div class="w-full max-w-md bg-white dark:bg-[#121212] border border-[#e5e5e5] dark:border-[#262626] p-8 shadow-sm">
            <h2 class="text-2xl font-bold tracking-tight mb-2 text-center uppercase">{{ __('Reset Password') }}</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 text-center mb-6">Enter the verification code and set your new password.</p>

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

            <form action="{{ route('auth.reset-password.post') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">

                <div>
                    <label for="code" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1 text-center">{{ __('6-Digit Code') }}</label>
                    <input type="text" id="code" name="code" required maxlength="6" minlength="6" autofocus placeholder="000000" class="w-full bg-gray-50 dark:bg-[#151515] border border-gray-200 dark:border-[#262626] px-3 py-3 text-2xl font-bold text-center tracking-[1em] focus:outline-none focus:border-red-500 rounded-none @error('code') border-red-500 @enderror">
                    @error('code')
                        <p class="text-red-500 text-[10px] mt-1 font-bold text-center">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">{{ __('New Password') }}</label>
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
                    {{ __('Reset Password') }}
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
