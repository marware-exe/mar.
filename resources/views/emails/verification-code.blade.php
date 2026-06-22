<x-mail::message>
# Verify your email address

Thank you for registering at **Mar.**, the premium multi-vendor clothing marketplace.

Please use the following 6-digit verification code to complete your registration:

<x-mail::panel>
# {{ $code }}
</x-mail::panel>

This code is valid for 15 minutes.

If you did not request this, please ignore this email.

Thanks,<br>
The {{ config('app.name') }} Team
</x-mail::message>
