<x-mail::message>
# Hello {{$user->name}}

The body of your message.

<x-mail::button :url="$verificationURL">
Verify
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
