@extends('platform.layout')

@section('title', 'Tenants')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">Tenants</h1>
        <div class="d-flex gap-2">
            <form class="d-flex" method="GET">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search name or id">
            </form>
            <a href="{{ route('platform.tenants.create') }}" class="btn btn-sm btn-dark text-nowrap">New tenant</a>
        </div>
    </div>

    @if ($troubledSignups->isNotEmpty())
        <div class="alert alert-warning">
            <strong>Sign-ups that need attention</strong>
            <ul class="mb-0 mt-1 small">
                @foreach ($troubledSignups as $signup)
                    <li>
                        {{ $signup->created_at?->format('Y-m-d H:i') }} · {{ $signup->name }} ({{ $signup->email }}, {{ $signup->subdomain }}):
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
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Id</th>
                    <th>Domains</th>
                    <th>Plan</th>
                    <th class="text-end">Users</th>
                    <th class="text-end">Storage</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($tenants as $tenant)
                    <tr>
                        <td><a href="{{ route('platform.tenants.show', $tenant) }}">{{ $tenant->name }}</a></td>
                        <td><code>{{ $tenant->id }}</code></td>
                        <td>
                            @foreach ($tenant->domains as $d)
                                <div>@include('platform.tenants._domain', ['domain' => $d->domain])</div>
                            @endforeach
                        </td>
                        <td>{{ $tenant->planLabel() }}</td>
                        <td class="text-end">{{ $tenant->usage['users'] ?? '—' }}</td>
                        <td class="text-end text-nowrap">{{ isset($tenant->usage['storage_bytes']) ? number_format($tenant->usage['storage_bytes'] / 1048576, 1).' MB' : '—' }}</td>
                        <td>
                            <span class="badge {{ $tenant->isActive() ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($tenant->status) }}</span>
                        </td>
                        <td class="text-nowrap">{{ $tenant->created_at?->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No tenants yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $tenants->links() }}</div>
@endsection
