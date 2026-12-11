@component('mail::message')
# A new site is waiting for approval

**{{ $signup->name }}** asked for a site through self-service sign-up. Nothing is created until you approve it.

**Address:** {{ $signup->subdomain }}<br>
**Email:** {{ $signup->email }}<br>
**From IP:** {{ $signup->ip_address ?? 'unknown' }}<br>
**Sent:** {{ $signup->created_at?->format('Y-m-d H:i') }}

@component('mail::button', ['url' => $reviewUrl])
Review the sign-up
@endcomponent

Thanks,<br>
Wandie CMS
@endcomponent
