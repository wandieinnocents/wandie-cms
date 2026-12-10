@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'About Us | BuildMax Contractors (U) Ltd')
@section('description', 'BuildMax Contractors (U) Ltd: building and construction company in Entebbe, Wakiso, founded 2021.')
@section('page', 'about')

@push('before_app')
@php
    $howWeWork = app(\App\Services\Modules\WebsiteModules::class)->isActive((int) config('website_modules.modules.how_we_work.id'))
        ? \App\Models\HowWeWorkStep::shown()->get()->map(fn ($step) => [
            'title' => $step->title,
            'summary' => (string) $step->subtitle,
            'iconSvg' => feather_icon($step->icon),
            'image' => $step->image,
        ])->values()
        : collect();
@endphp
<script>window.BM_PROCESS = @json($howWeWork); // How We Work steps from the admin (About Us > How We Work)</script>
@endpush

@section('content')
@include('frontend.includes_frontend.page_hero', ['page' => 'about', 'title' => 'About Us', 'subtitle' => 'BuildMax Contractors (U) Ltd: Building the future, one project at a time.'])
@php
    $content = app(\App\Services\Website\Site\FrontendContent::class);
    $background = $content->background();
    $goals = $content->goals();
    $missionVision = $content->missionVision();
    $coreValues = $content->coreValues();
    $stats = $content->impactStatistics();
    // "Built On Trust & Quality" → "Built On" + highlighted "Trust & Quality"
    $bgWords = preg_split('/\s+/', $background['title'] ?? '', -1, PREG_SPLIT_NO_EMPTY);
    $bgSplit = count($bgWords) > 1 ? intdiv(count($bgWords), 2) : count($bgWords);
@endphp
@if ($background || $goals->isNotEmpty())
<section class="section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal">
        @if (! empty($background['subtitle']))<span class="eyebrow">{{ $background['subtitle'] }}</span>@endif
        @if ($bgWords)<h2 class="section-title">{{ implode(' ', array_slice($bgWords, 0, $bgSplit)) }} <span>{{ implode(' ', array_slice($bgWords, $bgSplit)) }}</span></h2>@endif
        @if (! empty($background['html']))<div class="text-muted about-text">{!! $background['html'] !!}</div>@endif
        @if ($goals->isNotEmpty())
        <div class="row g-3 mt-2">
          @foreach ($goals as $goal)
          <div class="col-sm-{{ $goals->count() >= 3 ? 4 : 12 / $goals->count() }}"><div class="pillar">{!! feather_icon($goal->icon) !!}<strong>{{ $goal->title }}</strong>@if ($goal->description)<span>{{ $goal->description }}</span>@endif</div></div>
          @endforeach
        </div>
        @endif
      </div>
      <div class="col-lg-6 reveal">
        <div class="about-visual about-visual-sm"><img src="{{ frontend_asset('img/about-page.jpg') }}" alt="Two-storey residence under construction by BuildMax Contractors" loading="lazy"></div>
      </div>
    </div>
  </div>
</section>
@endif

@if ($missionVision->isNotEmpty() || $coreValues->isNotEmpty())
<section class="section bg-soft">
  <div class="container">
    <div class="text-center mb-5 section-head reveal"><span class="eyebrow">What Drives Us</span><h2 class="section-title">Mission, Vision <span>&amp; Values</span></h2></div>
    <div class="row g-4 reveal justify-content-center">
      @foreach ($missionVision as $item)
      <div class="col-lg-4"><div class="value-card">@if ($item['iconSvg'])<div class="vi">{!! $item['iconSvg'] !!}</div>@endif<h3>{{ $item['title'] }}</h3><p>{{ $item['text'] }}</p></div></div>
      @endforeach
      @if ($coreValues->isNotEmpty())
      <div class="col-lg-4"><div class="value-card"><div class="vi"><span class="ic" data-i="heart"></span></div><h3>Core Values</h3>
        <ul class="check-list small mb-0">
          @foreach ($coreValues as $value)
          <li><span class="ic" data-i="check"></span><span><strong>{{ $value->title }}:</strong> {{ \Illuminate\Support\Str::lcfirst(rtrim((string) $value->description, '.')) }}</span></li>
          @endforeach
        </ul></div></div>
      @endif
    </div>
  </div>
</section>
@endif

<section class="section section-dark">
  <div class="container">
    <div class="row align-items-end mb-5 section-head reveal">
      <div class="col-lg-7"><span class="eyebrow">How We Work</span><h2 class="section-title">A Client-Centred <span>Process</span></h2></div>
      <div class="col-lg-5"><p class="mb-0">Our process is designed for transparency, collaboration and excellence at every stage, from the first meeting to after handover.</p></div>
    </div>
    <div class="row g-3 reveal" id="processList"></div>
    @if ($stats->isNotEmpty())
    <div class="row g-3 mt-5">
      @foreach ($stats as $stat)
      <div class="col-6 col-lg-3"><div class="stat-box"><div class="num">{{ \App\Services\Website\Site\FrontendContent::number($stat->value) }}@if ($stat->suffix)<span>{{ $stat->suffix }}</span>@endif</div><div class="lbl">{{ $stat->label }}</div></div></div>
      @endforeach
    </div>
    @endif
  </div>
</section>

@include('frontend.includes_frontend.call_to_actions', ['page' => 'about'])
@endsection
