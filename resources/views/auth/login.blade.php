<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        // The organisation name from Website Settings only (not the .env app name).
        $siteName = trim((string) app(\App\Services\Website\Configuration\WebsiteSettingsService::class)->get('general', 'site_name', ''));
    @endphp
    <title>Sign in{{ $siteName !== '' ? ' — '.$siteName : '' }}</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,550;9..144,700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f1a28;
            --forest: #1a4f7a;
            --moss: #2d6fa0;
            --mist: #e8f1f8;
            --paper: #f3f7fb;
            --copper: #5ba3d9;
            --line: rgba(15, 26, 40, 0.14);
            --danger: #8f2d2d;
            --font-display: "Fraunces", Georgia, serif;
            --font-body: "Manrope", "Segoe UI", sans-serif;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: var(--font-body);
            color: var(--ink);
            background: var(--paper);
        }
        .login-shell {
            min-height: 100vh;
            display: grid;
        }
        @media (min-width: 900px) {
            .login-shell { grid-template-columns: 1.05fr 0.95fr; }
        }
        .login-brand {
            position: relative;
            overflow: hidden;
            color: #eef5fb;
            padding: 2.5rem clamp(1.4rem, 4vw, 3rem);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background:
                radial-gradient(ellipse at 80% 20%, rgba(74,147,196,0.3), transparent 45%),
                radial-gradient(ellipse at 10% 90%, rgba(26,79,122,0.35), transparent 50%),
                linear-gradient(155deg, #102033, #16324a 50%, #1a4f7a);
        }
        .login-brand::after {
            content: "";
            position: absolute;
            inset: -8%;
            background-image:
                linear-gradient(rgba(238,245,251,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(238,245,251,0.05) 1px, transparent 1px);
            background-size: 52px 52px;
            animation: drift 18s ease-in-out infinite;
            pointer-events: none;
        }
        @keyframes drift {
            0%, 100% { transform: translate3d(0,0,0); }
            50% { transform: translate3d(1.2%, -1%, 0); }
        }
        .brand-top, .brand-copy { position: relative; z-index: 1; }
        .brand-mark {
            font-family: var(--font-display);
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .brand-copy h1 {
            font-family: var(--font-display);
            font-size: clamp(2rem, 4vw, 2.8rem);
            letter-spacing: -0.035em;
            line-height: 1.1;
            margin: 0 0 0.85rem;
            max-width: 12ch;
        }
        .brand-copy p {
            margin: 0;
            color: #b7cfe0;
            max-width: 28rem;
            font-size: 1.02rem;
        }
        .brand-foot {
            position: relative;
            z-index: 1;
            font-size: 0.85rem;
            color: #8eb0c8;
            margin-top: 2rem;
        }
        .login-panel {
            display: grid;
            place-items: center;
            padding: 2.5rem 1.25rem;
        }
        .login-card {
            width: min(400px, 100%);
        }
        .login-title {
            font-family: var(--font-display);
            font-size: 1.55rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            margin: 0 0 0.35rem;
        }
        .login-card .lead {
            margin: 0 0 1.6rem;
            color: #5b6f82;
            font-size: 0.95rem;
        }
        .field { margin-bottom: 1rem; }
        .field label {
            display: block;
            margin-bottom: 0.35rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: #243448;
        }
        .field input {
            width: 100%;
            padding: 0.78rem 0.9rem;
            border: 1px solid var(--line);
            border-radius: 8px;
            font: inherit;
            background: #fff;
        }
        .field input:focus {
            outline: none;
            border-color: var(--moss);
            box-shadow: 0 0 0 3px rgba(45, 111, 160, 0.18);
        }
        .field-error { color: var(--danger); font-size: 0.82rem; margin-top: 0.3rem; }
        .field-password { position: relative; }
        .field-password input { padding-right: 2.6rem; }
        .password-toggle {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 2.6rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: 0;
            padding: 0;
            cursor: pointer;
            color: #5b6f82;
        }
        .password-toggle:hover { color: var(--ink); }
        .password-toggle .icon-eye-off { display: none; }
        .password-toggle[aria-pressed="true"] .icon-eye { display: none; }
        .password-toggle[aria-pressed="true"] .icon-eye-off { display: block; }
        .alert {
            padding: 0.8rem 0.95rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            background: #f3d6d6;
            color: var(--danger);
            font-size: 0.9rem;
        }
        .btn {
            width: 100%;
            margin-top: 0.5rem;
            border: 0;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            font-size: 0.98rem;
            padding: 0.85rem 1rem;
            border-radius: 8px;
            background: var(--forest);
            color: #f4f9fd;
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .btn:hover { background: var(--moss); transform: translateY(-1px); }
        .remember {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            margin: 0.85rem 0 0.25rem;
            font-size: 0.88rem;
            color: #5b6f82;
        }
        .remember input { accent-color: var(--forest); }
        .login-meta {
            margin-top: 1.75rem;
            text-align: center;
            font-size: 0.85rem;
            color: #5b6f82;
        }
        .login-meta a { color: var(--forest); }
        .alert-notice {
            margin: 0 0 1rem;
            padding: 0.8rem 0.95rem;
            border-radius: 8px;
            background: #eef8f4;
            border: 1px solid rgba(0, 163, 118, 0.28);
            color: #0f4c3a;
            font-size: 0.92rem;
            line-height: 1.45;
        }
        @media (max-width: 899px) {
            .login-brand { min-height: 200px; padding-bottom: 1.75rem; }
            .brand-copy h1 { max-width: none; font-size: 1.85rem; }
        }
    </style>
</head>
<body>
<div class="login-shell">
    <aside class="login-brand">
        <div class="brand-top"></div>
        <div class="brand-copy">
            @if ($siteName !== '')
                <h1>{{ $siteName }}</h1>
            @endif
            <p>Sign in to manage your website and its content in one place.</p>
        </div>
        <p class="brand-foot">Developer · Wandie Global Inc</p>
    </aside>

    <main class="login-panel">
        <div class="login-card">
            <h2 class="login-title">Sign in</h2>
            <p class="lead">Use your email and password.</p>

            @if (session('error'))
                <div class="alert">{{ session('error') }}</div>
            @endif

            @if (request()->filled('notice'))
                <div class="alert-notice" role="status">{{ request('notice') }}</div>
            @elseif (session('notice'))
                <div class="alert-notice" role="status">{{ session('notice') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="field-password">
                        <input id="password" type="password" name="password" required autocomplete="current-password">
                        <button type="button" class="password-toggle" data-toggle-password="password" aria-pressed="false" aria-label="Show password">
                            <svg class="icon-eye" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.5 18.5 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
                <label class="remember">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    Remember me on this device
                </label>
                <button class="btn" type="submit">Sign in</button>
            </form>

        </div>
    </main>
</div>
<script>
document.addEventListener('click', function (e) {
    var btn = e.target.closest('.password-toggle');
    if (!btn) return;
    var input = document.getElementById(btn.getAttribute('data-toggle-password'));
    if (!input) return;
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-pressed', show ? 'true' : 'false');
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
});
</script>
@include('partials.remove_service_worker')
</body>
</html>
