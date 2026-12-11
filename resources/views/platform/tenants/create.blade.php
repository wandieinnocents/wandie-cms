@extends('platform.layout')

@section('title', 'New site')
@section('subtitle', 'Request a client site (approved before it is created)')

@section('content')
    <div class="pf-page-head">
        <div>
            <h1>Request a client site</h1>
            <p>Every new site is approved before it is created, to keep spam off the platform. This request goes to <a href="{{ route('platform.signups.index') }}">Site requests</a>, and the site, its database and its Super Admin are created once it is approved.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('platform.tenants.store') }}">
        @csrf
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card pf-card mb-4">
                    <div class="card-header"><span><i data-feather="globe" class="me-1"></i> Site</span></div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">Site name</label>
                                <input id="name" name="name" value="{{ old('name') }}" class="form-control" required maxlength="120" placeholder="Tubonge">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="subdomain">Subdomain</label>
                                <div class="input-group">
                                    <input id="subdomain" name="subdomain" value="{{ old('subdomain') }}" class="form-control @error('subdomain') is-invalid @enderror" required maxlength="50" pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="tubonge">
                                    <span class="input-group-text">.{{ $baseDomain }}</span>
                                    @error('subdomain')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-text">Also the site id and database name. It cannot be changed later.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="custom_domain">Custom domain <span class="text-muted fw-normal">(optional)</span></label>
                                <input id="custom_domain" name="custom_domain" value="{{ old('custom_domain') }}" class="form-control @error('custom_domain') is-invalid @enderror" placeholder="www.client.com">
                                @error('custom_domain')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Goes live once its DNS record is verified (see the site's Domains).</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card pf-card">
                    <div class="card-header"><span><i data-feather="shield" class="me-1"></i> Site administrator</span><span class="pf-chip">Only Super Admin</span></div>
                    <div class="card-body">
                        <p class="small text-muted">This is the site's first and only Super Admin. Add the other users after you sign in to the client's dashboard.</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="admin_name">Name</label>
                                <input id="admin_name" name="admin_name" value="{{ old('admin_name', 'Site Administrator') }}" class="form-control @error('admin_name') is-invalid @enderror" required maxlength="120">
                                @error('admin_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="admin_email">Email</label>
                                <input id="admin_email" type="email" name="admin_email" value="{{ old('admin_email') }}" class="form-control @error('admin_email') is-invalid @enderror" required maxlength="190" autocomplete="off" placeholder="you@example.com">
                                @error('admin_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="admin_password">Password</label>
                                <div class="input-group">
                                    <input id="admin_password" type="password" name="admin_password" class="form-control @error('admin_password') is-invalid @enderror" required minlength="8" autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary" data-toggle-password="admin_password" aria-label="Show password"><i data-feather="eye"></i></button>
                                    @error('admin_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-text">At least 8 characters, with letters and numbers.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="admin_password_confirmation">Confirm password</label>
                                <input id="admin_password_confirmation" type="password" name="admin_password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
                            </div>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="send_credentials" value="1" id="send_credentials" @checked(old('send_credentials'))>
                            <label class="form-check-label" for="send_credentials">Email the sign-in details to this address</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card pf-card">
                    <div class="card-header"><span><i data-feather="info" class="me-1"></i> Before you create</span></div>
                    <div class="card-body small">
                        <div class="pf-list-item"><div><p class="pf-list-title">Unique addresses</p><p class="pf-list-meta">The subdomain and custom domain must not already belong to another site, a domain being verified or a sign-up waiting for approval.</p></div></div>
                        <div class="pf-list-item"><div><p class="pf-list-title">Custom domain</p><p class="pf-list-meta">Enter it without https://, e.g. www.client.com. It goes live after its DNS record is verified.</p></div></div>
                        <div class="pf-list-item"><div><p class="pf-list-title">Sign-in details</p><p class="pf-list-meta">You choose the Super Admin's email and password here. Other users are added later from the client's own dashboard.</p></div></div>
                    </div>
                </div>
                <div class="d-grid gap-2 mt-4">
                    <button class="btn btn-pf btn-lg"><i data-feather="send"></i> Send for approval</button>
                    <a href="{{ route('platform.tenants.index') }}" class="btn btn-link">Cancel</a>
                </div>
                <p class="text-muted small mt-2 mb-0">Nothing is created yet. After approval the site is set up in the background (about a minute).</p>
            </div>
        </div>
    </form>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                var input = document.getElementById(button.dataset.togglePassword);
                var confirm = document.getElementById(input.id + '_confirmation');
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                if (confirm) confirm.type = input.type;
                button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });
    </script>
@endsection
