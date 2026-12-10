@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'BuildMax Contractors | Hardware, Building Materials & Construction')
@section('description', 'Shop quality building materials and hire expert construction services from BuildMax Contractors.')
@section('page', 'home')

@section('content')
@php
    // Homepage Hero Section from the admin (Homepage > Hero Section).
    $heroModuleOn = app(\App\Services\Modules\WebsiteModules::class)->isActive((int) config('website_modules.modules.page_heroes.id'));
    $homeHero = $heroModuleOn ? \App\Models\PageHero::forPage('home') : null;
    $heroEyebrow = $homeHero->subtitle ?? null;
    $heroTitle = $homeHero->title ?? '';
    $heroWords = array_values(array_filter(array_map('trim', explode(',', (string) ($homeHero->highlight_words ?? '')))));
    $heroLead = $homeHero->description ?? null;
    $heroImage = ($homeHero->image ?? null) ?: frontend_asset('img/about-home.jpg');
    $heroHref = fn ($url) => \App\Models\CallToAction::href($url);
    $heroButtons = [
        1 => ['text' => $homeHero->button1_text ?? null, 'url' => $homeHero ? $heroHref($homeHero->button1_url) : null],
        2 => ['text' => $homeHero->button2_text ?? null, 'url' => $homeHero ? $heroHref($homeHero->button2_url) : null],
    ];
    $homeContent = app(\App\Services\Website\Site\FrontendContent::class);
    $heroSlides = $homeContent->slides('home-hero');
    $homeGoals = $homeContent->goals();
    $heroSentence = $heroWords ? $heroTitle.' '.implode(', ', array_map('strtolower', $heroWords)).'.' : $heroTitle;
