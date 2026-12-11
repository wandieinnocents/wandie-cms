<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Platform') · Wandie CMS Platform</title>
    @include('partials.favicon')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/iconfont.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/wanran.css') }}?v={{ @filemtime(public_path('assets/backend_assets/css/wanran.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/backend_assets/css/responsive.css') }}?v={{ @filemtime(public_path('assets/backend_assets/css/responsive.css')) }}">
    <link rel="stylesheet" href="{{ asset('assets/platform/platform.css') }}?v={{ @filemtime(public_path('assets/platform/platform.css')) }}">
    @yield('extra_styles')
</head>
@php
    $platformUser = auth('platform')->user();
    $awaitingSignups = app(\App\Services\Platform\SignupService::class)->awaitingCount();
    $nav = [
        'Overview' => [
            ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'platform.dashboard', 'active' => ['admin']],
        ],
        // Groups keyed by a number have no heading.
        [
            ['label' => 'Site requests', 'icon' => 'user-check', 'route' => 'platform.signups.index', 'active' => ['admin/signups*'], 'badge' => $awaitingSignups],
            ['label' => 'Client sites', 'icon' => 'globe', 'route' => 'platform.tenants.index', 'active' => ['admin/tenants', 'admin/tenants/*'], 'except' => ['admin/tenants/create']],
            ['label' => 'New site', 'icon' => 'plus-circle', 'route' => 'platform.tenants.create', 'active' => ['admin/tenants/create']],
        ],
        [
            ['label' => 'Geography', 'icon' => 'map', 'route' => 'platform.geography.index', 'params' => ['districts'], 'active' => ['admin/geography*']],
        ],
    ];
    $isCurrent = fn (array $item) => request()->is(...$item['active']) && ! (isset($item['except']) && request()->is(...$item['except']));
@endphp
<body class="sidebar-dark">
<div class="main-wrapper">

    <nav class="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('platform.dashboard') }}" class="sidebar-brand">
                WANDIE<span> CMS</span> <small class="pf-brand-tag">Platform</small>
            </a>
            <div class="sidebar-toggler not-active">
                <span></span><span></span><span></span>
            </div>
        </div>
        <div class="sidebar-body">
            <ul class="nav">
                @foreach ($nav as $category => $items)
                    @if (is_string($category))<li class="nav-item nav-category">{{ $category }}</li>@endif
                    @foreach ($items as $item)
                        <li class="nav-item {{ $isCurrent($item) ? 'active' : '' }}">
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}" class="nav-link">
                                <i class="link-icon" data-feather="{{ $item['icon'] }}"></i>
                                <span class="link-title">{{ $item['label'] }}</span>
                                @if (! empty($item['badge']))
                                    <span class="nav-badge" title="{{ $item['badge'] }} waiting for approval">{{ $item['badge'] }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                @endforeach
                <li class="nav-item nav-category">Account</li>
                <li class="nav-item">
                    <a href="#" class="nav-link" data-platform-logout>
                        <i class="link-icon" data-feather="log-out"></i>
                        <span class="link-title">Log out</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="page-wrapper">
        <nav class="navbar">
            <a href="#" class="sidebar-toggler"><i data-feather="menu"></i></a>
            <div class="navbar-content">
                <div class="me-auto d-flex align-items-center">
                    <p class="navbar-title">@yield('title', 'Platform')<small>@yield('subtitle', 'Wandie CMS platform console')</small></p>
                </div>
                <ul class="navbar-nav">
                    @if ($awaitingSignups)
                        <li class="nav-item d-none d-md-flex">
                            <a class="nav-link" href="{{ route('platform.signups.index') }}" title="Site requests waiting for approval">
                                <span class="pf-pill warning">{{ $awaitingSignups }} to approve</span>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="pf-avatar">{{ strtoupper(mb_substr($platformUser?->name ?: $platformUser?->email ?: 'P', 0, 1)) }}</span>
                            <span class="d-none d-md-inline fw-semibold text-dark">{{ $platformUser?->name ?: 'Platform admin' }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="userDropdown">
                            <div class="px-3 py-3 border-bottom">
                                <p class="fw-bold mb-0">{{ $platformUser?->name ?: 'Platform admin' }}</p>
                                <p class="small text-muted mb-0">{{ $platformUser?->email }}</p>
                            </div>
                            <ul class="list-unstyled p-1 mb-0">
                                <li class="dropdown-item py-2">
                                    <a href="#" class="text-body ms-0" data-platform-logout>
                                        <i class="me-2 icon-md" data-feather="log-out"></i><span>Log out</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="page-content">
            @if (session('status'))
                <div class="alert alert-success pf-alert" role="status"><i data-feather="check-circle"></i><div>{{ session('status') }}</div></div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger pf-alert" role="alert">
                    <i data-feather="alert-triangle"></i>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="footer d-flex flex-column flex-md-row align-items-center justify-content-between px-4 py-3 border-top small">
            <p class="text-muted mb-1 mb-md-0">© {{ date('Y') }} Wandie CMS · Platform console</p>
            <p class="text-muted mb-0">Wandie Global Inc</p>
        </footer>
    </div>
</div>

<form method="POST" action="{{ route('platform.logout') }}" id="platform-logout-form" class="d-none">@csrf</form>

<script src="{{ asset('assets/backend_assets/js/core.js') }}"></script>
<script src="{{ asset('assets/backend_assets/js/apexcharts.min.js') }}"></script>
<script src="{{ asset('assets/backend_assets/js/feather.min.js') }}"></script>
<script src="{{ asset('assets/backend_assets/js/template.js') }}"></script>
<script>
    document.querySelectorAll('[data-platform-logout]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('platform-logout-form').submit();
        });
    });
    document.querySelectorAll('[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.getAttribute('data-confirm'))) e.preventDefault();
        });
    });
    if (typeof feather !== 'undefined') feather.replace();
</script>
@yield('extra_scripts')
</body>
</html>
