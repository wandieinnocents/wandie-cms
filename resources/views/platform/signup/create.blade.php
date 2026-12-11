@extends('platform.auth.shell')

@section('title', 'Request your site')
@section('brand_tag', 'Get started')

@section('brand')
    <h1>Your website and back office, <span>ready to grow</span>.</h1>
    <p class="lead">Tell us about your organisation. We review every request, then set up your site with its own admin, content modules, shop and API.</p>
    <ul class="points">
        <li><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Your own address now, your own domain later</li>
        <li><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Pages, blog, events, gallery, shop and more</li>
        <li><span class="tick"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>We email your sign-in details once approved</li>
    </ul>
@endsection

@section('content')
    <div class="card wide">
        <p class="eyebrow">Request a site</p>
        <h2 class="title">Create your site</h2>
        <p class="sub">It takes a minute. We review every request to keep the platform safe and email you as soon as your site is approved.</p>

        @if ($errors->any())
            <div class="alert error" role="alert">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('platform.signup.store') }}">
            @csrf
            {{-- People never see this field; automated sign-ups fill it in. --}}
            <div style="position:absolute;left:-9999px" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>

            <div class="field">
                <label for="name">Organisation or site name</label>
                <div class="control">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/></svg>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="120" placeholder="Tubonge Foundation">
                </div>
            </div>
            <div class="field">
                <label for="subdomain">Site address</label>
                <div class="suffix">
                    <input id="subdomain" type="text" name="subdomain" value="{{ old('subdomain') }}" required minlength="3" maxlength="50" pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="tubonge" style="padding-left:.95rem">
                    <span>.{{ $baseDomain }}</span>
                </div>
                <div class="hint" id="subdomain-hint">Lowercase letters, numbers and dashes. You can add your own domain later.</div>
            </div>
            <div class="field">
                <label for="email">Your email</label>
                <div class="control">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="190" placeholder="you@organisation.org">
                </div>
            </div>
            <div class="row-between">
                <label class="check"><input type="checkbox" name="terms" value="1" required @checked(old('terms'))> I accept the terms of service.</label>
            </div>
            <button type="submit" class="btn teal">
                Send my request
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
        </form>
        <p class="foot">Already have a site? Sign in on your site's own address, e.g. <code>yoursite.{{ $baseDomain }}/login</code></p>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            var input = document.getElementById('subdomain'), hint = document.getElementById('subdomain-hint'), timer;
            input.addEventListener('input', function () {
                input.value = input.value.toLowerCase();
                clearTimeout(timer);
                timer = setTimeout(function () {
                    if (input.value.length < 3) return;
                    fetch('{{ route('platform.signup.check') }}?subdomain=' + encodeURIComponent(input.value))
                        .then(function (r) { return r.json(); })
                        .then(function (d) {
                            hint.textContent = d.available ? input.value + '.{{ $baseDomain }} is available.' : 'That address is taken or not allowed.';
                            hint.className = 'hint ' + (d.available ? 'ok' : 'bad');
                        });
                }, 350);
            });
        })();
    </script>
@endsection
