<x-mail::message>
Hello {{ $data['user']->full_name }},

Welcome to Fixitize, a Software for Repair Businesses.

You have created an account. You can sign in to your account using the following credentials:

<p><b>Username:</b> {{ $data['user']->email }}</p>
<p><b>Password:</b> {{ $data['password'] }}</p>
<p><b>Login URL:</b> {{ config('app.url') }}</p>
@php $url = config('app.url');  @endphp
<x-mail::button :url="$url">
Login to Fixitize
</x-mail::button>

Thank you,<br>
{{ config('app.name') }}
</x-mail::message>
