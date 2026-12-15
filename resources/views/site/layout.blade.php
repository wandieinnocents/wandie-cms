{{-- Placeholder pages of a client site. The real website is a separate front-end on the API. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', $siteName)</title>
    @include('partials.favicon')
    <style>
        :root { --navy: #0e2e50; --navy-deep: #061527; --teal: #00c194; --ink: #0f1a28; --muted: #5b6f82; --line: #e3e9f0; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 1.5rem; font-family: "Segoe UI", system-ui, sans-serif; line-height: 1.6; color: var(--ink); background: linear-gradient(160deg, var(--navy), var(--navy-deep)); }
        main { width: min(560px, 100%); padding: clamp(1.75rem, 6vw, 3rem); border-radius: 16px; background: #fff; }
        h1 { margin: 0 0 .75rem; font-size: clamp(1.7rem, 6vw, 2.3rem); line-height: 1.2; color: var(--navy); overflow-wrap: anywhere; }
        p { margin: 0 0 1.5rem; color: var(--muted); }
        .actions { display: flex; flex-wrap: wrap; gap: .75rem; }
        .btn { padding: .75rem 1.25rem; border: 1px solid var(--line); border-radius: 10px; font-weight: 600; text-decoration: none; color: var(--navy); }
        .btn-primary { border-color: var(--navy); background: var(--navy); color: #fff; }
        .btn:focus-visible { outline: 3px solid var(--teal); outline-offset: 2px; }
    </style>
</head>
<body>
    <main>
        @yield('content')
    </main>
    {{-- Browsers that visited the old website may still have its service worker. --}}
    @include('partials.remove_service_worker')
</body>
</html>
