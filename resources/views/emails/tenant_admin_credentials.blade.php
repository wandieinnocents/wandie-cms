@component('mail::message')
# {{ $isReset ? 'Your password was reset' : 'Your site is ready' }}

@if ($isReset)
A platform administrator gave the account below a new password for **{{ $siteName }}**.
@else
Your Wandie CMS site **{{ $siteName }}** has been created. Sign in to add your content.
@endif

**Email:** {{ $email }}<br>
**Password:** {{ $password }}

@component('mail::button', ['url' => $loginUrl])
Sign in
@endcomponent

Change this password after you sign in (your name, top right, then Profile).

Thanks,<br>
The Wandie CMS team
@endcomponent
