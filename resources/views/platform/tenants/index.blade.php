@extends('platform.layout')

@section('title', 'Client sites')
@section('subtitle', 'Every site on the platform')

@section('content')
    <div class="pf-page-head">
        <div>
            <h1>Client sites</h1>
            <p>Each site has its own database, users, files and domains.</p>
        </div>
        <a href="{{ route('platform.tenants.create') }}" class="btn btn-pf"><i data-feather="plus"></i> New site</a>
    </div>

    @if ($troubledSignups->isNotEmpty())
        <div class="alert alert-warning pf-alert">
            <i data-feather="alert-triangle"></i>
            <div>
                <strong>Sign-ups that need attention</strong>
                <ul class="mb-0 mt-1 small ps-3">
                    @foreach ($troubledSignups as $signup)
                        <li>
                            {{ $signup->created_at?->format('j M Y H:i') }} · {{ $signup->name }} ({{ $signup->email }}, {{ $signup->subdomain }}):
                            @if ($signup->status === 'email_failed')
                                site created but the sign-in email failed. Use <em>Reset password</em> on
                                <a href="{{ route('platform.tenants.show', $signup->tenant_id) }}">{{ $signup->tenant_id }}</a> to send new details.
                            @else
                                set-up failed: {{ \Illuminate\Support\Str::limit((string) $signup->error, 160) }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <nav class="pf-tabs" aria-label="Filter by status">
            @foreach (['' => ['All', $counts['all']], 'active' => ['Active', $counts['active']], 'suspended' => ['Suspended', $counts['suspended']]] as $key => [$label, $count])
                <a href="{{ route('platform.tenants.index', array_filter(['status' => $key, 'q' => request('q')])) }}" class="{{ (string) request('status') === $key ? 'active' : '' }}">
                    {{ $label }} <span class="count">{{ $count }}</span>
                </a>
            @endforeach
        </nav>
        <form method="GET" class="pf-search">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <i data-feather="search"></i>
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name or id">
        </form>
    </div>

    <div class="card pf-card">
        <div class="table-responsive">
            <table class="table pf-table">
                <thead>
                <tr>
                    <th>Site</th>
                    <th>Domains</th>
                    <th class="text-end">Users</th>
                    <th class="text-end">Storage</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($tenants as $tenant)
                    <tr>
                        <td>
                            <div class="pf-site">
                                <span class="pf-site-mark">{{ mb_substr($tenant->name, 0, 1) }}</span>
                                <div>
                                    <a class="pf-site-name" href="{{ route('platform.tenants.show', $tenant) }}">{{ $tenant->name }}</a>
                                    <span class="pf-site-id">{{ $tenant->id }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="small">
                            @foreach ($tenant->domains as $d)
                                <div>@include('platform.tenants._domain', ['domain' => $d->domain])</div>
                            @endforeach
                        </td>
                        <td class="text-end">{{ $tenant->usage['users'] ?? '—' }}</td>
                        <td class="text-end text-nowrap">{{ isset($tenant->usage['storage_bytes']) ? number_format($tenant->usage['storage_bytes'] / 1048576, 1).' MB' : '—' }}</td>
                        <td>@include('platform.partials.status_pill', ['status' => $tenant->status])</td>
                        <td class="text-nowrap">{{ $tenant->created_at?->format('j M Y') }}</td>
                        <td class="text-end"><a href="{{ route('platform.tenants.show', $tenant) }}" class="btn btn-sm btn-outline-secondary">Manage</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="pf-empty my-2"><i data-feather="globe"></i>
                                <p class="mb-2">{{ request('q') || request('status') ? 'No sites match.' : 'No client sites yet.' }}</p>
                                <a href="{{ route('platform.tenants.create') }}" class="btn btn-sm btn-pf">Create a site</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($tenants->hasPages())
        <div class="mt-3">{{ $tenants->links() }}</div>
    @endif
@endsection
