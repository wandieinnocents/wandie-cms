@component('mail::message')
# Your site request was not approved

Thank you for your interest in Wandie CMS. We could not approve the site **{{ $signup->name }}** ({{ $signup->subdomain }}).

@if ($signup->review_note)
**Reason:** {{ $signup->review_note }}
@endif

If you think this is a mistake, reply to this email and we will look at it again.

Thanks,<br>
The Wandie CMS team
@endcomponent
