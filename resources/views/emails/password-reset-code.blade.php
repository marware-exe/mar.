<x-mail::message>
# Reset your password

We received a request to reset your password for your **Mar.** account.

Please use the following 6-digit verification code to proceed with resetting your password:

<x-mail::panel>
# {{ $code }}
</x-mail::panel>

This code is valid for 15 minutes.

If you did not request a password reset, no further action is required.

Thanks,<br>
The {{ config('app.name') }} Team
</x-mail::message>