@endphp
<section class="hero hero-v2 hero-photo" style="--hero-photo:url('{{ $heroImage }}');{{ $homeHero?->imageStyle() }}">
  <div class="hero-bg" aria-hidden="true"><div class="hb-grid"></div><div class="hb-orb o1"></div><div class="hb-orb o2"></div><div class="hb-orb o3"></div><div class="hb-sweep"></div><div class="hb-parts"><span class="pt" style="left:81%;bottom:11%;--d:22.9s;--dl:-20.7s;--s:4px"></span><span class="pt" style="left:5%;bottom:24%;--d:23.3s;--dl:-6.5s;--s:2px"></span><span class="pt" style="left:22%;bottom:2%;--d:18.5s;--dl:-22.6s;--s:3px"></span><span class="pt" style="left:71%;bottom:1%;--d:20.9s;--dl:-0.3s;--s:2px"></span><span class="pt" style="left:54%;bottom:12%;--d:16.2s;--dl:-22.6s;--s:3px"></span><span class="pt" style="left:22%;bottom:-1%;--d:15.7s;--dl:-16.1s;--s:2px"></span><span class="pt" style="left:18%;bottom:-5%;--d:25.7s;--dl:-0.1s;--s:2px"></span><span class="pt" style="left:23%;bottom:5%;--d:17.5s;--dl:-25.0s;--s:4px"></span><span class="pt" style="left:88%;bottom:35%;--d:16.5s;--dl:-24.5s;--s:2px"></span><span class="pt" style="left:51%;bottom:14%;--d:14.3s;--dl:-10.8s;--s:2px"></span><span class="pt" style="left:35%;bottom:-1%;--d:18.0s;--dl:-21.3s;--s:4px"></span><span class="pt" style="left:2%;bottom:33%;--d:22.1s;--dl:-8.8s;--s:3px"></span><span class="pt" style="left:47%;bottom:14%;--d:19.8s;--dl:-8.2s;--s:3px"></span><span class="pt" style="left:62%;bottom:40%;--d:16.1s;--dl:-6.7s;--s:2px"></span><span class="pt" style="left:97%;bottom:17%;--d:24.1s;--dl:-0.5s;--s:3px"></span><span class="pt" style="left:48%;bottom:19%;--d:20.9s;--dl:-0.2s;--s:2px"></span></div></div>
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 hero-copy">
        @if ($heroEyebrow)
        <span class="hero-eyebrow h-in" style="--i:0"><span class="dot"></span> {{ $heroEyebrow }}</span>
        @endif
        <h1 class="h-in" style="--i:1"><span class="visually-hidden">{{ $heroSentence }}</span><span aria-hidden="true" class="hero-h1-wrap"><span class="hero-line1">{{ $heroTitle }}</span>@if ($heroWords)<span class="hero-rotator">@foreach ($heroWords as $word)<span class="rw{{ $loop->first ? ' is-on' : '' }}">{{ $word }}.</span>@endforeach</span>@endif</span></h1>
        @if ($heroLead)
        <p class="lead h-in" style="--i:2">{{ $heroLead }}</p>
        @endif
        <div class="d-flex flex-wrap gap-3 mt-4 h-in" style="--i:3">
          @if ($heroButtons[1]['text'] && $heroButtons[1]['url'])
          <a href="{{ $heroButtons[1]['url'] }}" class="btn btn-bm btn-lg btn-shine"><span class="ic" data-i="hardhat"></span> {{ $heroButtons[1]['text'] }}</a>
          @endif
          @if ($heroButtons[2]['text'] && $heroButtons[2]['url'])
          <a href="{{ $heroButtons[2]['url'] }}" class="btn btn-bm-ghost-light btn-lg"><span class="ic" data-i="bag"></span> {{ $heroButtons[2]['text'] }} <span class="ic" data-i="arrowRight"></span></a>
          @endif
        </div>
        <ul class="hero-checks h-in" style="--i:4">
          <li><span class="ic" data-i="checkCircle"></span> Genuine materials</li>
          <li><span class="ic" data-i="checkCircle"></span> Cash or bank transfer</li>
          <li><span class="ic" data-i="checkCircle"></span> Delivery to site</li>
        </ul>
      </div>
      @if ($heroSlides->isNotEmpty())
      <div class="col-lg-6">
        <div class="hero-show h-in" style="--i:2" id="heroShow">
          <div class="hs-accent" aria-hidden="true"></div>
          <div class="hs-dots" aria-hidden="true"></div>
          <div class="hs-frame">
            @foreach ($heroSlides as $slide)<figure class="hs-slide{{ $loop->first ? ' is-on' : '' }}"><img src="{{ $slide->image }}" alt="{{ $slide->title }}"@unless ($loop->first) loading="lazy"@endunless></figure>@endforeach
            <div class="hs-shade" aria-hidden="true"></div>
            <div class="hs-caption" aria-live="polite"><span class="hs-live"><span class="dot"></span> Our work</span><strong id="hsCap">{{ $heroSlides->first()->title }}</strong><small id="hsSub">{{ $heroSlides->first()->subtitle }}</small></div>
          </div>
          <div class="hs-steps" role="tablist" aria-label="Our work">@foreach ($heroSlides as $slide)<button type="button" class="hs-step{{ $loop->first ? ' is-on' : '' }}" data-idx="{{ $loop->index }}" data-cap="{{ $slide->title }}" data-sub="{{ $slide->subtitle }}" aria-label="Slide {{ $loop->iteration }}: {{ $slide->title }}"><span class="hs-bar"><i></i></span></button>@endforeach</div>
          <div class="hs-badge" aria-hidden="true">
            <svg viewBox="0 0 120 120"><defs><path id="hsCircle" d="M60,60 m-46,0 a46,46 0 1,1 92,0 a46,46 0 1,1 -92,0"/></defs><text><textPath href="#hsCircle" textLength="286" lengthAdjust="spacing">BUILDMAX CONTRACTORS â€¢ SINCE 2021 â€¢</textPath></text></svg>
            <img src="{{ frontend_asset('img/brand/logo-mark.png') }}" alt="">
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</section>

<section class="feature-strip">
  <div class="container">
    <div class="inner">
      <div class="row g-3">
        <div class="col-sm-6 col-lg-3"><div class="feature-item"><div class="fi"><span class="ic" data-i="truck"></span></div><div><h6>Fast Delivery</h6><p>Straight to your site</p></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="feature-item"><div class="fi"><span class="ic" data-i="award"></span></div><div><h6>Top Quality</h6><p>Certified materials</p></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="feature-item"><div class="fi"><span class="ic" data-i="cash"></span></div><div><h6>Easy Payment</h6><p>Cash or bank transfer</p></div></div></div>
        <div class="col-sm-6 col-lg-3"><div class="feature-item"><div class="fi"><span class="ic" data-i="headset"></span></div><div><h6>Expert Advice</h6><p>Talk to our engineers</p></div></div></div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row align-items-end mb-5 section-head reveal">
      <div class="col-lg-7"><span class="eyebrow">Shop by Category</span><h2 class="section-title">Everything You Need <span>To Build</span></h2></div>
      <div class="col-lg-5"><p class="mb-0">From foundation to finishing, browse our full range of hardware and building materials, all in one place.</p></div>
    </div>
    <div class="row g-3 g-md-4 reveal" id="catGrid"></div>
  </div>
