<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · Wandie CMS</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0e2e50; --navy-deep: #071a2e; --teal: #00c194; --teal-dark: #00a376;
            --ink: #0f1a28; --muted: #5b6f82; --line: rgba(15, 26, 40, .14); --paper: #f4f7fb; --danger: #b02a3e;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; font-family: "Manrope", "Segoe UI", sans-serif; color: var(--ink); background: var(--paper); }
        a { color: #1f5f99; }
        .shell { min-height: 100vh; display: grid; }
        @media (min-width: 960px) { .shell { grid-template-columns: 1.05fr .95fr; } }

        /* Brand panel */
        .brand { position: relative; overflow: hidden; color: #eaf3fb; padding: 2.25rem clamp(1.5rem, 4vw, 3.25rem); display: flex; flex-direction: column; justify-content: space-between; gap: 2.5rem;
            background: radial-gradient(ellipse at 85% 10%, rgba(0, 193, 148, .28), transparent 45%), radial-gradient(ellipse at 5% 95%, rgba(59, 130, 196, .35), transparent 50%), linear-gradient(155deg, #071a2e, #0e2e50 55%, #16466f); }
        .brand::after { content: ""; position: absolute; inset: -10%; pointer-events: none;
            background-image: linear-gradient(rgba(234, 243, 251, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(234, 243, 251, .05) 1px, transparent 1px);
            background-size: 52px 52px; animation: drift 20s ease-in-out infinite; }
        @keyframes drift { 0%, 100% { transform: translate3d(0, 0, 0); } 50% { transform: translate3d(1.5%, -1.2%, 0); } }
        @media (prefers-reduced-motion: reduce) { .brand::after { animation: none; } }
        .brand > * { position: relative; z-index: 1; }
        .logo { display: inline-flex; align-items: center; gap: .65rem; color: #fff; text-decoration: none; font-weight: 800; font-size: 1.15rem; letter-spacing: .01em; }
        .logo-mark { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; background: linear-gradient(135deg, var(--teal), #3b82c4); box-shadow: 0 8px 20px rgba(0, 193, 148, .3); }
        .logo-mark svg { width: 20px; height: 20px; }
        .logo small { display: block; font-size: .62rem; letter-spacing: .2em; text-transform: uppercase; color: var(--teal); font-weight: 700; }
        .brand h1 { font-size: clamp(2rem, 3.6vw, 2.9rem); line-height: 1.08; letter-spacing: -.035em; margin: 0 0 1rem; max-width: 15ch; font-weight: 800; }
        .brand h1 span { color: var(--teal); }
        .brand p.lead { margin: 0; color: #b4cde0; max-width: 30rem; font-size: 1.02rem; line-height: 1.6; }
        .points { list-style: none; padding: 0; margin: 1.75rem 0 0; display: grid; gap: .85rem; }
        .points li { display: flex; gap: .75rem; align-items: flex-start; color: #d5e5f2; font-size: .93rem; }
        .points .tick { width: 24px; height: 24px; flex-shrink: 0; border-radius: 7px; display: grid; place-items: center; background: rgba(0, 193, 148, .18); color: var(--teal); }
        .points .tick svg { width: 14px; height: 14px; }
        .brand-foot { font-size: .82rem; color: #8eb0c8; display: flex; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        .brand-foot a { color: #b4cde0; text-decoration: none; }
        @media (max-width: 959px) { .brand { padding-bottom: 2rem; } .points, .brand-foot { display: none; } .brand h1 { font-size: 1.7rem; } }

        /* Form panel */
        .panel { display: grid; place-items: center; padding: 2.5rem 1.25rem; }
        .card { width: min(420px, 100%); }
        .card.wide { width: min(480px, 100%); }
        .eyebrow { font-size: .72rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; color: var(--teal-dark); margin: 0 0 .5rem; }
        .title { font-size: 1.75rem; font-weight: 800; letter-spacing: -.03em; margin: 0 0 .4rem; }
        .sub { margin: 0 0 1.75rem; color: var(--muted); font-size: .95rem; line-height: 1.55; }
        .field { margin-bottom: 1.05rem; }
        .field label { display: block; margin-bottom: .4rem; font-size: .82rem; font-weight: 700; color: #243448; }
        .control { position: relative; }
        .control > svg { position: absolute; left: .9rem; top: 50%; transform: translateY(-50%); width: 17px; height: 17px; color: #8394a6; pointer-events: none; }
        .field input[type=email], .field input[type=password], .field input[type=text] { width: 100%; padding: .82rem .95rem .82rem 2.6rem; border: 1px solid var(--line); border-radius: 11px; font: inherit; background: #fff; transition: border-color .15s, box-shadow .15s; }
        .field input:focus { outline: none; border-color: #2d6fa0; box-shadow: 0 0 0 4px rgba(45, 111, 160, .14); }
        .field .suffix { display: flex; }
        .field .suffix input { border-radius: 11px 0 0 11px; }
        .field .suffix span { display: flex; align-items: center; padding: 0 .85rem; border: 1px solid var(--line); border-left: 0; border-radius: 0 11px 11px 0; background: #eef3f8; color: var(--muted); font-size: .88rem; white-space: nowrap; }
        .hint { font-size: .8rem; color: var(--muted); margin-top: .35rem; }
        .hint.ok { color: var(--teal-dark); } .hint.bad { color: var(--danger); }
        .toggle { position: absolute; top: 0; right: 0; bottom: 0; width: 2.8rem; display: grid; place-items: center; border: 0; background: transparent; color: #6b7c8e; cursor: pointer; }
        .toggle svg { width: 18px; height: 18px; }
        .field-password input { padding-right: 2.8rem !important; }
        .row-between { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin: .25rem 0 1.35rem; font-size: .86rem; }
        .check { display: inline-flex; align-items: center; gap: .5rem; color: #33475b; cursor: pointer; }
        .check input { width: 16px; height: 16px; accent-color: var(--navy); }
        .btn { width: 100%; padding: .9rem 1rem; border: 0; border-radius: 11px; font: inherit; font-weight: 800; font-size: .98rem; color: #fff; cursor: pointer; display: inline-flex; justify-content: center; align-items: center; gap: .5rem;
            background: linear-gradient(135deg, var(--navy), #1a4f7a); box-shadow: 0 10px 22px rgba(14, 46, 80, .22); transition: transform .12s, box-shadow .12s; text-decoration: none; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 14px 28px rgba(14, 46, 80, .28); }
        .btn.teal { background: linear-gradient(135deg, var(--teal), var(--teal-dark)); box-shadow: 0 10px 22px rgba(0, 193, 148, .25); }
        .btn svg { width: 18px; height: 18px; }
        .alert { border-radius: 11px; padding: .8rem .95rem; font-size: .88rem; margin-bottom: 1.25rem; display: flex; gap: .6rem; align-items: flex-start; }
        .alert svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 1px; }
        .alert.error { background: #fdecee; color: var(--danger); }
        .alert.ok { background: #e6f9f3; color: #006b52; }
        .error-text { color: var(--danger); font-size: .8rem; margin-top: .35rem; }
        .foot { margin-top: 1.6rem; text-align: center; font-size: .86rem; color: var(--muted); }
        .secure { margin-top: 1.4rem; display: flex; align-items: center; justify-content: center; gap: .45rem; font-size: .76rem; color: #8394a6; }
        .secure svg { width: 14px; height: 14px; }
    </style>
</head>
<body>
<div class="shell">
    <aside class="brand">
        <a href="{{ route('platform.home') }}" class="logo">
            <span class="logo-mark"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7l4.5 11L12 8l4.5 10L21 7"/></svg></span>
            <span>Wandie CMS<small>@yield('brand_tag', 'Platform')</small></span>
        </a>
        <div>
            @yield('brand')
        </div>
        <div class="brand-foot">
            <span>© {{ date('Y') }} Wandie Global Inc</span>
            <a href="{{ route('platform.home') }}">← Back to home</a>
        </div>
    </aside>
    <main class="panel">
        @yield('content')
    </main>
</div>
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-toggle-password'));
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    });
</script>
@yield('scripts')
</body>
</html>
