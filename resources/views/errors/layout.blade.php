<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Something went wrong' }} — {{ config('app.name', 'WANDIE CMS') }}</title>
    @include('partials.favicon')
    @if (!empty($loginUrl))
        <meta http-equiv="refresh" content="30;url={{ $loginUrl }}">
    @endif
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
            --line: rgba(15, 26, 40, 0.12);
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
            display: grid;
            place-items: center;
            padding: 1.5rem;
        }
        .error-shell {
            width: min(520px, 100%);
            text-align: center;
            padding: 2.5rem 1.75rem 2rem;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 18px 40px rgba(15, 26, 40, 0.08);
            position: relative;
            overflow: hidden;
            animation: rise 0.55s ease both;
        }
        .error-shell::before {
            content: "";
            position: absolute;
            inset: 0 0 auto;
            height: 4px;
            background: linear-gradient(90deg, #00c194, #1a4f7a);
        }
        .error-shell::after {
            content: "";
            position: absolute;
            inset: -20% -10% auto;
            height: 55%;
            background:
                radial-gradient(ellipse at 30% 0%, rgba(0, 193, 148, 0.12), transparent 55%),
                radial-gradient(ellipse at 80% 20%, rgba(26, 79, 122, 0.1), transparent 50%);
            pointer-events: none;
            animation: drift 14s ease-in-out infinite;
        }
        @keyframes rise {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: none; }
        }
        @keyframes drift {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(1.5%, -2%, 0); }
        }
        .brand {
            position: relative;
            z-index: 1;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: -0.02em;
            color: var(--forest);
            margin: 0 0 1.5rem;
        }
        .code {
            position: relative;
            z-index: 1;
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #00a376;
            background: rgba(0, 193, 148, 0.12);
            border-radius: 999px;
            padding: 0.35rem 0.75rem;
            margin-bottom: 1rem;
        }
        h1 {
            position: relative;
            z-index: 1;
            font-family: var(--font-display);
            font-size: clamp(1.7rem, 4vw, 2.15rem);
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin: 0 0 0.75rem;
        }
        .message {
            position: relative;
            z-index: 1;
            margin: 0 auto 1.5rem;
            max-width: 34ch;
            color: #5b6f82;
            font-size: 1.02rem;
            line-height: 1.55;
        }
        .actions {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            justify-content: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0.65rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            font-family: inherit;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary {
            background: linear-gradient(135deg, #00c194, #00a376);
            color: #fff;
        }
        .btn-ghost {
            background: #fff;
            color: var(--forest);
            border-color: var(--line);
        }
        .hint {
            position: relative;
            z-index: 1;
            margin: 1.35rem 0 0;
            font-size: 0.82rem;
            color: #8a9aab;
        }
    </style>
</head>
<body>
    <div class="error-shell">
        <p class="brand">{{ config('app.name', 'WANDIE CMS') }}</p>
        <div class="code">{{ $code ?? 'Error' }}</div>
        <h1>{{ $heading ?? 'Something went wrong' }}</h1>
        <p class="message">{{ $message ?? 'Please try again in a moment.' }}</p>
        <div class="actions">
            @if (!empty($loginUrl))
                <a class="btn btn-primary" href="{{ $loginUrl }}">Go to login</a>
            @endif
            <button type="button" class="btn btn-ghost" onclick="history.length > 1 ? history.back() : (window.location.href='{{ url('/') }}')">
                Back
            </button>
            <a class="btn btn-ghost" href="{{ url('/') }}">Back to home</a>
        </div>
        @if (!empty($loginUrl))
            <p class="hint">You’ll be redirected to login in 30 seconds…</p>
        @endif
    </div>
</body>
</html>
