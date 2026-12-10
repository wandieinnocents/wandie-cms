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

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Id</th>
                    <th>Domains</th>
                    <th>Plan</th>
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
                        <td>{{ $tenant->plan ?: '—' }}</td>
                        <td>
                            <span class="badge {{ $tenant->isActive() ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($tenant->status) }}</span>
                        </td>
                        <td class="text-nowrap">{{ $tenant->created_at?->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No tenants yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $tenants->links() }}</div>
@endsection
