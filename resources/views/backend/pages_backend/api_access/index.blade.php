@extends('backend.layouts_backend.master2')

@section('title')
    API access
@endsection

@section('extra_styles')
    <style>
        .apx-hero { position: relative; overflow: hidden; border-radius: 16px; padding: 1.75rem 1.75rem 1.5rem; color: #fff; margin-bottom: 1.25rem;
            background: radial-gradient(ellipse at 90% 0%, rgba(0, 193, 148, .35), transparent 50%), linear-gradient(135deg, #0e2e50 0%, #082039 100%); }
        .apx-hero::after { content: ""; position: absolute; right: -60px; bottom: -90px; width: 260px; height: 260px; border-radius: 50%; background: rgba(255, 255, 255, .05); }
        .apx-hero h4 { color: #fff; font-weight: 800; margin: 0 0 .35rem; }
        .apx-hero p { color: #b9cfe2; margin: 0 0 1.1rem; max-width: 640px; }
        .apx-eyebrow { font-size: .7rem; font-weight: 800; letter-spacing: .16em; text-transform: uppercase; color: #4be3bd; margin-bottom: .4rem; }
        .apx-url { position: relative; z-index: 1; display: flex; align-items: center; gap: .5rem; max-width: 640px; background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .16); border-radius: 12px; padding: .35rem .35rem .35rem .9rem; }
        .apx-url .method { font-size: .7rem; font-weight: 800; color: #0e2e50; background: #4be3bd; border-radius: 6px; padding: .15rem .45rem; }
        .apx-url input { flex: 1; min-width: 0; background: transparent; border: 0; color: #fff; font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .92rem; outline: 0; }
        .apx-url .btn { white-space: nowrap; }
        .apx-hero .apx-also { position: relative; z-index: 1; font-size: .78rem; color: #9fbad1; margin-top: .55rem; }

        .apx-card { border: 1px solid #e8edf3; border-radius: 14px; box-shadow: 0 1px 2px rgba(16, 24, 40, .04); }
        .apx-card > .card-header { background: #fff; border-bottom: 1px solid #eef2f6; padding: .95rem 1.25rem; border-radius: 14px 14px 0 0; }
        .apx-card > .card-header h6 { margin: 0; font-weight: 700; display: flex; align-items: center; gap: .5rem; }
        .apx-card > .card-header small { color: #6b7a8c; }
        .apx-ic { width: 30px; height: 30px; border-radius: 9px; display: inline-grid; place-items: center; background: rgba(0, 193, 148, .12); color: #00a376; flex-shrink: 0; }
        .apx-ic svg { width: 16px; height: 16px; }

        .apx-steps { list-style: none; margin: 0; padding: 0; }
        .apx-steps > li { display: flex; gap: .9rem; padding: .9rem 0; border-bottom: 1px dashed #e3e9f0; }
        .apx-steps > li:last-child { border-bottom: 0; padding-bottom: 0; }
        .apx-num { width: 28px; height: 28px; border-radius: 50%; display: grid; place-items: center; background: #0e2e50; color: #fff; font-size: .78rem; font-weight: 800; flex-shrink: 0; }
        .apx-steps h6 { margin: .2rem 0 .3rem; font-weight: 700; }
        .apx-steps p { margin: 0; color: #6b7a8c; font-size: .86rem; }
        .apx-chips { display: flex; flex-wrap: wrap; gap: .35rem; margin-top: .5rem; }
        .apx-chips code { background: #f1f5f9; color: #0e2e50; border-radius: 6px; padding: .15rem .45rem; font-size: .78rem; }

        .apx-code-tabs { border-bottom: 0; gap: .3rem; }
        .apx-code-tabs .nav-link { border: 0; border-radius: 8px; padding: .35rem .75rem; font-size: .8rem; font-weight: 700; color: #6b7a8c; }
        .apx-code-tabs .nav-link.active { background: #0e2e50; color: #fff; }
        .apx-code { position: relative; background: #0b1b2e; color: #d6e4f0; border-radius: 12px; padding: 1rem 1.1rem; margin: .6rem 0 0; font-size: .8rem; line-height: 1.6; overflow-x: auto; }
        .apx-code .c { color: #6f8aa3; } .apx-code .k { color: #4be3bd; } .apx-code .s { color: #ffd479; }
        .apx-code-copy { position: absolute; top: .55rem; right: .55rem; font-size: .72rem; padding: .2rem .55rem; border-radius: 6px; border: 1px solid rgba(255, 255, 255, .2); background: rgba(255, 255, 255, .08); color: #fff; }
        .apx-code-copy:hover { background: rgba(255, 255, 255, .16); }

        .apx-kv { display: grid; grid-template-columns: 130px 1fr; gap: .55rem .9rem; font-size: .86rem; align-items: center; }
        .apx-kv dt { color: #6b7a8c; font-weight: 600; }
        .apx-kv dd { margin: 0; min-width: 0; word-break: break-all; }
        .apx-muted-pill { display: inline-block; font-size: .75rem; color: #6b7a8c; background: #f1f5f9; border-radius: 999px; padding: .1rem .6rem; }

        .apx-presets { display: grid; gap: .6rem; }
        .apx-preset input { position: absolute; opacity: 0; pointer-events: none; }
        .apx-preset label { display: flex; gap: .8rem; align-items: flex-start; border: 1.5px solid #e3e9f0; border-radius: 12px; padding: .8rem .9rem; cursor: pointer; transition: border-color .15s, background .15s, box-shadow .15s; margin: 0; }
        .apx-preset label:hover { border-color: #b9c8d8; }
        .apx-preset input:checked + label { border-color: #00c194; background: rgba(0, 193, 148, .06); box-shadow: 0 0 0 3px rgba(0, 193, 148, .12); }
        .apx-preset input:focus-visible + label { outline: 3px solid rgba(0, 193, 148, .45); outline-offset: 2px; }
        .apx-preset .apx-ic { width: 34px; height: 34px; }
        .apx-preset.full .apx-ic { background: rgba(217, 71, 91, .12); color: #b02a3e; }
        .apx-preset.write .apx-ic { background: rgba(59, 130, 196, .12); color: #1f5f99; }
        .apx-preset b { display: block; font-size: .9rem; }
        .apx-preset small { color: #6b7a8c; font-size: .78rem; line-height: 1.35; display: block; }
        .apx-preset .apx-check { margin-left: auto; width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cfd8e3; flex-shrink: 0; display: grid; place-items: center; }
        .apx-preset input:checked + label .apx-check { border-color: #00c194; background: #00c194; box-shadow: inset 0 0 0 3px #fff; }

        .apx-new { border: 0; border-radius: 14px; background: linear-gradient(135deg, #e9fbf5, #f3fbff); box-shadow: inset 0 0 0 1.5px #00c194; padding: 1.1rem 1.25rem; margin-bottom: 1.25rem; }
        .apx-new h6 { font-weight: 800; color: #0e2e50; margin: 0 0 .25rem; display: flex; gap: .5rem; align-items: center; }
        .apx-new p { color: #4b5d70; font-size: .85rem; margin: 0 0 .7rem; }
        .apx-new input { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; background: #fff !important; }

        .apx-table { margin: 0; }
        .apx-table thead th { background: #f8fafc; color: #6b7a8c; font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; border-bottom: 1px solid #e8edf3; padding: .75rem 1.1rem; }
        .apx-table td { padding: .85rem 1.1rem; vertical-align: middle; border-color: #f0f3f7; font-size: .86rem; }
        .apx-token { display: flex; align-items: center; gap: .7rem; }
        .apx-token .apx-ic { width: 36px; height: 36px; border-radius: 10px; background: #eef3f8; color: #0e2e50; }
        .apx-token b { display: block; }
        .apx-token small { color: #8a97a6; }
        .apx-scope { display: inline-flex; align-items: center; gap: .3rem; font-size: .74rem; font-weight: 700; border-radius: 999px; padding: .2rem .6rem; }
        .apx-scope.read { background: rgba(0, 193, 148, .12); color: #00875f; }
        .apx-scope.write { background: rgba(59, 130, 196, .12); color: #1f5f99; }
        .apx-scope.full { background: rgba(217, 71, 91, .12); color: #b02a3e; }
        .apx-scope.other { background: #f1f5f9; color: #475569; }
        .apx-status { display: inline-flex; align-items: center; gap: .35rem; font-size: .78rem; font-weight: 600; }
        .apx-status::before { content: ""; width: 8px; height: 8px; border-radius: 50%; background: currentColor; }
        .apx-status.on { color: #00a376; } .apx-status.idle { color: #8a97a6; } .apx-status.off { color: #d9475b; } .apx-status.soon { color: #c26a00; }
        .apx-soon { display: inline-flex; align-items: center; gap: .3rem; font-size: .72rem; font-weight: 700; color: #8a4b00; background: #fff4e0; border: 1px solid #ffd79a; border-radius: 999px; padding: .1rem .55rem; margin-left: .35rem; }
        .apx-warn { border-radius: 14px; background: #fff8eb; border: 1px solid #ffd79a; color: #6b4300; padding: .85rem 1.1rem; margin-bottom: 1.25rem; display: flex; gap: .7rem; align-items: flex-start; }
        .apx-empty { text-align: center; padding: 2.5rem 1rem; color: #6b7a8c; }
        .apx-empty .apx-ic { width: 52px; height: 52px; border-radius: 16px; margin-bottom: .75rem; }
        .apx-empty .apx-ic svg { width: 24px; height: 24px; }
    </style>
@endsection

@section('content')
    @php
        $base = $connection['base_url'] ?? '';
        $now = now();
        $active = $tokens->where('expired', false);
        $soon = $tokens->where('expiring_soon', true);
        $recent = $tokens->filter(fn ($t) => $t['last_used_at'] && $t['last_used_at']->gt($now->copy()->subDays(7)));
        $scopeClass = fn (array $abilities) => match (true) {
            $abilities === ['*'] => 'full',
            in_array('content:write', $abilities, true) => 'write',
            in_array('content:read', $abilities, true) => 'read',
            default => 'other',
        };
        $presetIcons = ['content_read' => ['read', 'eye'], 'content_write' => ['write', 'edit-3'], 'full' => ['full', 'shield']];
    @endphp

    {{-- Header --}}
    <div class="apx-hero">
        <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap position-relative" style="z-index:1">
            <div class="apx-eyebrow">Super Admin · Developers</div>
            <a href="{{ route('menu.super_admin') }}" class="btn btn-sm btn-outline-light"><i data-feather="arrow-left" class="icon-sm"></i> Super Admin</a>
        </div>
        <h4>API access</h4>
        <p>Connect a separate website or app (React, Next.js, mobile) to this site. Published content is open to read; tokens unlock drafts, editing and the back office.</p>
        <div class="apx-url">
            <span class="method">API</span>
            <input id="apx-base" value="{{ $base }}" readonly aria-label="API base URL">
            <button class="btn btn-sm btn-light" type="button" data-copy="#apx-base"><i data-feather="copy" class="icon-sm"></i> Copy</button>
        </div>
        @if (count($connection['api_urls']) > 1)
            <div class="apx-also">Also answers on {{ collect($connection['api_urls'])->reject(fn ($u) => $u === $base)->implode(', ') }}</div>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @if ($new = session('new_token'))
        <div class="apx-new" role="status">
            <h6><i data-feather="check-circle" class="icon-sm text-success"></i> "{{ $new['name'] }}" is ready</h6>
            <p>Copy the token now and store it safely (e.g. <code>ADMIN_CMS_API_TOKEN</code> in your front-end's server settings). It is never shown again.</p>
            <div class="input-group">
                <input type="text" class="form-control" id="new-token" value="{{ $new['token'] }}" readonly>
                <button class="btn btn-dark" type="button" data-copy="#new-token"><i data-feather="copy" class="icon-sm"></i> Copy token</button>
            </div>
        </div>
    @endif

    @if ($soon->isNotEmpty())
        <div class="apx-warn" role="alert">
            <i data-feather="clock" class="icon-sm mt-1"></i>
            <div>
                <strong>{{ $soon->count() === 1 ? '1 token expires' : $soon->count().' tokens expire' }} within {{ \App\Services\Api\ApiAccessService::EXPIRY_WARNING_DAYS }} days:</strong>
                {{ $soon->map(fn ($t) => $t['name'].' ('.$t['expires_at']->format('j M').')')->implode(', ') }}.
                Create a replacement, update the front-end, then revoke the old one.
            </div>
        </div>
    @endif

    {{-- Figures --}}
    <div class="row g-3 mb-3">
        @foreach ([
            ['Tokens', $tokens->count(), 'key', 'navy', 'On this site'],
            ['Active', $active->count(), 'check-circle', 'teal', ($tokens->count() - $active->count()).' expired · '.$soon->count().' expiring soon'],
            ['Used this week', $recent->count(), 'activity', 'purple', 'Called the API in 7 days'],
            ['Webhooks', $connection['webhook_url'] ? 'On' : 'Off', 'radio', $connection['webhook_url'] ? 'cyan' : 'warning', $connection['webhook_url'] ? 'Front-end is notified' : 'Not set up'],
        ] as [$label, $value, $icon, $tone, $sub])
            <div class="col-6 col-xl-3">
                <div class="metric-card {{ $tone }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="stat-label">{{ $label }}</p>
                            <p class="stat-number">{{ $value }}</p>
                            <p class="stat-sub mb-0">{{ $sub }}</p>
                        </div>
                        <i data-feather="{{ $icon }}" style="opacity:.75"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-3">
        {{-- How to connect --}}
        <div class="col-xl-7">
            <div class="card apx-card h-100">
                <div class="card-header"><h6><span class="apx-ic"><i data-feather="book-open"></i></span> Connect your front-end</h6></div>
                <div class="card-body">
                    <ol class="apx-steps">
                        <li>
                            <span class="apx-num">1</span>
                            <div>
                                <h6>Read published content: no token needed</h6>
                                <p>Call the API base URL from anywhere, even the browser.</p>
                                <div class="apx-chips">@foreach ($connection['public_endpoints'] as $endpoint)<code>{{ $endpoint }}</code>@endforeach</div>
                            </div>
                        </li>
                        <li>
                            <span class="apx-num">2</span>
                            <div>
                                <h6>Drafts, editing and admin data: send a token</h6>
                                <p>Create a token on the right, keep it on your server, and send it with every request:</p>
                                <div class="apx-chips"><code>Authorization: Bearer &lt;token&gt;</code><code>Accept: application/json</code></div>
                            </div>
                        </li>
                        <li>
                            <span class="apx-num">3</span>
                            <div class="flex-grow-1 min-w-0">
                                <h6>Copy a starter</h6>
                                <ul class="nav apx-code-tabs" role="tablist">
                                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#apx-env" type="button" role="tab">.env</button></li>
                                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#apx-js" type="button" role="tab">JavaScript</button></li>
                                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#apx-curl" type="button" role="tab">cURL</button></li>
                                </ul>
                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="apx-env" role="tabpanel">
<pre class="apx-code"><button type="button" class="apx-code-copy" data-copy-text="PUBLIC_CMS_API_URL={{ $base }}&#10;ADMIN_CMS_API_TOKEN=paste-your-token-here">Copy</button><code><span class="k">PUBLIC_CMS_API_URL</span>=<span class="s">{{ $base }}</span>
<span class="k">ADMIN_CMS_API_TOKEN</span>=<span class="s">paste-your-token-here</span>   <span class="c"># server side only</span></code></pre>
                                    </div>
                                    <div class="tab-pane fade" id="apx-js" role="tabpanel">
<pre class="apx-code"><button type="button" class="apx-code-copy" data-copy-from="#apx-js-code">Copy</button><code id="apx-js-code">import axios from 'axios';

<span class="c">// Published content (no token): records in json.data, paging in json.meta</span>
const { data: json } = await axios.get(`${process.env.PUBLIC_CMS_API_URL}/blogs`, {
  params: { per_page: 6 },
  headers: { Accept: 'application/json' },
});

<span class="c">// Server side, with a token</span>
const { data: me } = await axios.get(`${process.env.PUBLIC_CMS_API_URL}/me`, {
  headers: {
    Accept: 'application/json',
    Authorization: `Bearer ${process.env.ADMIN_CMS_API_TOKEN}`,
  },
});</code></pre>
                                    </div>
                                    <div class="tab-pane fade" id="apx-curl" role="tabpanel">
<pre class="apx-code"><button type="button" class="apx-code-copy" data-copy-from="#apx-curl-code">Copy</button><code id="apx-curl-code">curl {{ $base }}/me \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN"</code></pre>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <span class="apx-num">4</span>
                            <div class="flex-grow-1 min-w-0">
                                <h6>Refresh on changes with webhooks</h6>
                                <dl class="apx-kv mt-2 mb-0">
                                    <dt>Front-end</dt>
                                    <dd>{!! $connection['frontend_url'] ? e($connection['frontend_url']) : '<span class="apx-muted-pill">Not set</span>' !!}</dd>
                                    <dt>Webhook URL</dt>
                                    <dd>{!! $connection['webhook_url'] ? e($connection['webhook_url']) : '<span class="apx-muted-pill">Not set</span>' !!}</dd>
                                    <dt>Signing secret</dt>
                                    <dd>
                                        @if ($connection['webhook_secret'])
                                            <div class="input-group input-group-sm">
                                                <input id="apx-secret" type="password" class="form-control font-monospace" value="{{ $connection['webhook_secret'] }}" readonly>
                                                <button class="btn btn-outline-secondary" type="button" data-reveal="#apx-secret">Show</button>
                                                <button class="btn btn-outline-secondary" type="button" data-copy="#apx-secret">Copy</button>
                                            </div>
                                        @else
                                            <span class="apx-muted-pill">Set a webhook URL first</span>
                                        @endif
                                    </dd>
                                </dl>
                                <p class="mt-2">
                                    @if ($connection['webhook_url'])
                                        Each call is signed: check the <code>X-Wandie-Signature</code> header (HMAC-SHA256 of the body with the secret).
                                    @else
                                        Ask the platform team to set your front-end and webhook URL, so your site refreshes as soon as content changes.
                                    @endif
                                </p>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- Create a token --}}
        <div class="col-xl-5">
            <div class="card apx-card h-100">
                <div class="card-header"><h6><span class="apx-ic"><i data-feather="plus"></i></span> Create a token</h6></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('api_access.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="token-name">Name</label>
                            <input id="token-name" name="name" class="form-control" required maxlength="100" placeholder="e.g. Next.js website" value="{{ old('name') }}">
                            <small class="text-muted">Where it is used, so you know which one to revoke later.</small>
                        </div>
                        <div class="mb-3">
                            <span class="form-label fw-bold d-block">What it may do</span>
                            <div class="apx-presets" role="radiogroup">
                                @foreach ($presets as $key => $preset)
                                    @php([$tone, $icon] = $presetIcons[$key] ?? ['read', 'key'])
                                    <div class="apx-preset {{ $tone }}">
                                        <input type="radio" name="preset" id="preset-{{ $key }}" value="{{ $key }}" @checked(old('preset', 'content_read') === $key)>
                                        <label for="preset-{{ $key }}">
                                            <span class="apx-ic"><i data-feather="{{ $icon }}"></i></span>
                                            <span><b>{{ $preset['label'] }}</b><small>{{ $preset['description'] }}</small></span>
                                            <span class="apx-check" aria-hidden="true"></span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="token-expiry">Expires</label>
                            <select id="token-expiry" name="expires_in_days" class="form-select">
                                <option value="">Never</option>
                                @foreach ([30 => 'In 30 days', 90 => 'In 90 days', 180 => 'In 6 months', 365 => 'In 1 year'] as $days => $label)
                                    <option value="{{ $days }}" @selected((string) old('expires_in_days') === (string) $days)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-primary w-100 py-2"><i data-feather="key" class="icon-sm me-1"></i> Create token</button>
                        <p class="small text-muted text-center mt-2 mb-0">The token is shown once. Only a secure hash is stored.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Tokens --}}
    <div class="card apx-card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6><span class="apx-ic"><i data-feather="key"></i></span> Tokens on this site</h6>
            <small>{{ $tokens->count() }} {{ \Illuminate\Support\Str::plural('token', $tokens->count()) }}</small>
        </div>
        @if ($tokens->isEmpty())
            <div class="apx-empty">
                <span class="apx-ic"><i data-feather="key"></i></span>
                <h6 class="mb-1">No tokens yet</h6>
                <p class="mb-0 small">Published content works without one. Create a token when your front-end needs drafts, editing or admin data.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table apx-table">
                    <thead>
                    <tr>
                        <th>Token</th>
                        <th>Access</th>
                        <th>Status</th>
                        <th>Last used</th>
                        <th>Expires</th>
                        <th class="text-end"><span class="visually-hidden">Actions</span></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($tokens as $token)
                        @php($status = match (true) {
                            $token['expired'] => ['off', 'Expired'],
                            $token['expiring_soon'] => ['soon', 'Expiring soon'],
                            (bool) $token['last_used_at'] => ['on', 'Active'],
                            default => ['idle', 'Not used yet'],
                        })
                        <tr>
                            <td>
                                <div class="apx-token">
                                    <span class="apx-ic"><i data-feather="key"></i></span>
                                    <div><b>{{ $token['name'] }}</b><small>{{ $token['owner'] }} · created {{ $token['created_at']?->format('j M Y') }}</small></div>
                                </div>
                            </td>
                            <td><span class="apx-scope {{ $scopeClass($token['abilities']) }}">{{ $token['scope'] }}</span></td>
                            <td><span class="apx-status {{ $status[0] }}">{{ $status[1] }}</span></td>
                            <td>{{ $token['last_used_at']?->diffForHumans() ?? '—' }}</td>
                            <td>
                                {{ $token['expires_at']?->format('j M Y') ?? 'Never' }}
                                @if ($token['expiring_soon'])<span class="apx-soon" title="Expires {{ $token['expires_at']->diffForHumans() }}"><i data-feather="clock" style="width:12px;height:12px"></i> {{ $token['expires_at']->diffForHumans(null, true) }} left</span>@endif
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('api_access.destroy', $token['id']) }}" class="d-inline js-swal-confirm"
                                      data-swal-title="Revoke this token?" data-swal-text="Apps using &quot;{{ $token['name'] }}&quot; will stop working straight away." data-swal-confirm="Revoke">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i data-feather="slash" class="icon-sm"></i> Revoke</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@section('extra_scripts')
    @include('partials.api_access.copy_script')
@endsection
