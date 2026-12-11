@component('mail::message')
# API {{ count($tokens) === 1 ? 'token expires' : 'tokens expire' }} soon

{{ count($tokens) === 1 ? 'This API token' : 'These API tokens' }} for **{{ $siteName }}** will stop working on the date shown. Any website or app using {{ count($tokens) === 1 ? 'it' : 'them' }} will get "401 Unauthenticated" errors from then on.

@component('mail::table')
| Token | Owner | Expires |
|:------|:------|:--------|
@foreach ($tokens as $token)
| {{ $token['name'] }} | {{ $token['owner'] }} | {{ $token['expires_at'] }} |
@endforeach
@endcomponent

**What to do:** create a new token, put it in the front-end's settings (e.g. `ADMIN_CMS_API_TOKEN`), redeploy, then revoke the old one.

@component('mail::button', ['url' => $manageUrl])
Manage API tokens
@endcomponent

Thanks,<br>
The Wandie CMS team
@endcomponent
