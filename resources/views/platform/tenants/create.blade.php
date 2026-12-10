@extends('platform.layout')

@section('title', 'New tenant')

@section('content')
    <h1 class="h4 mb-3">New tenant</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('platform.tenants.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="name">Site name</label>
                        <input id="name" name="name" value="{{ old('name') }}" class="form-control" required maxlength="120">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="subdomain">Subdomain</label>
                        <div class="input-group">
                            <input id="subdomain" name="subdomain" value="{{ old('subdomain') }}" class="form-control" required maxlength="50" pattern="[a-z0-9]+(-[a-z0-9]+)*">
                            <span class="input-group-text">.{{ $baseDomain }}</span>
                        </div>
                        <div class="form-text">Also used as the tenant id and database name. Cannot be changed later.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="admin_email">Admin email</label>
                        <input id="admin_email" type="email" name="admin_email" value="{{ old('admin_email') }}" class="form-control" required>
                        <div class="form-text">A Super Admin with a generated password is created in the new site.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="custom_domain">Custom domain <span class="text-muted">(optional)</span></label>
                        <input id="custom_domain" name="custom_domain" value="{{ old('custom_domain') }}" class="form-control" placeholder="www.example.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="plan">Plan <span class="text-muted">(optional)</span></label>
                        <input id="plan" name="plan" value="{{ old('plan') }}" class="form-control" maxlength="50">
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-dark">Create tenant</button>
                    <a href="{{ route('platform.tenants.index') }}" class="btn btn-link">Cancel</a>
                </div>
                <p class="text-muted small mt-3 mb-0">Creating a tenant creates and migrates its database. This can take a minute.</p>
            </form>
        </div>
    </div>
@endsection
