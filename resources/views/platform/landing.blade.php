<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wandie CMS · Websites and back office for every organisation</title>
    <meta name="description" content="Wandie CMS gives every organisation its own website, admin dashboard, online shop, inventory, projects and API, on its own domain, from one secure platform.">
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy: #0e2e50; --navy-deep: #061527; --teal: #00c194; --teal-dark: #00a376; --blue: #3b82c4;
            --ink: #0f1a28; --muted: #5b6f82; --line: #e3e9f0; --paper: #f6f9fc; --radius: 18px;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } *, *::before, *::after { animation: none !important; transition: none !important; } }
        body { margin: 0; font-family: "Manrope", "Segoe UI", sans-serif; color: var(--ink); background: #fff; line-height: 1.6; -webkit-font-smoothing: antialiased; }
        a { color: inherit; }
        .wrap { width: min(1180px, 100% - 2.5rem); margin-inline: auto; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; padding: .85rem 1.35rem; border-radius: 12px; font-weight: 800; font-size: .95rem; text-decoration: none; transition: transform .15s, box-shadow .15s, background .15s; border: 1px solid transparent; white-space: nowrap; }
        .btn svg { width: 18px; height: 18px; }
        .btn-primary { background: var(--teal); color: #fff; box-shadow: 0 12px 26px rgba(0, 193, 148, .32); }
        .btn-primary:hover { background: var(--teal-dark); transform: translateY(-1px); }
        .btn-ghost { color: #fff; border-color: rgba(255, 255, 255, .28); background: rgba(255, 255, 255, .06); }
        .btn-ghost:hover { background: rgba(255, 255, 255, .14); }
        .btn-dark { background: var(--navy); color: #fff; }
        .btn-dark:hover { background: var(--navy-deep); transform: translateY(-1px); }
        .btn-outline { border-color: var(--line); color: var(--ink); background: #fff; }
        .btn-outline:hover { border-color: var(--navy); }
        .eyebrow { display: inline-flex; align-items: center; gap: .5rem; font-size: .75rem; font-weight: 800; letter-spacing: .16em; text-transform: uppercase; color: var(--teal-dark); }
        .section { padding: clamp(4rem, 8vw, 6.5rem) 0; }
        .section-head { max-width: 640px; margin: 0 auto 3rem; text-align: center; }
        .section-head h2 { font-size: clamp(1.9rem, 3.4vw, 2.6rem); line-height: 1.12; letter-spacing: -.03em; margin: .6rem 0 .8rem; font-weight: 800; }
        .section-head p { color: var(--muted); font-size: 1.05rem; margin: 0; }

        /* Nav */
        .nav { position: absolute; inset: 0 0 auto; z-index: 10; padding: 1.2rem 0; }
        .nav .wrap { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .logo { display: inline-flex; align-items: center; gap: .65rem; color: #fff; text-decoration: none; font-weight: 800; font-size: 1.15rem; }
        .logo-mark { width: 38px; height: 38px; border-radius: 11px; display: grid; place-items: center; background: linear-gradient(135deg, var(--teal), var(--blue)); box-shadow: 0 8px 20px rgba(0, 193, 148, .3); }
        .logo-mark svg { width: 20px; height: 20px; }
        .nav-links { display: flex; align-items: center; gap: 1.8rem; }
        .nav-links a { color: #c9dbea; text-decoration: none; font-weight: 600; font-size: .92rem; }
        .nav-links a:hover { color: #fff; }
        .nav-actions { display: flex; gap: .6rem; align-items: center; }
        .nav-actions .signin { color: #fff; text-decoration: none; font-weight: 700; font-size: .92rem; padding: .6rem .9rem; }
        .nav-actions .btn { padding: .65rem 1.05rem; font-size: .88rem; }
        @media (max-width: 900px) { .nav-links { display: none; } }

        /* Hero */
        .hero { position: relative; overflow: hidden; color: #fff; padding: 9rem 0 0;
            background: radial-gradient(ellipse at 80% 0%, rgba(0, 193, 148, .3), transparent 45%), radial-gradient(ellipse at 0% 60%, rgba(59, 130, 196, .35), transparent 45%), linear-gradient(170deg, #061527 0%, #0e2e50 55%, #123c63 100%); }
        .hero::before { content: ""; position: absolute; inset: 0; pointer-events: none; mask-image: linear-gradient(to bottom, #000 40%, transparent 95%);
            background-image: linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px); background-size: 56px 56px; }
        .hero .wrap { position: relative; z-index: 1; }
        .hero-copy { text-align: center; max-width: 860px; margin: 0 auto; }
        .badge { display: inline-flex; align-items: center; gap: .55rem; padding: .4rem .9rem .4rem .45rem; border-radius: 999px; background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .14); font-size: .84rem; color: #d5e5f2; }
        .badge b { background: var(--teal); color: #fff; border-radius: 999px; padding: .1rem .55rem; font-size: .72rem; letter-spacing: .04em; }
        .hero h1 { font-size: clamp(2.5rem, 6vw, 4.4rem); line-height: 1.03; letter-spacing: -.045em; margin: 1.4rem 0 1.25rem; font-weight: 800; }
        .hero h1 .grad { background: linear-gradient(90deg, #4be3bd, #7cc4ff); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .hero .lead { font-size: clamp(1.05rem, 1.6vw, 1.22rem); color: #b9cfe2; max-width: 680px; margin: 0 auto 2.1rem; }
        .hero-ctas { display: flex; flex-wrap: wrap; gap: .8rem; justify-content: center; }
        .hero-ctas .btn { padding: 1rem 1.6rem; font-size: 1rem; }
        .trust { display: flex; flex-wrap: wrap; justify-content: center; gap: .6rem 1.6rem; margin-top: 1.8rem; font-size: .86rem; color: #9fbad1; }
        .trust span { display: inline-flex; align-items: center; gap: .4rem; }
        .trust svg { width: 16px; height: 16px; color: var(--teal); }

        /* Product mock */
        .mock-wrap { position: relative; margin: 4rem auto 0; max-width: 1060px; }
        .mock { background: #fff; color: var(--ink); border-radius: 18px 18px 0 0; box-shadow: 0 -10px 60px rgba(0, 0, 0, .35); overflow: hidden; border: 1px solid rgba(255, 255, 255, .2); border-bottom: 0; }
        .mock-bar { display: flex; align-items: center; gap: .45rem; padding: .7rem 1rem; background: #f1f4f8; border-bottom: 1px solid var(--line); }
        .mock-bar i { width: 11px; height: 11px; border-radius: 50%; background: #f87171; display: block; }
        .mock-bar i:nth-child(2) { background: #fbbf24; } .mock-bar i:nth-child(3) { background: #34d399; }
        .mock-url { margin-left: 1rem; flex: 1; max-width: 360px; background: #fff; border: 1px solid var(--line); border-radius: 8px; font-size: .75rem; color: var(--muted); padding: .25rem .7rem; }
        .mock-body { display: grid; grid-template-columns: 190px 1fr; min-height: 380px; }
        .mock-side { background: #0e2e50; padding: 1.1rem .9rem; display: flex; flex-direction: column; gap: .35rem; }
        .mock-side .brand { color: #fff; font-weight: 800; font-size: .85rem; margin-bottom: .9rem; }
        .mock-side span { display: block; height: 30px; border-radius: 8px; background: rgba(255, 255, 255, .06); }
        .mock-side span.on { background: rgba(0, 193, 148, .3); }
        .mock-main { padding: 1.3rem; background: #f6f8fb; }
        .mock-title { font-weight: 800; font-size: 1rem; margin-bottom: 1rem; }
        .mock-cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: .75rem; margin-bottom: .9rem; }
        .mock-card { border-radius: 12px; padding: .85rem; color: #fff; font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; }
        .mock-card strong { display: block; font-size: 1.45rem; letter-spacing: -.02em; text-transform: none; margin-top: .2rem; }
        .mock-card.c1 { background: linear-gradient(135deg, #0e2e50, #082039); } .mock-card.c2 { background: linear-gradient(135deg, #00c194, #00a376); }
        .mock-card.c3 { background: linear-gradient(135deg, #3b82c4, #1f5f99); } .mock-card.c4 { background: linear-gradient(135deg, #e8890c, #c26a00); }
        .mock-grid { display: grid; grid-template-columns: 1.7fr 1fr; gap: .75rem; }
        .mock-panel { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: .9rem; }
        .mock-panel h4 { margin: 0 0 .7rem; font-size: .8rem; }
        .bars { display: flex; align-items: flex-end; gap: 7px; height: 130px; }
        .bars span { flex: 1; border-radius: 5px 5px 0 0; background: linear-gradient(180deg, #3b82c4, #0e2e50); animation: grow 1.2s ease-out both; transform-origin: bottom; }
        .bars span:nth-child(even) { background: linear-gradient(180deg, #4be3bd, #00a376); }
        @keyframes grow { from { transform: scaleY(0); } to { transform: scaleY(1); } }
        .donut { width: 120px; height: 120px; margin: .3rem auto 0; border-radius: 50%; background: conic-gradient(#0e2e50 0 45%, #00c194 45% 75%, #3b82c4 75% 90%, #e8890c 90% 100%); display: grid; place-items: center; }
        .donut::after { content: "128"; width: 70px; height: 70px; border-radius: 50%; background: #fff; display: grid; place-items: center; font-weight: 800; font-size: 1rem; }
        .float { position: absolute; background: #fff; color: var(--ink); border-radius: 14px; padding: .8rem 1rem; box-shadow: 0 18px 40px rgba(6, 21, 39, .28); display: flex; gap: .7rem; align-items: center; font-size: .82rem; animation: bob 6s ease-in-out infinite; }
        .float b { display: block; font-size: .86rem; }
        .float small { color: var(--muted); }
        .float .ic { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; color: #fff; flex-shrink: 0; }
        .float .ic svg { width: 17px; height: 17px; }
        .float.f1 { left: -3%; top: 32%; } .float.f2 { right: -3%; top: 14%; animation-delay: -3s; } .float.f3 { right: 6%; bottom: 10%; animation-delay: -1.5s; }
        @keyframes bob { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-8px); } }
        @media (max-width: 900px) { .mock-body { grid-template-columns: 1fr; } .mock-side { display: none; } .mock-cards { grid-template-columns: repeat(2, 1fr); } .mock-grid { grid-template-columns: 1fr; } .float { display: none; } }

        /* Stats strip */
        .stats { background: #fff; border-bottom: 1px solid var(--line); }
        .stats .wrap { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; padding: 2.4rem 0; }
        .stat { text-align: center; }
        .stat strong { display: block; font-size: clamp(1.6rem, 3vw, 2.2rem); font-weight: 800; letter-spacing: -.03em; color: var(--navy); }
        .stat span { color: var(--muted); font-size: .9rem; }
        @media (max-width: 700px) { .stats .wrap { grid-template-columns: repeat(2, 1fr); } }

        /* Features */
        .features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        @media (max-width: 960px) { .features { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 620px) { .features { grid-template-columns: 1fr; } }
        .feature { border: 1px solid var(--line); border-radius: var(--radius); padding: 1.7rem; background: #fff; transition: transform .18s, box-shadow .18s, border-color .18s; }
        .feature:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(14, 46, 80, .09); border-color: #cfdbe7; }
        .feature .ic { width: 48px; height: 48px; border-radius: 14px; display: grid; place-items: center; margin-bottom: 1.1rem; color: #fff; }
        .feature .ic svg { width: 22px; height: 22px; }
        .feature h3 { margin: 0 0 .45rem; font-size: 1.12rem; letter-spacing: -.01em; }
        .feature p { margin: 0 0 .9rem; color: var(--muted); font-size: .94rem; }
        .feature ul { margin: 0; padding: 0; list-style: none; display: flex; flex-wrap: wrap; gap: .4rem; }
        .feature li { font-size: .74rem; font-weight: 700; color: #334155; background: #eef3f8; border-radius: 6px; padding: .2rem .55rem; }
        .g1 { background: linear-gradient(135deg, #0e2e50, #1a4f7a); } .g2 { background: linear-gradient(135deg, #00c194, #00a376); } .g3 { background: linear-gradient(135deg, #3b82c4, #1f5f99); }
        .g4 { background: linear-gradient(135deg, #e8890c, #c26a00); } .g5 { background: linear-gradient(135deg, #667eea, #764ba2); } .g6 { background: linear-gradient(135deg, #d9475b, #b02a3e); }

        /* Steps */
        .soft { background: var(--paper); }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; counter-reset: step; }
        @media (max-width: 860px) { .steps { grid-template-columns: 1fr; } }
        .step { position: relative; background: #fff; border-radius: var(--radius); padding: 1.8rem; border: 1px solid var(--line); }
        .step::before { counter-increment: step; content: "0" counter(step); font-size: .8rem; font-weight: 800; color: var(--teal-dark); letter-spacing: .1em; }
        .step h3 { margin: .5rem 0 .4rem; font-size: 1.12rem; }
        .step p { margin: 0; color: var(--muted); font-size: .94rem; }

        /* Full catalogue */
        .catalog { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        @media (max-width: 1000px) { .catalog { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .catalog { grid-template-columns: 1fr; } }
        .cat { background: #fff; border: 1px solid var(--line); border-radius: var(--radius); padding: 1.5rem; }
        .cat-head { display: flex; align-items: center; gap: .8rem; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid #eef2f6; }
        .cat-head .ic { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; color: #fff; flex-shrink: 0; }
        .cat-head .ic svg { width: 20px; height: 20px; }
        .cat-head h3 { margin: 0; font-size: 1.05rem; letter-spacing: -.01em; }
        .cat-head small { display: block; color: var(--muted); font-size: .8rem; font-weight: 600; }
        .cat ul { list-style: none; margin: 0; padding: 0; display: grid; gap: .5rem; }
        .cat li { display: flex; gap: .55rem; align-items: flex-start; font-size: .9rem; color: #243448; }
        .cat li svg { width: 16px; height: 16px; color: var(--teal); flex-shrink: 0; margin-top: 4px; }

        /* FAQ */
        .faq-wrap { display: grid; grid-template-columns: .8fr 1.2fr; gap: 3rem; align-items: start; }
        @media (max-width: 900px) { .faq-wrap { grid-template-columns: 1fr; gap: 2rem; } }
        .faq-intro h2 { font-size: clamp(1.9rem, 3.4vw, 2.5rem); line-height: 1.12; letter-spacing: -.03em; margin: .6rem 0 .8rem; }
        .faq-intro p { color: var(--muted); margin: 0 0 1.5rem; }
        .help-card { border-radius: var(--radius); padding: 1.4rem; background: linear-gradient(135deg, #0e2e50, #16466f); color: #fff; display: flex; gap: 1rem; align-items: center; }
        .help-card .ic { width: 46px; height: 46px; border-radius: 14px; display: grid; place-items: center; background: #25d366; flex-shrink: 0; }
        .help-card .ic svg { width: 24px; height: 24px; }
        .help-card b { display: block; }
        .help-card span { color: #b9cfe2; font-size: .88rem; }
        .help-card a { color: #4be3bd; font-weight: 800; text-decoration: none; }
        .faq { display: grid; gap: .8rem; }
        .faq details { border: 1px solid var(--line); border-radius: 16px; background: #fff; transition: border-color .2s, box-shadow .2s; overflow: hidden; }
        .faq details:hover { border-color: #cfdbe7; }
        .faq details[open] { border-color: rgba(0, 193, 148, .55); box-shadow: 0 16px 36px rgba(14, 46, 80, .08); }
        .faq summary { cursor: pointer; list-style: none; display: flex; align-items: center; gap: 1rem; padding: 1.15rem 1.3rem; font-weight: 700; font-size: 1rem; }
        .faq summary::-webkit-details-marker { display: none; }
        .faq summary:focus-visible { outline: 3px solid rgba(0, 193, 148, .45); outline-offset: -3px; border-radius: 16px; }
        .faq .num { width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center; background: #eef3f8; color: var(--navy); font-size: .8rem; font-weight: 800; flex-shrink: 0; transition: background .2s, color .2s; }
        .faq details[open] .num { background: var(--teal); color: #fff; }
        .faq .q { flex: 1; }
        .faq .chev { width: 32px; height: 32px; border-radius: 50%; display: grid; place-items: center; border: 1px solid var(--line); color: var(--muted); transition: transform .25s, background .2s, color .2s, border-color .2s; flex-shrink: 0; }
        .faq .chev svg { width: 16px; height: 16px; }
        .faq details[open] .chev { transform: rotate(180deg); background: var(--navy); border-color: var(--navy); color: #fff; }
        .faq .a { padding: 0 1.3rem 1.25rem 4.45rem; color: var(--muted); animation: reveal .25s ease-out; }
        .faq .a p { margin: 0; }
        @keyframes reveal { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: none; } }
        @media (max-width: 560px) { .faq .a { padding-left: 1.3rem; } }

        /* Call to action joined to the footer */
        .closing { position: relative; overflow: hidden; color: #fff;
            background: radial-gradient(ellipse at 85% 0%, rgba(0, 193, 148, .32), transparent 45%), radial-gradient(ellipse at 0% 40%, rgba(59, 130, 196, .3), transparent 45%), linear-gradient(175deg, #0e2e50 0%, #082039 55%, #050f1d 100%); }
        .closing::before { content: ""; position: absolute; inset: 0; pointer-events: none; mask-image: linear-gradient(to bottom, #000 10%, transparent 70%);
            background-image: linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px); background-size: 56px 56px; }
        .closing > .wrap { position: relative; z-index: 1; }
        .cta { text-align: center; padding: clamp(4.5rem, 9vw, 7rem) 0 clamp(3.5rem, 7vw, 5rem); max-width: 820px; margin: 0 auto; }
        .cta .eyebrow { color: #4be3bd; }
        .cta h2 { font-size: clamp(2.2rem, 5vw, 3.6rem); letter-spacing: -.04em; line-height: 1.05; margin: .8rem 0 1.1rem; font-weight: 800; }
        .cta h2 .grad { background: linear-gradient(90deg, #4be3bd, #7cc4ff); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .cta p { color: #b9cfe2; margin: 0 auto 2.2rem; max-width: 600px; font-size: 1.1rem; }
        .cta .hero-ctas .btn { padding: 1.05rem 1.7rem; font-size: 1rem; }
        .btn-whatsapp { background: #25d366; color: #fff; box-shadow: 0 12px 26px rgba(37, 211, 102, .3); }
        .btn-whatsapp:hover { background: #1ebe5b; transform: translateY(-1px); }
        .cta-points { display: flex; flex-wrap: wrap; justify-content: center; gap: .6rem 1.6rem; margin-top: 1.8rem; font-size: .88rem; color: #9fbad1; }
        .cta-points span { display: inline-flex; gap: .4rem; align-items: center; }
        .cta-points svg { width: 16px; height: 16px; color: var(--teal); }
        .footer { border-top: 1px solid rgba(255, 255, 255, .1); padding: 3.5rem 0 0; display: grid; grid-template-columns: 1.4fr 1fr 1fr 1.2fr; gap: 2.5rem; }
        @media (max-width: 900px) { .footer { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 560px) { .footer { grid-template-columns: 1fr; } }
        .footer p { color: #9fbad1; font-size: .92rem; margin: 1rem 0 0; max-width: 320px; }
        .footer h4 { margin: 0 0 1rem; font-size: .78rem; letter-spacing: .14em; text-transform: uppercase; color: #fff; }
        .footer ul { list-style: none; margin: 0; padding: 0; display: grid; gap: .65rem; }
        .footer ul a { color: #b9cfe2; text-decoration: none; font-size: .92rem; display: inline-flex; gap: .5rem; align-items: center; }
        .footer ul a:hover { color: #fff; }
        .footer ul svg { width: 16px; height: 16px; color: var(--teal); }
        .footer-bottom { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem; padding: 2rem 0 2.2rem; margin-top: 3rem; border-top: 1px solid rgba(255, 255, 255, .1); color: #7f9bb4; font-size: .85rem; }
        .footer-bottom a { color: #b9cfe2; text-decoration: none; }
    </style>
</head>
<body>
@php
    $check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
    $cross = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';
    $arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
    $baseDomain = config('tenancy.central_domains')[0] ?? 'wandiecms.com';
    $phone = '+256 790 022 849';
    $whatsapp = 'https://wa.me/256790022849?text='.rawurlencode('Hello Wandie CMS, I would like to know more about getting a website for my organisation.');
    $ctaUrl = $signupEnabled ? route('platform.signup') : $whatsapp;
    $ctaLabel = $signupEnabled ? 'Request your site' : 'Talk to us';
    $ctaAttrs = $signupEnabled ? '' : 'target="_blank" rel="noopener"';
    $waIcon = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8 8 0 0 1-2.4-1.5 9 9 0 0 1-1.6-2c-.2-.3 0-.5.1-.6l.4-.5.3-.5v-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6a1.1 1.1 0 0 0-.8.4 3.4 3.4 0 0 0-1 2.5 5.9 5.9 0 0 0 1.2 3.1 13.5 13.5 0 0 0 5.2 4.6c.7.3 1.3.5 1.7.6a4.2 4.2 0 0 0 1.9.1 3.1 3.1 0 0 0 2-1.4 2.5 2.5 0 0 0 .2-1.4c-.1-.1-.3-.2-.6-.3zM12 21.8a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 1 1 12 21.8zm8.4-18.2A11.8 11.8 0 0 0 1.8 17.8L.1 24l6.4-1.7A11.8 11.8 0 0 0 12 23.7 11.8 11.8 0 0 0 20.4 3.6z"/></svg>';
    $catalog = [
        ['g1', 'Website & pages', 'Your public site', '<path d="M3 4h18v16H3z"/><path d="M3 9h18M8 4v5"/>', ['Homepage hero sections and sliders', 'About us, mission, vision and core values', 'Goals, objectives and milestones', 'Services and programmes pages', 'Call-to-action and "how we work" blocks', 'Impact statistics and announcements']],
        ['g3', 'Content & stories', 'Keep visitors coming back', '<path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>', ['Blog with categories', 'Events and calendars', 'Projects showcase', 'Team members and departments', 'Testimonials and partners', 'FAQs and downloadable resources']],
        ['g5', 'Media', 'Show your work', '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>', ['Photo gallery with albums', 'Video library', 'Banners with page placements', 'Image sliders with placements', 'Background images per section', 'Media stored per organisation']],
        ['g2', 'Online shop & payments', 'Sell and get paid', '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>', ['Product catalogue and cart', 'Orders and order tracking', 'Quotations for customers', 'Discounts and discount categories', 'Pesapal and Flutterwave payments', 'Mobile money and card checkout']],
        ['g4', 'Inventory & stock', 'Know what you have', '<path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.3 7 12 12l8.7-5M12 22V12"/>', ['Products, variants and units', 'Purchases and suppliers', 'Stock reconciliation', 'Stock sheets and valuation', 'Running-low alerts', 'Stock movement reports']],
        ['g6', 'Projects & finance', 'Deliver client work', '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>', ['Client projects and tasks', 'Kanban task board', 'Project expenses and deposits', 'Staff payments', 'Projects analytics dashboard', 'Progress and on-time tracking']],
        ['g2', 'Engagement', 'Hear from your community', '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>', ['Contact form and inquiries', 'Volunteer applications', 'Areas of operation map', 'Contact details and social links', 'Email notifications to your team', 'Newsletter-ready contact lists']],
        ['g1', 'Settings, SEO & brand', 'Look the part', '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>', ['Website settings, logo and colours', 'SEO titles and descriptions per page', 'Footer and navigation content', 'Switch modules on or off', 'Your own domain with free SSL', 'Your organisation\'s own address']],
        ['g3', 'Team, security & data', 'Run it safely', '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>', ['Admin users with roles and permissions', 'Separate database for every organisation', 'Daily backups you can restore', 'REST API with scoped access tokens', 'Webhooks when content changes', 'Approval before every new site']],
    ];
    $features = [
        ['g1', 'Website & content', 'A complete public website your team edits without code: pages, heroes, blog, events, programmes, team, partners, FAQs and galleries.', ['Pages', 'Blog', 'Events', 'Gallery', 'SEO'], '<path d="M3 4h18v16H3z"/><path d="M3 9h18M8 4v5"/>'],
        ['g2', 'Online shop & payments', 'Sell online with a catalogue, cart, orders and quotations. Take payments with Pesapal and Flutterwave mobile money and cards.', ['Catalogue', 'Orders', 'Mobile money'], '<circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/>'],
        ['g3', 'Inventory & stock', 'Products, variants, discounts, purchases and stock reconciliation, with stock sheets, valuation and running-low reports.', ['Products', 'Stock reports', 'Suppliers'], '<path d="M21 16V8a2 2 0 0 0-1-1.7l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.7l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="M3.3 7 12 12l8.7-5M12 22V12"/>'],
        ['g4', 'Projects & finance', 'Run client projects end to end: tasks on a board, expenses, deposits, staff payments and an analytics dashboard.', ['Task board', 'Expenses', 'Analytics'], '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>'],
        ['g5', 'Media & engagement', 'Photo albums, videos, banners and sliders, plus contact inquiries and volunteer applications that land straight in your admin.', ['Gallery', 'Videos', 'Inquiries'], '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>'],
        ['g6', 'Your brand, your domain', 'Each organisation gets its own address straight away and can bring its own domain, with free SSL issued automatically.', ['Custom domains', 'Free SSL', 'Branding'], '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/>'],
    ];
@endphp

<header class="hero">
    <nav class="nav" aria-label="Main">
        <div class="wrap">
            <a href="{{ route('platform.home') }}" class="logo">
                <span class="logo-mark"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7l4.5 11L12 8l4.5 10L21 7"/></svg></span>
                Wandie CMS
            </a>
            <div class="nav-links">
                <a href="#features">Features</a>
                <a href="#everything">All features</a>
                <a href="#how">How it works</a>
                <a href="#faq">FAQ</a>
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener">Call us</a>
            </div>
            <div class="nav-actions">
                <a href="{{ route('platform.login') }}" class="signin">Sign in</a>
                <a href="{{ $ctaUrl }}" class="btn btn-primary" {!! $ctaAttrs !!}>{{ $ctaLabel }}</a>
            </div>
        </div>
    </nav>

    <div class="wrap">
        <div class="hero-copy">
            <span class="badge"><b>NEW</b> Approval-first sign-ups, analytics and a headless API</span>
            <h1>One platform for every organisation's <span class="grad">website and back office</span></h1>
            <p class="lead">Wandie CMS gives each organisation its own website, admin dashboard, online shop, inventory, projects and API, on its own domain, from one secure, multi-tenant platform.</p>
            <div class="hero-ctas">
                <a href="{{ $ctaUrl }}" class="btn btn-primary" {!! $ctaAttrs !!}>{{ $ctaLabel }} {!! $arrow !!}</a>
                <a href="#features" class="btn btn-ghost">See what's included</a>
            </div>
            <div class="trust">
                <span>{!! $check !!} Separate database per organisation</span>
                <span>{!! $check !!} Free SSL on your own domain</span>
                <span>{!! $check !!} Daily backups</span>
            </div>
        </div>

        <div class="mock-wrap" aria-hidden="true">
            <div class="mock">
                <div class="mock-bar"><i></i><i></i><i></i><span class="mock-url">https://www.yourorganisation.org/admin/dashboard</span></div>
                <div class="mock-body">
                    <div class="mock-side">
                        <div class="brand">WANDIE CMS</div>
                        <span class="on"></span><span></span><span></span><span></span><span></span><span></span><span></span>
                    </div>
                    <div class="mock-main">
                        <div class="mock-title">Good morning, Isabella</div>
                        <div class="mock-cards">
                            <div class="mock-card c1">Pages<strong>42</strong></div>
                            <div class="mock-card c2">Orders<strong>318</strong></div>
                            <div class="mock-card c3">Products<strong>1,204</strong></div>
                            <div class="mock-card c4">Enquiries<strong>27</strong></div>
                        </div>
                        <div class="mock-grid">
                            <div class="mock-panel">
                                <h4>Orders, last 12 months</h4>
                                <div class="bars">
                                    @foreach ([35, 48, 42, 60, 55, 72, 66, 80, 74, 88, 82, 96] as $i => $h)
                                        <span style="height: {{ $h }}%; animation-delay: {{ $i * 60 }}ms"></span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mock-panel">
                                <h4>Content by type</h4>
                                <div class="donut"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="float f1"><span class="ic g2">{!! $check !!}</span><div><b>Payment received</b><small>UGX 250,000 · Mobile money</small></div></div>
            <div class="float f2"><span class="ic g1"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/></svg></span><div><b>www.tubonge.com</b><small>Domain verified · SSL issued</small></div></div>
            <div class="float f3"><span class="ic g3"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg></span><div><b>Blog post published</b><small>Front-end refreshed by webhook</small></div></div>
        </div>
    </div>
</header>

<section class="stats" aria-label="Platform in numbers">
    <div class="wrap">
        <div class="stat"><strong>30+</strong><span>content and business modules</span></div>
        <div class="stat"><strong>1 site</strong><span>= its own database and files</span></div>
        <div class="stat"><strong>REST API</strong><span>for every module</span></div>
        <div class="stat"><strong>Daily</strong><span>backups, kept and restorable</span></div>
    </div>
</section>

<section class="section" id="features">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">Everything included</span>
            <h2>The website and the tools to run the organisation behind it</h2>
            <p>Switch on only the modules each organisation needs. Everything shares one admin, one login and one design.</p>
        </div>
        <div class="features">
            @foreach ($features as [$tone, $title, $text, $tags, $icon])
                <article class="feature">
                    <div class="ic {{ $tone }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg></div>
                    <h3>{{ $title }}</h3>
                    <p>{{ $text }}</p>
                    <ul>@foreach ($tags as $tag)<li>{{ $tag }}</li>@endforeach</ul>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section soft" id="how">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">How it works</span>
            <h2>From request to a live site in three steps</h2>
            <p>Every new organisation is reviewed before its site is created, which keeps the platform fast and safe for everyone on it.</p>
        </div>
        <div class="steps">
            <div class="step"><h3>Request your site</h3><p>Pick a name and an address like <strong>yourname.{{ $baseDomain }}</strong>. It takes under a minute.</p></div>
            <div class="step"><h3>We review and set it up</h3><p>Our team approves the request. Your site, its own database and your admin account are created automatically.</p></div>
            <div class="step"><h3>Sign in and go live</h3><p>Add your content, switch on the modules you need and point your own domain at it. SSL is issued for you.</p></div>
        </div>
    </div>
</section>

<section class="section soft" id="everything">
    <div class="wrap">
        <div class="section-head">
            <span class="eyebrow">All features</span>
            <h2>Everything your organisation gets, in one place</h2>
            <p>Over 30 modules across the website and the back office. Turn on what you need today and add more as you grow.</p>
        </div>
        <div class="catalog">
            @foreach ($catalog as [$tone, $title, $sub, $icon, $items])
                <article class="cat">
                    <div class="cat-head">
                        <span class="ic {{ $tone }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg></span>
                        <div><h3>{{ $title }}</h3><small>{{ $sub }}</small></div>
                    </div>
                    <ul>
                        @foreach ($items as $item)
                            <li>{!! $check !!} {{ $item }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" id="faq">
    <div class="wrap faq-wrap">
        <div class="faq-intro">
            <span class="eyebrow">Questions</span>
            <h2>Frequently asked questions</h2>
            <p>Everything you need to know before you request your site. Can't find an answer? Message us and we'll reply quickly.</p>
            <a class="help-card" href="{{ $whatsapp }}" target="_blank" rel="noopener" style="text-decoration:none">
                <span class="ic">{!! $waIcon !!}</span>
                <div><b>Chat with us on WhatsApp</b><span>{{ $phone }}</span></div>
            </a>
        </div>
        <div class="faq">
            @php
                $faqs = [
                    ['Can I use my own domain?', 'Yes. Every site starts on its own address (yourname.'.$baseDomain.'). Add a DNS record for your own domain, we verify it and issue the SSL certificate automatically.'],
                    ['Is my organisation\'s data kept separate?', 'Each site has its own database, its own uploaded files and its own users. No organisation can see another\'s data.'],
                    ['Why do new sites need approval?', 'We review every new site before it is created. This keeps spam and abuse off the platform and keeps it fast for everyone.'],
                    ['Can I choose which features I use?', 'Yes. Modules such as the shop, inventory or projects can be switched on or off, so your admin only shows what your organisation needs.'],
                    ['Can customers pay online?', 'Yes. The shop takes mobile money and card payments through Pesapal and Flutterwave, and each payment is verified before an order is marked paid.'],
                    ['What about backups?', 'Every site\'s database and files are backed up daily, and backups can be downloaded or restored by our team.'],
                ];
            @endphp
            @foreach ($faqs as $i => [$question, $answer])
                <details @if ($i === 0) open @endif>
                    <summary>
                        <span class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="q">{{ $question }}</span>
                        <span class="chev"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></span>
                    </summary>
                    <div class="a"><p>{{ $answer }}</p></div>
                </details>
            @endforeach
        </div>
    </div>
</section>

<section class="closing" aria-label="Get started">
    <div class="wrap">
        <div class="cta">
            <span class="eyebrow">Get started</span>
            <h2>Give your organisation <span class="grad">a home online</span></h2>
            <p>Request your site today. We'll review it and send you the sign-in details as soon as it's ready, or message us and we'll set it up with you.</p>
            <div class="hero-ctas" style="justify-content:center">
                <a href="{{ $ctaUrl }}" class="btn btn-primary" {!! $ctaAttrs !!}>{{ $ctaLabel }} {!! $arrow !!}</a>
                <a href="{{ $whatsapp }}" class="btn btn-whatsapp" target="_blank" rel="noopener">{!! $waIcon !!} Call us on WhatsApp</a>
            </div>
            <div class="cta-points">
                <span>{!! $check !!} Free SSL certificate</span>
                <span>{!! $check !!} Daily backups</span>
                <span>{!! $check !!} Your own domain</span>
            </div>
        </div>

        <footer class="footer">
            <div>
                <a href="{{ route('platform.home') }}" class="logo">
                    <span class="logo-mark"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7l4.5 11L12 8l4.5 10L21 7"/></svg></span>
                    Wandie CMS
                </a>
                <p>Websites and back-office tools for organisations, each on its own domain, from one secure platform.</p>
            </div>
            <div>
                <h4>Product</h4>
                <ul>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#everything">All features</a></li>
                    <li><a href="#how">How it works</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4>Account</h4>
                <ul>
                    <li><a href="{{ $ctaUrl }}" {!! $ctaAttrs !!}>{{ $ctaLabel }}</a></li>
                    <li><a href="{{ route('platform.login') }}">Platform sign in</a></li>
                </ul>
            </div>
            <div>
                <h4>Contact</h4>
                <ul>
                    <li><a href="{{ $whatsapp }}" target="_blank" rel="noopener">{!! $waIcon !!} WhatsApp {{ $phone }}</a></li>
                    <li><a href="{{ $whatsapp }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg> Call us</a></li>
                </ul>
            </div>
        </footer>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} Wandie Global Inc. All rights reserved.</span>
            <span>Made for organisations in Uganda and beyond</span>
        </div>
    </div>
</section>
</body>
</html>
