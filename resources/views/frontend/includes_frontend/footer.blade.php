{{-- Site footer. Its text comes from Website Configuration > Footer and Website Settings. --}}
@php
    $footer = app(\App\Services\Website\Site\FrontendContent::class)->footer();
    $footerCompany = company_profile()->company_name;
    $brand = app(\App\Services\Website\Site\FrontendContent::class)->branding(); // Website Settings: footer logo
    // Company name for the copyright line: "BUILD MAX CONTRACTORS (U) LTD" → "BuildMax Contractors (U) Ltd".
    $footerCompany = str_ireplace('Build Max', 'BuildMax', \Illuminate\Support\Str::title(mb_strtolower((string) $footerCompany)));    // Quick links, split evenly over two columns so the footer stays balanced.
    $content = app(\App\Services\Website\Site\FrontendContent::class);
    $quickLinks = array_values(array_filter([
        ['Home', route('home')],
        ['About Us', route('about')],
        ['Services', route('services')],
        ['Projects', route('projects')],
        $content->on('gallery') ? ['Gallery', route('gallery')] : null,
        $content->on('blogs') ? ['Blogs', route('blog')] : null,
        ['Shop', route('shop')],
        ['Deals', route('deals')],
        ['Request a Quote', route('quote')],
        ['Contact', route('contact')],
    ]));
    $quickLinkColumns = array_chunk($quickLinks, (int) ceil(count($quickLinks) / 2));
@endphp
<footer class="site-footer">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <a class="brand light" href="{{ route('home') }}" aria-label="{{ $brand['name'] }} home">
          @if ($brand['footer_logo'])<img class="brand-logo" src="{{ $brand['footer_logo'] }}" alt="{{ $brand['name'] }}">@else<span class="brand-name">{{ $brand['name'] }}</span>@endif</a>
        @if ($footer['about'])<p class="mt-3 mb-4">{{ $footer['about'] }}</p>@else<div class="mb-4"></div>@endif
        <div class="pay-chips">
          <span class="pay-chip"><span class="ic" data-i="cash"></span> Cash on Delivery</span>
          <span class="pay-chip"><span class="ic" data-i="bank"></span> Bank Transfer</span>
        </div>
        <div class="social-row mt-4" data-social></div>
      </div>
      @foreach ($quickLinkColumns as $column)
      <div class="col-6 col-lg-2">
        <h6>Quick Links</h6>
        <ul class="footer-links">
          @foreach ($column as [$label, $url])
          <li><a href="{{ $url }}">{{ $label }}</a></li>
          @endforeach
        </ul>
      </div>
      @endforeach
      <div class="col-lg-4">
        <h6>Get in Touch</h6>
        <ul class="list-unstyled footer-contact mb-0">
          <li><span class="ic" data-i="pin"></span><span data-cfg="address"></span></li>
          <li><span class="ic" data-i="phone"></span><span data-cfg="phone"></span></li>
          <li><span class="ic" data-i="mail"></span><span data-cfg="email"></span></li>
          <li><span class="ic" data-i="clock"></span><span data-cfg="hours"></span></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
      <span>&copy; <span data-year></span> {{ $footer['copyright'] ?: $footerCompany }}</span>
      @if ($footer['tagline'] || $footer['designer'])
      <span>{{ $footer['tagline'] }}@if ($footer['tagline'] && $footer['designer']) &middot; @endif{{ $footer['designer'] }}</span>
      @endif
    </div>
  </div>
</footer>
