{{--
    How to connect a separate front-end to one site. Shared by the client's API access
    page and the platform console's site page.
    $connection: ApiAccessService::connection()
--}}
@php
    $base = $connection['base_url'] ?? '';
    $uid = 'conn'.substr(md5($base), 0, 6);
@endphp
<div class="card h-100 api-connect">
    <div class="card-header py-2"><h6 class="mb-0"><i data-feather="link-2" class="icon-sm"></i> Connection details</h6></div>
    <div class="card-body">
        <label class="form-label fw-bold small text-uppercase text-muted mb-1" for="{{ $uid }}-base">API base URL</label>
        <div class="input-group mb-1">
            <input id="{{ $uid }}-base" class="form-control font-monospace" value="{{ $base }}" readonly>
            <button class="btn btn-outline-secondary" type="button" data-copy="#{{ $uid }}-base">Copy</button>
        </div>
        @if (count($connection['api_urls']) > 1)
            <small class="text-muted d-block mb-3">Also answers on: {{ collect($connection['api_urls'])->reject(fn ($u) => $u === $base)->implode(', ') }}</small>
        @else
            <div class="mb-3"></div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="border rounded p-2 h-100">
                    <div class="fw-bold small mb-1"><i data-feather="unlock" class="icon-sm text-success"></i> Public content: no token</div>
                    <small class="text-muted">Published content can be read by anyone, e.g. {!! collect($connection['public_endpoints'])->take(6)->map(fn ($p) => '<code>'.e($p).'</code>')->implode(' ') !!}</small>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-2 h-100">
                    <div class="fw-bold small mb-1"><i data-feather="lock" class="icon-sm text-warning"></i> Drafts, editing, shop admin: token</div>
                    <small class="text-muted">Send <code>Authorization: Bearer &lt;token&gt;</code> and <code>Accept: application/json</code>.</small>
                </div>
            </div>
        </div>

        <div class="fw-bold small text-uppercase text-muted mb-1">Webhooks (content changes)</div>
        <table class="table table-sm mb-3">
            <tr><th class="w-25">Front-end</th><td>{{ $connection['frontend_url'] ?: 'Not set' }}</td></tr>
            <tr><th>Webhook URL</th><td>{{ $connection['webhook_url'] ?: 'Not set' }}</td></tr>
            <tr>
                <th>Signing secret</th>
                <td>
                    @if ($connection['webhook_secret'])
                        <div class="input-group input-group-sm">
                            <input id="{{ $uid }}-secret" type="password" class="form-control font-monospace" value="{{ $connection['webhook_secret'] }}" readonly>
                            <button class="btn btn-outline-secondary" type="button" data-reveal="#{{ $uid }}-secret">Show</button>
                            <button class="btn btn-outline-secondary" type="button" data-copy="#{{ $uid }}-secret">Copy</button>
                        </div>
                        <small class="text-muted">Each call carries an <code>X-Wandie-Signature</code> header (HMAC-SHA256 of the body with this secret).</small>
                    @else
                        <span class="text-muted">Set a webhook URL first</span>
                    @endif
                </td>
            </tr>
        </table>
        @unless ($connection['webhook_url'])
            <small class="text-muted d-block mb-3">Webhooks let the front-end refresh as soon as content changes. {{ $webhookHint ?? 'Ask the platform team to set your front-end and webhook URL.' }}</small>
        @endunless

        <div class="fw-bold small text-uppercase text-muted mb-1">Quick start</div>
        <div class="small text-muted mb-1">Environment variables (.env of a Next.js / React app)</div>
<pre class="bg-light border rounded p-2 small mb-2"><code>PUBLIC_CMS_API_URL={{ $base }}
ADMIN_CMS_API_TOKEN=paste-your-token-here   # server side only</code></pre>
        <div class="small text-muted mb-1">JavaScript</div>
<pre class="bg-light border rounded p-2 small mb-2"><code>import axios from 'axios';

const { data: json } = await axios.get(`${process.env.PUBLIC_CMS_API_URL}/blogs`, {
  params: { per_page: 6 },
  headers: { Accept: 'application/json' },
});
// records in json.data, paging in json.meta</code></pre>
        <div class="small text-muted mb-1">cURL (with a token)</div>
<pre class="bg-light border rounded p-2 small mb-0"><code>curl {{ $base }}/me \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN"</code></pre>
    </div>
</div>
