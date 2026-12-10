@extends('platform.layout')

@section('title', $tenant->name)

@section('content')
    @if ($credentials = session('credentials'))
        <div class="alert alert-warning">
            <strong>{{ ($credentials['reset'] ?? false) ? 'Password reset.' : 'Tenant created.' }}</strong>
            @if ($credentials['emailed'] ?? false)
                The sign-in details were also emailed to the admin.
            @endif
            Save these credentials now; the password is not shown again.<br>
            Email: <code>{{ $credentials['email'] }}</code> · Password: <code>{{ $credentials['password'] }}</code>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">{{ $tenant->name }}
            <span class="badge {{ $tenant->isActive() ? 'bg-success' : 'bg-secondary' }} align-middle">{{ ucfirst($tenant->status) }}</span>
            <span class="badge bg-light text-dark border align-middle">{{ $tenant->planLabel() }}</span>
        </h1>
        <div class="d-flex gap-2">
            @if ($tenant->url())
                <a class="btn btn-sm btn-outline-secondary" href="{{ $tenant->url('/admin') }}" target="_blank" rel="noopener">Open admin</a>
            @endif
            @if ($tenant->isActive())
                <form method="POST" action="{{ route('platform.tenants.impersonate', $tenant) }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-primary" title="Opens the site's admin signed in as its Super Admin">Sign in as admin</button>
                </form>
                <form method="POST" action="{{ route('platform.tenants.suspend', $tenant) }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-warning">Suspend</button>
                </form>
            @else
                <form method="POST" action="{{ route('platform.tenants.activate', $tenant) }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-success">Activate</button>
                </form>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            {{-- Details --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Site</div>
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
                                <label class="form-label" for="plan">Plan</label>
                                <select id="plan" name="plan" class="form-select">
                                    <option value="">Default ({{ $plans[config('plans.default')]['label'] ?? config('plans.default') }})</option>
                                    @foreach ($plans as $key => $plan)
                                        <option value="{{ $key }}" @selected(old('plan', $tenant->plan) === $key)>{{ $plan['label'] }}</option>
                                    @endforeach
                                </select>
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
                        <button class="btn btn-dark btn-sm mt-3">Save</button>
                    </form>

                    @if ($tenant->webhook_url)
                        <hr>
                        <div class="small">
                            <div class="mb-2">Webhook secret (check the <code>X-Wandie-Signature</code> header with it):
                                <code class="user-select-all">{{ $tenant->webhook_secret }}</code></div>
                            <div class="d-flex gap-2">
                                <form method="POST" action="{{ route('platform.tenants.webhook.test', $tenant) }}">@csrf<button class="btn btn-sm btn-outline-secondary">Send test webhook</button></form>
                                <form method="POST" action="{{ route('platform.tenants.webhook.rotate', $tenant) }}" onsubmit="return confirm('The front-end must be updated with the new secret. Continue?')">@csrf<button class="btn btn-sm btn-outline-secondary">New secret</button></form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Domains --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Domains</div>
                <div class="card-body">
                    <p class="small text-muted">The CMS (admin and API) answers on these addresses. A client's separate front-end does not need to be listed here.</p>
                    <ul class="list-group mb-3">
                        @foreach ($tenant->domains as $d)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>@include('platform.tenants._domain', ['domain' => $d->domain])
                                    @if ($loop->first) <span class="badge bg-light text-dark border">primary</span> @endif
                                    @unless (str_contains($d->domain, '.')) <span class="badge bg-light text-dark border">subdomain</span> @endunless
                                </span>
                                @if ($tenant->domains->count() > 1)
                                    <form method="POST" action="{{ route('platform.tenants.domains.destroy', [$tenant, $d->domain]) }}" onsubmit="return confirm('Remove {{ $d->domain }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-link text-danger p-0">Remove</button>
                                    </form>
                                @endif
                            </li>
                        @endforeach
                        @foreach ($pending as $domain => $record)
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>{{ $domain }} <span class="badge bg-warning text-dark">waiting for DNS</span></span>
                                    <span class="d-flex gap-2">
                                        <form method="POST" action="{{ route('platform.tenants.domains.verify', [$tenant, $domain]) }}">@csrf<button class="btn btn-sm btn-outline-success">Verify</button></form>
                                        <form method="POST" action="{{ route('platform.tenants.domains.destroy', [$tenant, $domain]) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-link text-danger p-0">Cancel</button></form>
                                    </span>
                                </div>
                                <div class="small mt-2">
                                    The client adds these DNS records at their domain registrar:
                                    <table class="table table-sm table-bordered mt-1 mb-0 small">
                                        <tr><th>Type</th><th>Name</th><th>Value</th></tr>
                                        <tr><td>TXT</td><td><code>{{ $record['name'] }}</code></td><td><code class="user-select-all">{{ $record['value'] }}</code></td></tr>
                                        <tr><td>{{ $record['target'] && filter_var($record['target'], FILTER_VALIDATE_IP) ? 'A' : 'CNAME' }}</td><td><code>{{ $domain }}</code></td>
                                            <td><code>{{ $record['target'] ?: 'your server (set PLATFORM_DNS_TARGET)' }}</code></td></tr>
                                    </table>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <form method="POST" action="{{ route('platform.tenants.domains.store', $tenant) }}" class="d-flex gap-2">
                        @csrf
                        <input name="domain" class="form-control form-control-sm" placeholder="cms.client.com" required>
                        <button class="btn btn-sm btn-dark text-nowrap">Add domain</button>
                    </form>
                    @php($maxDomains = $limits->limit('custom_domains', $tenant))
                    @if ($maxDomains !== null)
                        <div class="form-text">The {{ $tenant->planLabel() }} plan allows {{ $maxDomains }} custom domain(s).</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            {{-- Facts and usage --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Details</div>
                <div class="card-body">
                    @php($usage = $tenant->usage ?? [])
                    @php($plan = $limits->plan($tenant) ?? [])
                    <dl class="row mb-0 small">
                        <dt class="col-5">Tenant id</dt><dd class="col-7"><code>{{ $tenant->id }}</code></dd>
                        <dt class="col-5">Database</dt><dd class="col-7"><code>{{ $tenant->database()->getName() }}</code>
                            @if ($isLegacy) <span class="badge bg-info text-dark">imported</span> @endif</dd>
                        <dt class="col-5">Created</dt><dd class="col-7">{{ $tenant->created_at }}</dd>
                        <dt class="col-5">Users</dt><dd class="col-7">{{ $usage['users'] ?? '—' }} / {{ $plan['users'] ?? '∞' }}</dd>
                        <dt class="col-5">Storage</dt><dd class="col-7">{{ isset($usage['storage_bytes']) ? number_format($usage['storage_bytes'] / 1048576, 1).' MB' : '—' }} / {{ isset($plan['storage_mb']) ? number_format($plan['storage_mb']).' MB' : '∞' }}</dd>
                        <dt class="col-5">Content records</dt><dd class="col-7">{{ $usage['content_records'] ?? '—' }}</dd>
                        <dt class="col-5">Orders</dt><dd class="col-7">{{ $usage['orders'] ?? '—' }}</dd>
                        <dt class="col-5">API tokens</dt><dd class="col-7">{{ $usage['api_tokens'] ?? '—' }}</dd>
                        <dt class="col-5">Last content change</dt><dd class="col-7">{{ $usage['last_content_change_at'] ?? '—' }}</dd>
                    </dl>
                    <div class="form-text">Usage updated {{ isset($usage['collected_at']) ? \Illuminate\Support\Carbon::parse($usage['collected_at'])->diffForHumans() : 'never' }} (hourly, <code>tenants:usage</code>).</div>
                </div>
            </div>

            {{-- Support --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Reset admin password</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('platform.tenants.reset_password', $tenant) }}">
                        @csrf
                        <input name="email" type="email" class="form-control form-control-sm mb-2" placeholder="User email (empty: the site's first Super Admin)">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="send_email" value="1" id="send_email" checked>
                            <label class="form-check-label small" for="send_email">Email the new password to the user</label>
                        </div>
                        <button class="btn btn-sm btn-outline-dark" onclick="return confirm('Give this user a new password? Their current password and API tokens stop working.')">Reset password</button>
                    </form>
                </div>
            </div>

            {{-- Backups --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold d-flex justify-content-between align-items-center">
                    Backups
                    <form method="POST" action="{{ route('platform.tenants.backups.store', $tenant) }}">@csrf<button class="btn btn-sm btn-outline-dark">Back up now</button></form>
                </div>
                <div class="card-body">
                    <p class="small text-muted">Database and uploaded files. Daily at 02:00; the newest {{ config('platform.backups.keep') }} are kept.</p>
                    @forelse ($backups as $backup)
                        <div class="d-flex justify-content-between align-items-center border-top py-2 small">
                            <span>{{ \Illuminate\Support\Carbon::createFromTimestamp($backup['created_at'])->format('Y-m-d H:i') }} · {{ number_format($backup['size'] / 1048576, 1) }} MB</span>
                            <span class="d-flex gap-2 align-items-center">
                                <a href="{{ route('platform.tenants.backups.download', [$tenant, $backup['name']]) }}">Download</a>
                                <details>
                                    <summary class="text-danger" style="cursor:pointer">Restore</summary>
                                    <form method="POST" action="{{ route('platform.tenants.backups.restore', [$tenant, $backup['name']]) }}" class="mt-2">
                                        @csrf
                                        <input name="confirm_id" class="form-control form-control-sm mb-1" placeholder="Type {{ $tenant->id }}" required>
                                        <button class="btn btn-sm btn-danger">Replace current data</button>
                                    </form>
                                </details>
                            </span>
                        </div>
                    @empty
                        <p class="small mb-0">No backups yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="card border-danger">
        <div class="card-body">
            <h2 class="h6 text-danger">Delete tenant</h2>
            <p class="small text-muted mb-2">
                @if ($isLegacy)
                    Removes the tenant and its domains. The imported database <code>{{ $tenant->database()->getName() }}</code> is kept.
                @else
                    Permanently deletes the tenant <strong>and its database</strong>. This cannot be undone.
                @endif
            </p>
            <form method="POST" action="{{ route('platform.tenants.destroy', $tenant) }}" class="d-flex gap-2">
                @csrf
                @method('DELETE')
                <input name="confirm_id" class="form-control form-control-sm" style="max-width: 16rem" placeholder="Type {{ $tenant->id }} to confirm" required>
                <button class="btn btn-sm btn-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mt-3">
        <div class="card-header bg-white"><strong>Recent activity</strong> <span class="text-muted small">(console, platform API and sign-up)</span></div>
        <div class="table-responsive">
            <table class="table table-sm mb-0 small">
                <thead class="table-light"><tr><th>When</th><th>Action</th><th>By</th><th>Via</th><th>Details</th></tr></thead>
                <tbody>
                @forelse ($activity as $log)
                    <tr>
                        <td class="text-nowrap">{{ $log->created_at?->format('Y-m-d H:i') }}</td>
                        <td>{{ $log->action }}</td>
                        <td>{{ $log->actor }}</td>
                        <td>{{ $log->via }}</td>
                        <td>{{ $log->details ? collect($log->details)->map(fn ($v, $k) => "$k: $v")->implode(', ') : '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Nothing recorded yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
