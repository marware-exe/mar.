<x-mail::message>
# {{ __('Reset your password') }}

{{ __('We received a request to reset your password for your **Mar.** account.') }}

{{ __('Please use the following 6-digit verification code to proceed with resetting your password:') }}

<x-mail::panel>
# {{ $code }}
</x-mail::panel>

{{ __('This code is valid for 15 minutes.') }}

{{ __('If you did not request a password reset, no further action is required.') }}

{{ __('Thanks,') }}<br>
{{ __('Mar team') }}
</x-mail::message>
