{{--
    Public website layout (BuildMax template). Assets live in public/assets/frontend_assets.

    A page sets:
        @section('title', 'About Us | BuildMax Contractors')   browser title (a default is used when left out)
        @section('description', '...')                         meta description
        @section('page', 'about')                              <body data-page>, which app.js uses to start that page's scripts
        @section('content') ... @endsection                    everything inside <main>
        @push('scripts') ... @endpush                          extra scripts after app.js
--}}
@php
    // Inline @section values arrive already escaped; decode once so {{ }} below escapes exactly once.
    $pageTitle = html_entity_decode(trim($__env->yieldContent('title')), ENT_QUOTES) ?: 'BuildMax Contractors | Hardware, Building Materials & Construction';
    $pageDescription = html_entity_decode(trim($__env->yieldContent('description')), ENT_QUOTES) ?: 'Shop quality building materials and hire expert construction services from BuildMax Contractors.';
    $siteBrand = app(\App\Services\Website\Site\FrontendContent::class)->branding(); // Website Settings: logo, favicon
    $favicon = $siteBrand['favicon'];
    // Picture shown when a page is shared on WhatsApp, Facebook, X or LinkedIn: the page's own, else the logo.
    $ogImage = trim($__env->yieldContent('og_image')) ?: ($siteBrand['logo'] ?? null);
    $ogImage = $ogImage ? url($ogImage) : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $pageDescription }}">
  <link rel="canonical" href="{{ url()->current() }}">
  <meta property="og:site_name" content="{{ $siteBrand['name'] }}">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:title" content="{{ $pageTitle }}">
  <meta property="og:description" content="{{ $pageDescription }}">
  <meta property="og:url" content="{{ url()->current() }}">
  @if ($ogImage)
  <meta property="og:image" content="{{ $ogImage }}">
  @endif
  <meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
  <meta name="twitter:title" content="{{ $pageTitle }}">
  <meta name="twitter:description" content="{{ $pageDescription }}">
  <meta name="theme-color" content="#d7141a">
  @if ($favicon)
  <link rel="icon" href="{{ $favicon }}">
  <link rel="apple-touch-icon" href="{{ $favicon }}">
  @endif
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;500;600;700;800&family=Nunito:wght@700;800&display=swap" rel="stylesheet">
  <!-- Bootstrap 5.3.8 -->
  <link href="{{ frontend_asset('vendor/bs.css') }}" rel="stylesheet">
  <link href="{{ frontend_asset('css/style.css') }}" rel="stylesheet">
  @stack('head')
</head>
<body data-page="@yield('page', 'home')">

@include('frontend.includes_frontend.header')

<main id="main">
@yield('content')
</main>

@include('frontend.includes_frontend.footer')

<a href="#" class="wa-float" data-wa="Hello BuildMax, I have an inquiry." target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35zM12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88zm8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.16-3.48-8.41z"/></svg>
  <span class="wa-float-label">Chat with us</span>
</a>

<script>
    // Page links and asset paths for the template scripts (they used to be plain .html files).
    (function () {
        var pages = {
            'index': @json(route('home')),
            'about': @json(route('about')),
            'services': @json(route('services')),
            'shop': @json(route('shop')),
            'product': @json(route('product')),
            'deals': @json(route('deals')),
            'projects': @json(route('projects')),
            'gallery': @json(route('gallery')),
            'cart': @json(route('cart')),
            'checkout': @json(route('checkout')),
            'quote': @json(route('quote')),
            'thank-you': @json(route('thank-you'))
        };
        var assets = @json(rtrim(asset('assets/frontend_assets'), '/') . '/');
        window.bmUrl = function (page) { return pages[page] || pages.index; };
        window.bmAsset = function (path) { return assets + String(path).replace(/^\/+/, ''); };
    })();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ frontend_asset('js/icons.js') }}"></script>
<script src="{{ frontend_asset('js/data.js') }}"></script>
@php $shopCatalog = app(\App\Services\Website\Shop\ShopCatalog::class)->payload(); @endphp
<script>
    // Shop catalogue from Products in the admin. It replaces the template's demo products,
    // and the demo-only groupings (shop by trade / project, deal banners) are switched off.
    window.BM_CATEGORIES = @json($shopCatalog['categories']);
    window.BM_PRODUCTS = @json($shopCatalog['products']);
    window.BM_POPULAR = @json($shopCatalog['popular']);
    window.BM_TRADES = [];
    window.BM_PROJECTS = [];
    window.BM_DEALS = [];
    // Fees and addresses the checkout and quote form use come from the server.
    window.BM_CONFIG = window.BM_CONFIG || {};
    window.BM_CONFIG.currency = @json(config('shop.currency'));
    window.BM_CONFIG.deliveryFee = 0; // delivery is an option, not a charge
    window.BM_CONFIG.quoteValidityDays = @json((int) config('shop.quote_validity_days'));
    window.BM_ENDPOINTS = { order: @json(route('shop.orders.store')), quote: @json(route('shop.quotations.store')) };
@php
    $siteContent = app(\App\Services\Website\Site\FrontendContent::class);
    $siteGallery = $siteContent->gallery();
@endphp
    // Contact details and social links (Website Configuration), services (Services) and
    // photos (Photo Gallery) from the admin.
    Object.assign(window.BM_CONFIG, @json($siteContent->siteConfig()));
    window.BM_SERVICES = @json($siteContent->services());
    window.BM_GALLERY = @json($siteGallery['items']);
    window.BM_GALLERY_CATS = @json($siteGallery['categories']);
</script>
@stack('before_app')
<script src="{{ frontend_asset('js/app.js') }}"></script>
@stack('scripts')
@include('partials.remove_service_worker')
</body>
</html>
