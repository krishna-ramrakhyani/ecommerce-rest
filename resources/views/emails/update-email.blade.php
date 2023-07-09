<x-mail::message>
# Hello {{ $user->name }}

Your email has been updated, please verify your new email using the following link.

<x-mail::button :url="$verificationURL">
Verify
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
