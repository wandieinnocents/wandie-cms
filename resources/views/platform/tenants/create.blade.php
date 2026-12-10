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
                        <div class="form-text">This person becomes the site's Super Admin, with a generated password. You see the password once after creating the site, and can email it to them.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="custom_domain">Custom domain <span class="text-muted">(optional)</span></label>
                        <input id="custom_domain" name="custom_domain" value="{{ old('custom_domain') }}" class="form-control" placeholder="admin.example.com">
                        <div class="form-text">Only for the CMS itself (admin and API) under the client's own name. Attached once its DNS record is verified. A client's separate front-end keeps its own domain: set it under Front-end on the site's page.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="plan">Plan</label>
                        <select id="plan" name="plan" class="form-select">
                            @foreach ($plans as $key => $plan)
                                <option value="{{ $key }}" @selected(old('plan', $defaultPlan) === $key)>{{ $plan['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="send_credentials" value="1" id="send_credentials" @checked(old('send_credentials', true))>
                            <label class="form-check-label" for="send_credentials">Email the sign-in details to the admin email</label>
                        </div>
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
