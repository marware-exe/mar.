<x-mail::message>
# {{ __('Verify Your Email Address') }}

{{ __('Hi there,') }}

{{ __('Thank you for registering at Mar. Store!') }}

{{ __('Please use the following verification code to complete your registration process:') }}

<x-mail::panel>
**{{ $code }}**
</x-mail::panel>

{{ __('If you did not request this, please ignore this email.') }}

{{ __('Thanks,') }}<br>
{{ __('Mar team') }}
</x-mail::message>
