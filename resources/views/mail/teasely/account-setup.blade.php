<x-mail::message>
# {{ __('Welcome, :name!', ['name' => $firstName]) }}

{{ __('Thanks for joining :app. Confirm your email once and you are ready for smarter matches and clearer conversations.', ['app' => config('app.name')]) }}

<x-mail::panel>
{{ __('Finish verification to unlock messaging, matches, and premium profile tools.') }}
</x-mail::panel>

<x-mail::button :url="$verificationUrl" color="primary">
{{ __('Confirm email address') }}
</x-mail::button>

{{ __('Prefer the scenic route? Paste this link into your browser:') }}

<x-mail::subcopy>
{{ $verificationUrl }}
</x-mail::subcopy>

{{ $supportCopy }}

{{ __('See you inside,') }}<br>
{{ config('app.name') }}
</x-mail::message>
