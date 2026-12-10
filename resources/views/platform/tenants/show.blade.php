@extends('platform.layout')

@section('title', $tenant->name)

@section('content')
    @if ($credentials = session('credentials'))
        <div class="alert alert-warning">
            <strong>Tenant created.</strong> Save these admin credentials now; the password is not shown again.<br>
            Email: <code>{{ $credentials['email'] }}</code> · Password: <code>{{ $credentials['password'] }}</code>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 mb-0">{{ $tenant->name }}
            <span class="badge {{ $tenant->isActive() ? 'bg-success' : 'bg-secondary' }} align-middle">{{ ucfirst($tenant->status) }}</span>
        </h1>
        <div class="d-flex gap-2">
            @if ($tenant->isActive())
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

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Tenant id</dt><dd class="col-sm-9"><code>{{ $tenant->id }}</code></dd>
                <dt class="col-sm-3">Database</dt><dd class="col-sm-9"><code>{{ $tenant->database()->getName() }}</code>
                    @if ($isLegacy) <span class="badge bg-info text-dark">imported legacy DB</span> @endif</dd>
                <dt class="col-sm-3">Domains</dt>
                <dd class="col-sm-9">
                    @foreach ($tenant->domains as $d)
                        <div>@include('platform.tenants._domain', ['domain' => $d->domain])</div>
                    @endforeach
                </dd>
                <dt class="col-sm-3">Plan</dt><dd class="col-sm-9">{{ $tenant->plan ?: '—' }}</dd>
                <dt class="col-sm-3">Contact</dt><dd class="col-sm-9">{{ $tenant->contact_email ?: '—' }}</dd>
                <dt class="col-sm-3">Created</dt><dd class="col-sm-9">{{ $tenant->created_at }}</dd>
            </dl>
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
@endsection
