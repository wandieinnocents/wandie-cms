@extends('platform.layout')

@section('title', 'Create your site')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <h1 class="h4 mb-1">Create your site</h1>
            <p class="text-muted">Your site and its admin are ready in a few minutes. We email you the sign-in details.</p>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('platform.signup.store') }}">
                        @csrf
                        {{-- People never see this field; automated sign-ups fill it in. --}}
                        <div style="position:absolute;left:-9999px" aria-hidden="true">
                            <input name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="name">Organisation or site name</label>
                            <input id="name" name="name" class="form-control" value="{{ old('name') }}" required maxlength="120">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="subdomain">Address</label>
                            <div class="input-group">
                                <input id="subdomain" name="subdomain" class="form-control" value="{{ old('subdomain') }}" required minlength="3" maxlength="50" pattern="[a-z0-9]+(-[a-z0-9]+)*">
                                <span class="input-group-text">.{{ $baseDomain }}</span>
                            </div>
                            <div class="form-text" id="subdomain-hint">Lowercase letters, numbers and dashes. You can add your own domain later.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="email">Your email</label>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required maxlength="190">
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="terms" value="1" id="terms" required @checked(old('terms'))>
                            <label class="form-check-label" for="terms">I accept the terms of service.</label>
                        </div>
                        <button class="btn btn-primary w-100">Create my site</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            var input = document.getElementById('subdomain'), hint = document.getElementById('subdomain-hint'), timer;
            input.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(function () {
                    if (input.value.length < 3) return;
                    fetch('{{ route('platform.signup.check') }}?subdomain=' + encodeURIComponent(input.value))
                        .then(function (r) { return r.json(); })
                        .then(function (d) {
                            hint.textContent = d.available ? 'Available.' : 'That address is taken or not allowed.';
                            hint.className = 'form-text ' + (d.available ? 'text-success' : 'text-danger');
                        });
                }, 350);
            });
        })();
    </script>
@endsection
