<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Platform') · Wandie CMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <style>
        body { background: #f4f6f9; }
        .brand { font-weight: 700; letter-spacing: .02em; }
        .table td, .table th { vertical-align: middle; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('platform.home') }}">Wandie CMS <span class="text-secondary fw-normal">Platform</span></a>
        @auth('platform')
            <div class="d-flex align-items-center gap-3">
                <a class="link-light text-decoration-none" href="{{ route('platform.tenants.index') }}">Tenants</a>
                <a class="link-light text-decoration-none" href="{{ route('platform.geography.index', 'districts') }}">Geography</a>
                <span class="text-secondary small">{{ auth('platform')->user()->email }}</span>
                <form method="POST" action="{{ route('platform.logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-light">Log out</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<main class="container pb-5">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
