{{-- Site header: top bar, main navigation, mini cart and the photo lightbox shared by every page.
     The current page's menu link is worked out from the route. --}}
@php
    $navActive = fn (string ...$routes) => request()->routeIs(...$routes) ? ' active' : '';
    $navCurrent = fn (string ...$routes) => request()->routeIs(...$routes) ? ' aria-current="page"' : '';
    $brand = app(\App\Services\Website\Site\FrontendContent::class)->branding(); // Website Settings: logo
    $blogOn = app(\App\Services\Website\Site\FrontendContent::class)->on('blogs');
    $galleryOn = app(\App\Services\Website\Site\FrontendContent::class)->on('gallery');
@endphp
<a class="visually-hidden-focusable position-absolute p-2 bg-white" href="#main">Skip to content</a>
<div class="topbar py-2 d-none d-md-block">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex gap-4">
      <span class="d-inline-flex align-items-center gap-2"><span class="ic" data-i="phone"></span><span data-cfg="phone"></span></span>
      <span class="d-inline-flex align-items-center gap-2"><span class="ic" data-i="mail"></span><span data-cfg="email"></span></span>
      <span class="d-none d-lg-inline-flex align-items-center gap-2"><span class="ic" data-i="clock"></span><span data-cfg="hours"></span></span>
    </div>
    <div class="d-flex align-items-center gap-3">
      <div class="social-row social-sm" data-social></div>
    </div>
  </div>
</div>
<nav class="navbar navbar-expand-lg bm-navbar sticky-top">
  <div class="container">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ $brand['name'] }} home">
      @if ($brand['logo'])<img class="brand-logo" src="{{ $brand['logo'] }}" alt="{{ $brand['name'] }}">@else<span class="brand-name">{{ $brand['name'] }}</span>@endif</a>
    <div class="d-flex align-items-center gap-2 order-lg-3">
      <a href="{{ route('quote') }}" class="btn btn-bm quote-btn d-none d-md-inline-flex"><span class="ic" data-i="file"></span> Request a Quote</a>
      <button class="cart-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#miniCart" aria-controls="miniCart" aria-label="Open cart">
        <span class="ic" data-i="cart"></span><span class="cart-badge is-empty" data-cart-count>0</span>
      </button>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><svg class="ic-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h10"/></svg></button>
    </div>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link{{ $navActive('home') }}" href="{{ route('home') }}"{!! $navCurrent('home') !!}>Home</a></li>
<li class="nav-item"><a class="nav-link{{ $navActive('about') }}" href="{{ route('about') }}"{!! $navCurrent('about') !!}>About Us</a></li>
<li class="nav-item"><a class="nav-link{{ $navActive('services') }}" href="{{ route('services') }}"{!! $navCurrent('services') !!}>Services</a></li>
<li class="nav-item"><a class="nav-link{{ $navActive('shop') }}" href="{{ route('shop') }}"{!! $navCurrent('shop') !!}>Shop</a></li>
        <li class="nav-item"><a class="nav-link{{ $navActive('projects', 'project.show') }}" href="{{ route('projects') }}"{!! $navCurrent('projects', 'project.show') !!}>Projects</a></li>
        @if ($galleryOn)
        <li class="nav-item"><a class="nav-link{{ $navActive('gallery') }}" href="{{ route('gallery') }}"{!! $navCurrent('gallery') !!}>Gallery</a></li>
        @endif
        @if ($blogOn)
        <li class="nav-item"><a class="nav-link{{ $navActive('blog*') }}" href="{{ route('blog') }}"{!! $navCurrent('blog*') !!}>Blogs</a></li>
        @endif
        <li class="nav-item"><a class="nav-link{{ $navActive('contact') }}" href="{{ route('contact') }}"{!! $navCurrent('contact') !!}>Contact</a></li>
        <li class="nav-item d-md-none"><a class="nav-link fw-bold text-red" href="{{ route('quote') }}">Request a Quote</a></li>
      </ul>
      {{-- Social links in the phone/tablet menu (the top bar with them is hidden on small screens). --}}
      <div class="nav-social d-lg-none"><small>Follow us</small><div class="social-row social-on-light" data-social></div></div>
    </div>
  </div>
</nav>

<div class="offcanvas offcanvas-end mini-cart" tabindex="-1" id="miniCart" aria-labelledby="miniCartLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="miniCartLabel"><span class="ic" data-i="cart"></span> Your Cart <span class="pill" data-cart-count>0</span></h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body px-4 py-0" id="miniCartBody"></div>
  <div class="mini-foot d-none" id="miniCartFoot">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <span class="fw-semibold">Subtotal</span><strong class="fs-4" style="font-family:var(--bm-font-head)" id="miniSubtotal">UGX 0</strong>
    </div>
    <div class="d-grid gap-2">
      <a href="{{ route('checkout') }}" class="btn btn-bm btn-lg">Checkout <span class="ic" data-i="arrowRight"></span></a>
      <a href="#" class="btn btn-whatsapp" data-wa-cart target="_blank" rel="noopener"><span class="ic" data-i="chat"></span> Send Cart on WhatsApp</a>
      <a href="{{ route('cart') }}" class="btn btn-bm-outline">View &amp; Edit Cart</a>
    </div>
  </div>
</div>
<div class="modal fade lightbox" id="lightbox" tabindex="-1" aria-label="Project photo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content bg-transparent border-0">
      <button type="button" class="btn-close btn-close-white lb-close" data-bs-dismiss="modal" aria-label="Close"></button>
      <img id="lbImg" src="" alt="">
      <div class="lb-bar"><button type="button" class="lb-nav" id="lbPrev" aria-label="Previous photo"><span class="ic" data-i="arrowLeft"></span></button>
        <div class="lb-cap"><span id="lbCap"></span><small id="lbCount"></small></div>
        <button type="button" class="lb-nav" id="lbNext" aria-label="Next photo"><span class="ic" data-i="arrowRight"></span></button></div>
    </div>
  </div>
</div>
