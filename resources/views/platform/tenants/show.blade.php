@extends('platform.layout')

@section('title', $tenant->name)
@section('subtitle', 'Client site')

@section('content')
    @php
        $usage = $tenant->usage ?? [];
        $storageMb = isset($usage['storage_bytes']) ? $usage['storage_bytes'] / 1048576 : null;
    @endphp

    @if ($credentials = session('credentials'))
        <div class="alert alert-warning pf-alert">
            <i data-feather="key"></i>
            <div>
                <strong>{{ ($credentials['reset'] ?? false) ? 'Password reset.' : 'Site created.' }}</strong>
                @if ($credentials['emailed'] ?? false) The sign-in details were also emailed to the admin. @endif
                @if ($credentials['password'] === null)
                    The Super Admin signs in at <a href="{{ $tenant->url('/login') }}" target="_blank" rel="noopener">{{ $tenant->url('/login') }}</a> with <code class="user-select-all">{{ $credentials['email'] }}</code> and the password you chose.
                @else
                    Save these credentials now; the password is not shown again.<br>
                    Email: <code class="user-select-all">{{ $credentials['email'] }}</code> · Password: <code class="user-select-all">{{ $credentials['password'] }}</code>
                @endif
            </div>
        </div>
    @endif

    <div class="pf-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="pf-site-mark">{{ mb_substr($tenant->name, 0, 1) }}</span>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h1>{{ $tenant->name }}</h1>
                        @include('platform.partials.status_pill', ['status' => $tenant->status])
                        @if ($isLegacy)<span class="pf-chip">Imported</span>@endif
                    </div>
                    <div class="small mt-1 opacity-75">
                        {{ $tenant->id }} ·
                        @if ($tenant->url())<a href="{{ $tenant->url() }}" target="_blank" rel="noopener">{{ $tenant->primaryDomain() }}</a> · @endif
                        created {{ $tenant->created_at?->format('j M Y') }}
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if ($tenant->url())
                    <a class="btn btn-light btn-sm" href="{{ $tenant->url('/admin') }}" target="_blank" rel="noopener"><i data-feather="external-link"></i> Open admin</a>
                @endif
                @if ($tenant->isActive())
                    <form method="POST" action="{{ route('platform.tenants.impersonate', $tenant) }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm" title="Opens the site's admin signed in as its Super Admin"><i data-feather="log-in"></i> Sign in as admin</button>
                    </form>
                    <form method="POST" action="{{ route('platform.tenants.suspend', $tenant) }}" data-confirm="Suspend {{ $tenant->name }}? Its website, admin and API stop answering until you activate it.">
                        @csrf
                        <button class="btn btn-outline-light btn-sm"><i data-feather="pause-circle"></i> Suspend</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('platform.tenants.activate', $tenant) }}">
                        @csrf
                        <button class="btn btn-light btn-sm"><i data-feather="play-circle"></i> Activate</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach ([
            ['Users', $usage['users'] ?? '—', 'users', null],
            ['Storage', $storageMb !== null ? number_format($storageMb, 1).' MB' : '—', 'hard-drive', null],
            ['Content records', $usage['content_records'] ?? '—', 'file-text', null],
            ['Shop orders', $usage['orders'] ?? '—', 'shopping-cart', null],
            ['API tokens', $usage['api_tokens'] ?? '—', 'key', null],
        ] as [$label, $value, $icon, $pct])
            <div class="col-sm-6 col-lg-4 col-xxl">
                <div class="usage-tile">
                    <div class="usage-icon" aria-hidden="true"><i data-feather="{{ $icon }}"></i></div>
                    <div class="flex-grow-1">
                        <div class="usage-value">{{ $value }}</div>
                        <div class="usage-label">{{ $label }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <nav class="pf-tabs" role="tablist" aria-label="Site sections">
        <button type="button" class="pf-tab active" id="tab-overview" data-bs-toggle="tab" data-bs-target="#overview" role="tab" aria-controls="overview" aria-selected="true"><i data-feather="grid"></i> Overview</button>
        <button type="button" class="pf-tab" id="tab-settings" data-bs-toggle="tab" data-bs-target="#settings" role="tab" aria-controls="settings" aria-selected="false"><i data-feather="sliders"></i> Settings</button>
        <button type="button" class="pf-tab" id="tab-domains" data-bs-toggle="tab" data-bs-target="#domains" role="tab" aria-controls="domains" aria-selected="false"><i data-feather="link"></i> Domains<span class="pf-tab-count">{{ $tenant->domains->count() + count($pending) }}</span></button>
        <button type="button" class="pf-tab" id="tab-api-access" data-bs-toggle="tab" data-bs-target="#api-access" role="tab" aria-controls="api-access" aria-selected="false"><i data-feather="code"></i> API access<span class="pf-tab-count">{{ $apiTokens->count() }}</span></button>
        <button type="button" class="pf-tab" id="tab-backups" data-bs-toggle="tab" data-bs-target="#backups" role="tab" aria-controls="backups" aria-selected="false"><i data-feather="database"></i> Backups<span class="pf-tab-count">{{ count($backups) }}</span></button>
        <button type="button" class="pf-tab" id="tab-support" data-bs-toggle="tab" data-bs-target="#support" role="tab" aria-controls="support" aria-selected="false"><i data-feather="life-buoy"></i> Support</button>
        <button type="button" class="pf-tab" id="tab-activity" data-bs-toggle="tab" data-bs-target="#activity" role="tab" aria-controls="activity" aria-selected="false"><i data-feather="activity"></i> Activity</button>
    </nav>

    <div class="tab-content pf-tab-content">
        <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="tab-overview" tabindex="0">
            <div class="row g-4">
                <div class="col-xl-6">
            {{-- Details --}}
            <div class="card pf-card mb-4">
                <div class="card-header"><span><i data-feather="info" class="me-1"></i> Details</span></div>
                <div class="card-body">
                    <dl class="pf-facts">
                        <dt>Site id</dt><dd><code>{{ $tenant->id }}</code></dd>
                        <dt>Database</dt><dd><code>{{ $tenant->database()->getName() }}</code></dd>
                        <dt>Created</dt><dd>{{ $tenant->created_at?->format('j M Y, H:i') }}</dd>
                        <dt>Contact</dt><dd>{{ $tenant->contact_email ?: '—' }}</dd>
                        <dt>Front-end</dt><dd>{{ $tenant->frontend_url ?: '—' }}</dd>
                        <dt>Last content change</dt><dd>{{ isset($usage['last_content_change_at']) ? \Illuminate\Support\Carbon::parse($usage['last_content_change_at'])->diffForHumans() : '—' }}</dd>
                    </dl>
                    <div class="form-text mt-3">Usage updated {{ isset($usage['collected_at']) ? \Illuminate\Support\Carbon::parse($usage['collected_at'])->diffForHumans() : 'never' }} (hourly, <code>tenants:usage</code>).</div>
                </div>
            </div>

                </div>
                <div class="col-xl-6">
            <div class="card pf-card mb-4">
                <div class="card-header"><span><i data-feather="compass" class="me-1"></i> Quick actions</span></div>
                <div class="card-body">
                    <div class="pf-quick">
                        <a href="#settings" data-tab-link="settings"><i data-feather="sliders"></i><span>Edit settings<small>Name, contact, front-end, webhook</small></span></a>
                        <a href="#domains" data-tab-link="domains"><i data-feather="link"></i><span>Domains<small>{{ $tenant->domains->count() }} connected{{ count($pending) ? ' · '.count($pending).' waiting for DNS' : '' }}</small></span></a>
                        <a href="#api-access" data-tab-link="api-access"><i data-feather="code"></i><span>API access<small>{{ $apiTokens->count() }} {{ \Illuminate\Support\Str::plural('token', $apiTokens->count()) }}</small></span></a>
                        <a href="#backups" data-tab-link="backups"><i data-feather="database"></i><span>Backups<small>{{ count($backups) }} kept</small></span></a>
                        <a href="#support" data-tab-link="support"><i data-feather="life-buoy"></i><span>Support<small>Reset an admin password</small></span></a>
                    </div>
                </div>
            </div>
            <div class="card pf-card mb-4">
                <div class="card-header"><span><i data-feather="activity" class="me-1"></i> Latest activity</span><a href="#activity" class="small" data-tab-link="activity">See all</a></div>
                <div class="card-body py-2">
                    @forelse ($activity->take(5) as $log)
                        <div class="pf-list-item">
                            <div>
                                <p class="pf-list-title">{{ \Illuminate\Support\Str::headline(str_replace('.', ' ', $log->action)) }}</p>
                                <p class="pf-list-meta">{{ $log->actor }} · {{ $log->created_at?->diffForHumans() }}</p>
                            </div>
                            <span class="pf-chip">{{ $log->via }}</span>
                        </div>
                    @empty
                        <div class="pf-empty"><i data-feather="activity"></i><p class="mb-0">Nothing recorded yet.</p></div>
                    @endforelse
                </div>
            </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="tab-settings" tabindex="0">
            <div class="row g-4">
                <div class="col-xl-8">
            {{-- Settings --}}
            <div class="card pf-card mb-4">
                <div class="card-header"><span><i data-feather="sliders" class="me-1"></i> Site settings</span></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('platform.tenants.settings', $tenant) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">Site name</label>
                                <input id="name" name="name" class="form-control" value="{{ old('name', $tenant->name) }}" required maxlength="120">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_email">Contact email</label>
                                <input id="contact_email" type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $tenant->contact_email) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="frontend_url">Front-end URL</label>
                                <input id="frontend_url" type="url" name="frontend_url" class="form-control" value="{{ old('frontend_url', $tenant->frontend_url) }}" placeholder="https://www.client.com">
                                <div class="form-text">The client's separate website, if any.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="webhook_url">Content webhook URL</label>
                                <input id="webhook_url" type="url" name="webhook_url" class="form-control" value="{{ old('webhook_url', $tenant->webhook_url) }}" placeholder="https://www.client.com/api/revalidate">
                                <div class="form-text">Receives a signed POST whenever content changes, so the front-end can refresh. Leave empty for none.</div>
                            </div>
                        </div>
                        <button class="btn btn-pf mt-3"><i data-feather="save"></i> Save changes</button>
                    </form>

                    @if ($tenant->webhook_url)
                        <hr>
                        <div class="small">
                            <div class="mb-2">Webhook secret (check the <code>X-Wandie-Signature</code> header with it):
                                <code class="user-select-all">{{ $tenant->webhook_secret }}</code></div>
                            <div class="d-flex gap-2">
                                <form method="POST" action="{{ route('platform.tenants.webhook.test', $tenant) }}">@csrf<button class="btn btn-sm btn-outline-secondary">Send test webhook</button></form>
                                <form method="POST" action="{{ route('platform.tenants.webhook.rotate', $tenant) }}" data-confirm="The front-end must be updated with the new secret. Continue?">@csrf<button class="btn btn-sm btn-outline-secondary">New secret</button></form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Danger zone --}}
            <div class="card pf-card border-danger">
                <div class="card-header text-danger"><span><i data-feather="alert-octagon" class="me-1"></i> Delete site</span></div>
                <div class="card-body">
                    <p class="small text-muted mb-2">
                        @if ($isLegacy)
                            Removes the site and its domains. The imported database <code>{{ $tenant->database()->getName() }}</code> is kept.
                        @else
                            Permanently deletes the site <strong>and its database</strong>. This cannot be undone.
                        @endif
                    </p>
                    <form method="POST" action="{{ route('platform.tenants.destroy', $tenant) }}" class="d-flex gap-2">
                        @csrf
                        @method('DELETE')
                        <input name="confirm_id" class="form-control" placeholder="Type {{ $tenant->id }} to confirm" required>
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="domains" role="tabpanel" aria-labelledby="tab-domains" tabindex="0">
            <div class="row g-4">
                <div class="col-xl-8">
            {{-- Domains --}}
            <div class="card pf-card mb-4">
                <div class="card-header"><span><i data-feather="link" class="me-1"></i> Domains</span>
                </div>
                <div class="card-body">
                    <p class="small text-muted">The CMS (website, admin and API) answers on these addresses. A client's separate front-end does not need to be listed here.</p>
                    @foreach ($tenant->domains as $d)
                        <div class="pf-list-item">
                            <div>
                                <p class="pf-list-title">@include('platform.tenants._domain', ['domain' => $d->domain])</p>
                                <p class="pf-list-meta">
                                    {{ str_contains($d->domain, '.') ? 'Custom domain' : 'Platform subdomain' }}{{ $loop->first ? ' · primary' : '' }}
                                </p>
                            </div>
                            <span class="d-flex gap-2 align-items-center">
                                <span class="pf-pill success">Live</span>
                                @if ($tenant->domains->count() > 1)
                                    <form method="POST" action="{{ route('platform.tenants.domains.destroy', [$tenant, $d->domain]) }}" data-confirm="Remove {{ $d->domain }}?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-link text-danger p-0">Remove</button>
                                    </form>
                                @endif
                            </span>
                        </div>
                    @endforeach
                    @foreach ($pending as $domain => $record)
                        <div class="pf-list-item d-block">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="pf-list-title">{{ $domain }}</p>
                                    <p class="pf-list-meta">Waiting for the client's DNS records</p>
                                </div>
                                <span class="d-flex gap-2 align-items-center">
                                    <span class="pf-pill warning">Waiting for DNS</span>
                                    <form method="POST" action="{{ route('platform.tenants.domains.verify', [$tenant, $domain]) }}">@csrf<button class="btn btn-sm btn-teal">Verify</button></form>
                                    <form method="POST" action="{{ route('platform.tenants.domains.destroy', [$tenant, $domain]) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-link text-danger p-0">Cancel</button></form>
                                </span>
                            </div>
                            <div class="table-responsive mt-2">
                                <table class="table table-sm table-bordered small mb-0">
                                    <tr class="table-light"><th>Type</th><th>Name</th><th>Value</th></tr>
                                    <tr><td>TXT</td><td><code>{{ $record['name'] }}</code></td><td><code class="user-select-all">{{ $record['value'] }}</code></td></tr>
                                    <tr><td>{{ $record['target'] && filter_var($record['target'], FILTER_VALIDATE_IP) ? 'A' : 'CNAME' }}</td><td><code>{{ $domain }}</code></td>
                                        <td><code>{{ $record['target'] ?: 'your server (set PLATFORM_DNS_TARGET)' }}</code></td></tr>
                                </table>
                            </div>
                        </div>
                    @endforeach
                    <form method="POST" action="{{ route('platform.tenants.domains.store', $tenant) }}" class="d-flex gap-2 mt-3">
                        @csrf
                        <input name="domain" class="form-control" placeholder="www.client.com" required>
                        <button class="btn btn-pf text-nowrap"><i data-feather="plus"></i> Add domain</button>
                    </form>
                </div>
            </div>

                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="api-access" role="tabpanel" aria-labelledby="tab-api-access" tabindex="0">
            {{-- API access --}}
            <div class="card pf-card mb-4">
                <div class="card-header"><span><i data-feather="code" class="me-1"></i> API access</span><span class="small text-muted fw-normal">For the client's separate front-end</span></div>
                <div class="card-body">
                    @if ($new = session('new_token'))
                        <div class="alert alert-warning pf-alert"><i data-feather="key"></i>
                            <div class="flex-grow-1">
                                <strong>Token "{{ $new['name'] }}" created for {{ $new['owner'] }}.</strong> Copy it now and give it to the client's developer: it is not shown again.
                                <div class="input-group mt-2">
                                    <input type="text" class="form-control font-monospace" id="new-token" value="{{ $new['token'] }}" readonly>
                                    <button class="btn btn-dark" type="button" data-copy="#new-token">Copy</button>
                                </div>
                            </div>
                        </div>
                    @endif

                    @include('partials.api_access.connection', ['connection' => $apiConnection, 'webhookHint' => 'Set them in Site settings above.'])

                    <h6 class="mt-4 mb-2">Tokens on this site <span class="text-muted fw-normal small">({{ $apiTokens->count() }})</span></h6>
                    <p class="small text-muted mb-2">The client manages its own tokens in its admin under <strong>Administration → API Access &amp; Tokens</strong>{{ $tenant->url() ? ' ('.$tenant->url('/admin/api-access').')' : '' }}.</p>
                    <div class="border rounded mb-3">
                        @include('partials.api_access.tokens', [
                            'tokens' => $apiTokens,
                            'revokeUrl' => fn ($id) => route('platform.tenants.api_tokens.destroy', [$tenant, $id]),
                            'method' => 'DELETE',
                        ])
                    </div>

                    <form method="POST" action="{{ route('platform.tenants.api_tokens.store', $tenant) }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label small" for="api-token-name">New token for the Super Admin</label>
                            <input id="api-token-name" name="name" class="form-control" required maxlength="100" placeholder="e.g. Next.js website">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small" for="api-token-preset">Access</label>
                            <select id="api-token-preset" name="preset" class="form-select">
                                @foreach (\App\Services\Api\ApiAccessService::PRESETS as $key => $preset)
                                    <option value="{{ $key }}">{{ $preset['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small" for="api-token-expiry">Expires</label>
                            <select id="api-token-expiry" name="expires_in_days" class="form-select">
                                <option value="">Never</option>
                                <option value="90">90 days</option>
                                <option value="365">1 year</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-grid"><button class="btn btn-pf">Create</button></div>
                    </form>
                </div>
            </div>
            @include('partials.api_access.copy_script')

        </div>
        <div class="tab-pane fade" id="backups" role="tabpanel" aria-labelledby="tab-backups" tabindex="0">
            <div class="row g-4">
                <div class="col-xl-8">
            {{-- Backups --}}
            <div class="card pf-card mb-4">
                <div class="card-header">
                    <span><i data-feather="database" class="me-1"></i> Backups</span>
                    <form method="POST" action="{{ route('platform.tenants.backups.store', $tenant) }}">@csrf<button class="btn btn-sm btn-pf">Back up now</button></form>
                </div>
                <div class="card-body">
                    <p class="small text-muted">Database and uploaded files. Daily at 02:00; the newest {{ config('platform.backups.keep') }} are kept.</p>
                    @forelse ($backups as $backup)
                        <div class="pf-list-item">
                            <div>
                                <p class="pf-list-title">{{ \Illuminate\Support\Carbon::createFromTimestamp($backup['created_at'])->format('j M Y, H:i') }}</p>
                                <p class="pf-list-meta">{{ number_format($backup['size'] / 1048576, 1) }} MB</p>
                            </div>
                            <span class="d-flex gap-2 align-items-center">
                                <a href="{{ route('platform.tenants.backups.download', [$tenant, $backup['name']]) }}" class="btn btn-sm btn-outline-secondary"><i data-feather="download"></i></a>
                                <details>
                                    <summary class="text-danger small" style="cursor:pointer">Restore</summary>
                                    <form method="POST" action="{{ route('platform.tenants.backups.restore', [$tenant, $backup['name']]) }}" class="mt-2">
                                        @csrf
                                        <input name="confirm_id" class="form-control form-control-sm mb-1" placeholder="Type {{ $tenant->id }}" required>
                                        <button class="btn btn-sm btn-danger">Replace current data</button>
                                    </form>
                                </details>
                            </span>
                        </div>
                    @empty
                        <div class="pf-empty"><i data-feather="database"></i><p class="mb-0">No backups yet.</p></div>
                    @endforelse
                </div>
            </div>

                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="support" role="tabpanel" aria-labelledby="tab-support" tabindex="0">
            <div class="row g-4">
                <div class="col-xl-8">
            {{-- Support --}}
            <div class="card pf-card mb-4">
                <div class="card-header"><span><i data-feather="lock" class="me-1"></i> Reset an admin password</span></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('platform.tenants.reset_password', $tenant) }}" data-confirm="Give this user a new password? Their current password and API tokens stop working.">
                        @csrf
                        <input name="email" type="email" class="form-control mb-2" placeholder="User email (empty: the site's first Super Admin)">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="send_email" value="1" id="send_email" checked>
                            <label class="form-check-label small" for="send_email">Email the new password to the user</label>
                        </div>
                        <button class="btn btn-outline-secondary"><i data-feather="refresh-cw"></i> Reset password</button>
                    </form>
                </div>
            </div>

                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="activity" role="tabpanel" aria-labelledby="tab-activity" tabindex="0">
            {{-- Activity --}}
            <div class="card pf-card mb-4">
                <div class="card-header"><span><i data-feather="activity" class="me-1"></i> Recent activity</span><span class="small text-muted fw-normal">Console, platform API and sign-up</span></div>
                <div class="table-responsive">
                    <table class="table pf-table">
                        <thead><tr><th>When</th><th>Action</th><th>By</th><th>Via</th></tr></thead>
                        <tbody>
                        @forelse ($activity as $log)
                            <tr>
                                <td class="text-nowrap">{{ $log->created_at?->format('j M Y H:i') }}</td>
                                <td>
                                    {{ \Illuminate\Support\Str::headline(str_replace('.', ' ', $log->action)) }}
                                    @if ($log->details)<div class="pf-site-id">{{ collect($log->details)->map(fn ($v, $k) => "$k: ".(is_scalar($v) ? $v : json_encode($v)))->implode(', ') }}</div>@endif
                                </td>
                                <td>{{ $log->actor }}</td>
                                <td><span class="pf-chip">{{ $log->via }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Nothing recorded yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tabs: open the one named in the address (#domains), else the last one used on this
        // site (so a saved form lands back on its tab), and remember the choice.
        (function () {
            var key = 'pf-tab-{{ $tenant->id }}';
            var show = function (id) {
                var button = document.getElementById('tab-' + id);
                if (button && window.bootstrap) { bootstrap.Tab.getOrCreateInstance(button).show(); }
            };
            document.addEventListener('DOMContentLoaded', function () {
                var hash = location.hash.replace('#', '');
                var saved = null;
                try { saved = sessionStorage.getItem(key); } catch (e) {}
                show(document.getElementById('tab-' + hash) ? hash : (saved || 'overview'));
                document.querySelectorAll('.pf-tabs [data-bs-toggle="tab"]').forEach(function (button) {
                    button.addEventListener('shown.bs.tab', function () {
                        var id = button.getAttribute('aria-controls');
                        try { sessionStorage.setItem(key, id); } catch (e) {}
                        history.replaceState(null, '', '#' + id);
                    });
                });
                document.querySelectorAll('[data-tab-link]').forEach(function (link) {
                    link.addEventListener('click', function (e) { e.preventDefault(); show(link.dataset.tabLink); window.scrollTo({ top: document.querySelector('.pf-tabs').offsetTop - 80, behavior: 'smooth' }); });
                });
            });
        })();
    </script>
@endsection
