{{-- Placeholder for a client site: the real website is a separate front-end on the API. Replace freely. --}}
@php
    $initial = mb_strtoupper(mb_substr($siteName, 0, 1));
    $websiteHost = $websiteUrl ? parse_url($websiteUrl, PHP_URL_HOST) : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#061527">
    <title>{{ $siteName }}</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --navy: #0e2e50; --deep: #061527; --teal: #00c194; --mint: #6be3c6; --ink: #0f1a28; --muted: #52667a; --line: #dde6ee; --paper: #f5f8fb; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "Manrope", "Segoe UI", system-ui, sans-serif; line-height: 1.6; color: var(--ink); background: #fff; -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        a:focus-visible { outline: 3px solid var(--teal); outline-offset: 3px; }
        h1, h2, h3, p { margin: 0; }
        .wrap { width: min(1200px, 100% - 2.5rem); margin-inline: auto; }

        /* Opening */
        .top { position: relative; display: flex; flex-direction: column; min-height: 100vh; overflow: hidden; color: #fff; background: radial-gradient(60rem 38rem at 82% 30%, #15517e 0, transparent 65%), radial-gradient(40rem 26rem at 5% 105%, #06594f 0, transparent 65%), var(--deep); }
        .top::before { content: ""; position: absolute; inset: 0; background: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px) 0 0 / 100% 64px, linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px) 0 0 / 64px 100%; -webkit-mask: linear-gradient(to left, #000, transparent 70%); mask: linear-gradient(to left, #000, transparent 70%); }
        .top > * { position: relative; }
        .head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding-block: 1.6rem; }
        .brand { display: flex; align-items: center; gap: .75rem; min-width: 0; font-size: 1.12rem; font-weight: 800; overflow-wrap: anywhere; }
        .mark { flex: none; display: grid; place-items: center; width: 42px; height: 42px; border-radius: 12px; background: var(--teal); color: var(--deep); font-size: 1.25rem; font-weight: 800; }
        .btn { display: inline-flex; align-items: center; gap: .6rem; padding: .95rem 1.5rem; border: 1px solid transparent; border-radius: 12px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: background .15s, border-color .15s; }
        .btn-main { background: var(--teal); color: var(--deep); }
        .btn-main:hover { background: var(--mint); }
        .btn-line { border-color: rgba(255,255,255,.28); color: #fff; }
        .btn-line:hover { border-color: #fff; background: rgba(255,255,255,.07); }
        .btn-small { padding: .6rem 1.1rem; font-size: .92rem; }
        .hero { flex: 1; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.12fr); gap: clamp(2.5rem, 5vw, 4.5rem); align-items: center; padding-block: clamp(2.5rem, 6vw, 5rem) clamp(4rem, 8vw, 7rem); }
        h1 { font-size: clamp(2.6rem, 5.4vw, 4.5rem); font-weight: 800; line-height: 1.04; letter-spacing: -.035em; text-wrap: balance; overflow-wrap: anywhere; }
        .lead { margin: 1.5rem 0 2.25rem; max-width: 44ch; font-size: 1.12rem; color: #bccddd; }
        .notice { margin-bottom: 1.75rem; padding: .85rem 1.1rem; border-radius: 12px; font-weight: 600; background: #dcf5ee; color: #075e49; }
        .notice.error { background: #fde8e8; color: #8f1d1d; }

        /* Laptop-size and phone-size picture of the coming website */
        .devices { position: relative; padding: 0 0 2.5rem 2.5rem; }
        .browser { overflow: hidden; border-radius: 14px; background: #fff; box-shadow: 0 40px 80px rgba(1, 8, 18, .55); }
        .bar { display: flex; align-items: center; gap: .4rem; padding: .65rem .9rem; background: #e6edf4; }
        .bar i { width: 9px; height: 9px; border-radius: 50%; background: #b3c2d0; }
        .bar span { flex: 1; overflow: hidden; margin-left: .6rem; padding: .12rem .8rem; border-radius: 7px; background: #fff; font-size: .68rem; color: var(--muted); text-overflow: ellipsis; white-space: nowrap; }
        .shot { display: block; width: 100%; height: auto; }
        .phone { position: absolute; left: 0; bottom: 0; width: 25%; overflow: hidden; border: 5px solid #0b1f36; border-radius: 22px; background: #fff; box-shadow: 0 24px 50px rgba(1, 8, 18, .6); }

        @media (max-width: 900px) {
            .hero { grid-template-columns: minmax(0, 1fr); align-content: center; }
            .devices { padding-left: 1rem; }
        }
    </style>
</head>
<body>
    <main class="top">
        <header class="wrap head">
            <div class="brand"><span class="mark" aria-hidden="true">{{ $initial }}</span>{{ $siteName }}</div>
            <a class="btn btn-line btn-small" href="{{ url('/admin/dashboard') }}">Staff sign in</a>
        </header>

        <div class="wrap hero">
            <div>
                @foreach (['success', 'error'] as $type)
                    @if (session($type))
                        <p class="notice {{ $type }}" role="status">{{ session($type) }}</p>
                    @endif
                @endforeach

                <h1>Welcome to {{ $siteName }}</h1>
                <p class="lead">{{ $tagline ?: 'We are glad you are here. Get to know who we are, what we do and how we can work together.' }}</p>
                @if ($websiteUrl)
                    <a class="btn btn-main" href="{{ $websiteUrl }}">Visit our website</a>
                @endif
            </div>

            <div class="devices" aria-hidden="true">
                <div class="browser">
                    <div class="bar"><i></i><i></i><i></i><span>{{ $websiteHost ?? $siteName }}</span></div>
                    <svg class="shot" viewBox="0 0 640 430">
                        <defs>
                            <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1b6a92"/><stop offset="1" stop-color="#9fdccb"/></linearGradient>
                            <linearGradient id="shade"><stop offset="0" stop-color="#061527" stop-opacity=".8"/><stop offset="1" stop-color="#061527" stop-opacity="0"/></linearGradient>
                            <linearGradient id="glass" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2c7ba3"/><stop offset="1" stop-color="#0e2e50"/></linearGradient>
                            <symbol id="city" viewBox="0 0 640 250" preserveAspectRatio="xMidYMax slice">
                                <rect width="640" height="250" fill="url(#sky)"/>
                                <circle cx="470" cy="92" r="34" fill="#fff" opacity=".85"/>
                                <path d="M0 190 90 150l110 35 120-50 130 45 190-40v110H0z" fill="#4fa79f" opacity=".6"/>
                                <path d="M330 250V120l70-34v164z" fill="url(#glass)"/><path d="M400 250V86l46 30v134z" fill="#0a2542"/>
                                <path d="M452 250V150h74v100z" fill="#174d74"/><path d="M526 250V150l34 20v80z" fill="#0a2542"/>
                                <path d="M566 250v-62h74v62z" fill="#0e2e50"/>
                                <g stroke="#8fd9d0" stroke-width="2" opacity=".55"><path d="M338 134l54-25M338 154l54-22M338 174l54-18M338 194l54-14M338 214l54-9M338 234l54-4M462 166h54M462 182h54M462 198h54M462 214h54M462 230h54"/></g>
                                <path d="M0 250v-22q80-22 170-8t170 14 300-6v22z" fill="#00a37d"/>
                            </symbol>
                        </defs>
                        <rect width="640" height="430" fill="#fff"/>
                        <rect x="28" y="17" width="20" height="20" rx="6" fill="#00c194"/><rect x="56" y="22" width="72" height="10" rx="5" fill="#0e2e50"/>
                        <g fill="#c9d5e0"><rect x="352" y="24" width="38" height="7" rx="3.5"/><rect x="408" y="24" width="46" height="7" rx="3.5"/><rect x="472" y="24" width="34" height="7" rx="3.5"/></g>
                        <rect x="536" y="15" width="76" height="24" rx="8" fill="#0e2e50"/><rect x="553" y="24" width="42" height="6" rx="3" fill="#fff"/>
                        <use href="#city" x="0" y="54" width="640" height="220"/>
                        <rect y="54" width="460" height="220" fill="url(#shade)"/>
                        <g fill="#fff"><rect x="34" y="104" width="236" height="17" rx="5"/><rect x="34" y="130" width="176" height="17" rx="5"/><rect x="34" y="164" width="206" height="7" rx="3.5" opacity=".65"/><rect x="34" y="178" width="168" height="7" rx="3.5" opacity=".65"/></g>
                        <rect x="34" y="204" width="92" height="28" rx="8" fill="#00c194"/><rect x="54" y="215" width="52" height="6" rx="3" fill="#061527"/>
                        <g transform="translate(190 296)">
                            @foreach ([['#dff5ee', '#00a37d'], ['#e1ecf7', '#2c7ba3'], ['#fdf0dc', '#d98e1f']] as $i => [$bg, $fg])
                                <g transform="translate({{ $i * 144 }} 0)"><rect width="132" height="108" rx="10" fill="#fff" stroke="#dde6ee"/><rect x="14" y="14" width="28" height="28" rx="8" fill="{{ $bg }}"/><circle cx="28" cy="28" r="6" fill="{{ $fg }}"/><rect x="14" y="54" width="70" height="8" rx="4" fill="#0e2e50"/><rect x="14" y="72" width="102" height="6" rx="3" fill="#d3dde6"/><rect x="14" y="84" width="80" height="6" rx="3" fill="#d3dde6"/></g>
                            @endforeach
                        </g>
                    </svg>
                </div>
                <div class="phone">
                    <svg class="shot" viewBox="0 0 150 290">
                        <rect width="150" height="290" fill="#fff"/>
                        <rect x="12" y="14" width="13" height="13" rx="4" fill="#00c194"/><rect x="31" y="17" width="42" height="7" rx="3.5" fill="#0e2e50"/><path d="M126 17h12M126 21h12M126 25h12" stroke="#0e2e50" stroke-width="1.6"/>
                        <use href="#city" y="38" width="150" height="112"/>
                        <rect x="12" y="164" width="112" height="10" rx="4" fill="#0e2e50"/><rect x="12" y="180" width="78" height="10" rx="4" fill="#0e2e50"/>
                        <rect x="12" y="200" width="122" height="5" rx="2.5" fill="#d3dde6"/><rect x="12" y="210" width="98" height="5" rx="2.5" fill="#d3dde6"/>
                        <rect x="12" y="228" width="126" height="24" rx="7" fill="#00c194"/><rect x="52" y="237" width="46" height="6" rx="3" fill="#061527"/>
                        <rect x="12" y="264" width="126" height="40" rx="8" fill="#eaf1f6"/>
                    </svg>
                </div>
            </div>
        </div>
    </main>

    {{-- Browsers that visited the old website may still have its service worker. --}}
    @include('partials.remove_service_worker')
</body>
</html>