</section>



<section class="section bg-soft">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5 section-head reveal">
      <div><span class="eyebrow">Most Ordered</span><h2 class="section-title mb-0">Popular <span>Materials</span></h2></div>
      <a href="{{ route('shop') }}" class="btn btn-bm-outline">View All Products <span class="ic" data-i="arrowRight"></span></a>
    </div>
    <div class="row g-3 g-md-4" id="popularGrid"></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5 section-head reveal">
      <div><span class="eyebrow">Featured Products</span><h2 class="section-title mb-0">Best Sellers <span>This Week</span></h2></div>
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="slider-nav" id="bestPrev" aria-label="Previous products"><span class="ic" data-i="arrowLeft"></span></button>
        <button type="button" class="slider-nav" id="bestNext" aria-label="Next products"><span class="ic" data-i="arrowRight"></span></button>
        <a href="{{ route('shop') }}" class="btn btn-bm-outline ms-2">View All Products <span class="ic" data-i="arrowRight"></span></a>
      </div>
    </div>
    <div class="product-slider" id="bestSlider" aria-roledescription="carousel" aria-label="Best selling products">
      <div class="slider-track" id="featuredGrid" tabindex="0"></div>
      <div class="slider-dots" id="bestDots" role="tablist" aria-label="Choose slide"></div>
    </div>
  </div>
</section>

<section class="section bg-soft">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5 section-head reveal">
      <div><span class="eyebrow">Deals &amp; Offers</span><h2 class="section-title mb-0">Save On <span>Top Materials</span></h2></div>
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="slider-nav" id="dealsPrev" aria-label="Previous products"><span class="ic" data-i="arrowLeft"></span></button>
        <button type="button" class="slider-nav" id="dealsNext" aria-label="Next products"><span class="ic" data-i="arrowRight"></span></button>
        <a href="{{ route('deals') }}" class="btn btn-bm ms-2"><span class="ic" data-i="star"></span> All Deals &amp; Offers</a>
      </div>
    </div>
    <div class="product-slider" id="dealsSlider" aria-roledescription="carousel" aria-label="Discounted products">
      <div class="slider-track" id="homeDeals" tabindex="0"></div>
      <div class="slider-dots" id="dealsDots" role="tablist" aria-label="Choose slide"></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal">
        <div class="about-visual about-visual-sm"><img src="{{ frontend_asset('img/about-home.jpg') }}" alt="Two-storey residence built by BuildMax Contractors" loading="lazy"></div>
      </div>
      <div class="col-lg-6 reveal">
        <span class="eyebrow">About BuildMax</span>
        <h2 class="section-title">Your Trusted Partner <span>From Ground Up</span></h2>
        <p class="text-muted">BuildMax Contractors (U) Ltd is a building and construction company with a reputation for excellence and innovation. Since 2021 we have delivered high-quality residential, commercial and industrial projects, building a strong foundation of trust with our clients.</p>
        @if ($homeGoals->isNotEmpty())
        <p class="text-muted">Our philosophy rests on {{ $homeGoals->count() === 1 ? 'one pillar' : (['two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten'][$homeGoals->count() - 2] ?? $homeGoals->count()).' pillars' }}:</p>
        <ul class="check-list my-4">
          @foreach ($homeGoals as $goal)
          <li><span class="ic" data-i="check"></span><span><strong>{{ $goal->title }}@if ($goal->description):</strong> {{ \Illuminate\Support\Str::lcfirst(rtrim($goal->description, '.')) }}@else</strong>@endif</span></li>
          @endforeach
        </ul>
        @endif
        <a href="{{ route('about') }}" class="btn btn-bm btn-lg">More About Us <span class="ic" data-i="arrowRight"></span></a>
      </div>
    </div>
  </div>
</section>

@include('frontend.includes_frontend.cta')
@endsection
