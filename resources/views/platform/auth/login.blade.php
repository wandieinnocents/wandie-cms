@extends('platform.auth.shell')

@section('title', 'Sign in to the platform')
@section('brand_tag', 'Platform console')

@section('brand')
    <h1>Run every client site from <span>one place</span>.</h1>
    <p class="lead">The platform console is where you create client sites, approve new sign-ups, manage domains and plans, and keep an eye on usage and backups.</p>
    <ul class="points">
        <li><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Approve sign-ups before any site is created</li>
        <li><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Analytics across every site: growth, usage, storage</li>
        <li><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Domains, SSL, backups and support in a few clicks</li>
    </ul>
@endsection

@section('content')
    <div class="card">
        <p class="eyebrow">Platform administrators</p>
        <h2 class="title">Welcome back</h2>
        <p class="sub">Sign in with your platform account. Client site admins sign in on their own site's address instead.</p>

        @if (session('status'))
            <div class="alert ok" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert error" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('platform.login.attempt') }}" novalidate>
            @csrf
            <div class="field">
                <label for="email">Email address</label>
                <div class="control">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@wandiecms.com">
                </div>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="control field-password">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                    <button type="button" class="toggle" data-toggle-password="password" aria-label="Show password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <div class="row-between">
                <label class="check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Keep me signed in</label>
            </div>
            <button type="submit" class="btn">
                Sign in
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
        </form>

        <p class="secure">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-4 1.5"/><path d="M4 5v7c0 6 8 10 8 10"/></svg>
            Every sign-in and change is recorded in the activity log.
        </p>
        @if (config('platform.signup.enabled'))
            <p class="foot">Want a site for your organisation? <a href="{{ route('platform.signup') }}">Request one</a></p>
        @endif
    </div>
@endsection
