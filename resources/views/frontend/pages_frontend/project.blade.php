@extends('frontend.layouts_frontend.master_frontend')

@php
  use App\Http\Controllers\FrontEnd\ProjectController;
  $status = ProjectController::status($project);
  $done = (int) $project->progress >= 100;
  $summary = ProjectController::summary($project, 160);
@endphp

@section('title', $project->title.' | BuildMax Projects')
@section('description', $summary)
@if ($project->image)
@section('og_image', asset($project->image))
@endif
@section('page', 'project')

@section('content')
<section class="post-hero{{ $project->image ? ' has-photo' : '' }}"@if ($project->image) style="--post-photo:url('{{ asset($project->image) }}')"@endif>
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('projects') }}">Projects</a></li>
        @if ($project->category)<li class="breadcrumb-item active" aria-current="page">{{ $project->category->name }}</li>@endif
      </ol>
    </nav>
    <h1>{{ $project->title }}</h1>
    <div class="post-meta">
      @if ($project->location)<span><span class="ic" data-i="pin"></span> {{ $project->location }}</span>@endif
      @if ($status)<span><span class="ic" data-i="{{ $done ? 'checkCircle' : 'hardhat' }}"></span> {{ $status }}</span>@endif
      @if (count($photos))<span><span class="ic" data-i="camera"></span> {{ count($photos) }} {{ Str::plural('photo', count($photos)) }}</span>@endif
    </div>
  </div>
</section>

<section class="section pt-5">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">

        {{-- Photo gallery: main viewer with slideshow, thumbnails (more load on demand), full-screen view. --}}
        @if (count($photos))
          <div class="pg" id="projectGallery" aria-roledescription="carousel" aria-label="{{ $project->title }} photos">
            <div class="pg-stage">
              <button type="button" class="pg-main" data-pg-open aria-label="View full screen">
                <img id="pgMain" src="{{ $photos[0]['src'] }}" alt="{{ $photos[0]['caption'] }}">
                <span class="pg-expand"><span class="ic" data-i="maximize"></span></span>
              </button>
              @if (count($photos) > 1)
                <button type="button" class="pg-nav prev" data-pg-step="-1" aria-label="Previous photo"><span class="ic" data-i="arrowLeft"></span></button>
                <button type="button" class="pg-nav next" data-pg-step="1" aria-label="Next photo"><span class="ic" data-i="arrowRight"></span></button>
                <div class="pg-bar">
                  <span class="pg-count" id="pgCount" aria-live="polite">1 / {{ count($photos) }}</span>
                  <button type="button" class="pg-play" id="pgPlay" aria-pressed="false"><span class="ic" data-i="play"></span><span class="pg-play-label">Slideshow</span></button>
                </div>
                <span class="pg-progress"><i id="pgProgress"></i></span>
              @endif
            </div>

            @if (count($photos) > 1)
              <div class="pg-thumbs" id="pgThumbs">
                @foreach ($photos as $i => $photo)
                  <button type="button" class="pg-thumb{{ $i === 0 ? ' active' : '' }}{{ $i >= 8 ? ' d-none' : '' }}" data-pg-go="{{ $i }}" aria-label="Show photo {{ $i + 1 }}">
                    <img src="{{ $photo['src'] }}" alt="" loading="lazy">
                  </button>
                @endforeach
              </div>
              @if (count($photos) > 8)
                <div class="text-center mt-3">
                  <button type="button" class="btn btn-bm-outline" id="pgMore" data-step="8">Load more photos <span class="text-muted">({{ count($photos) - 8 }} more)</span></button>
                </div>
              @endif
            @endif
          </div>
          <script>window.BM_PROJECT_PHOTOS = @json($photos);</script>
        @endif

        <div class="project-section">
          <h2 class="project-h">About this project</h2>
          @if ($project->summary)<p class="post-lead">{{ $project->summary }}</p>@endif
          @if (trim(strip_tags($body)) !== '')
            <div class="post-body">{!! $body !!}</div>
          @elseif (! $project->summary)
            <p class="text-muted">More details about this project are coming soon.</p>
          @endif
        </div>

        <div class="post-share">
          <strong>Share this project</strong>
          <div class="share-row" data-share data-share-title="{{ $project->title }} | BuildMax Contractors"></div>
        </div>
      </div>

      <aside class="col-lg-4">
        <div class="blog-side">
          <div class="project-facts mb-4">
            <h2 class="side-title">Project information</h2>
            <dl>
              @if ($project->category)<div><dt>Category</dt><dd>{{ $project->category->name }}</dd></div>@endif
              @if ($project->location)<div><dt>Location</dt><dd>{{ $project->location }}</dd></div>@endif
              @if ($project->start_date)<div><dt>Started</dt><dd>{{ $project->start_date->format('M Y') }}</dd></div>@endif
              @if ($project->end_date)<div><dt>{{ $done ? 'Completed' : 'Expected' }}</dt><dd>{{ $project->end_date->format('M Y') }}</dd></div>@endif
              @if ($status)
                <div class="pf-status">
                  <div class="pf-row"><dt>Status</dt><dd class="{{ $done ? 'text-success' : '' }}">{{ $done ? 'Completed' : 'Ongoing' }}</dd></div>
                  <div class="project-progress" role="progressbar" aria-label="Progress" aria-valuenow="{{ (int) $project->progress }}" aria-valuemin="0" aria-valuemax="100"><i style="width: {{ min(100, max(0, (int) $project->progress)) }}%"></i></div>
                  <small class="text-muted">{{ (int) $project->progress }}% complete</small>
                </div>
              @endif
              @if (count($photos))<div><dt>Photos</dt><dd>{{ count($photos) }}</dd></div>@endif
            </dl>
          </div>

          <div class="side-cta mb-4">
            <strong>Planning a similar project?</strong>
            <p>Tell us what you want to build and get a free estimate from our team.</p>
            <a href="{{ route('quote') }}" class="btn btn-bm w-100 mb-2">Request a Quote</a>
            <a href="#" class="btn btn-whatsapp w-100" data-wa="Hello, I saw your project &quot;{{ $project->title }}&quot; and would like to talk about a similar one." target="_blank" rel="noopener"><span class="ic" data-i="chat"></span> Chat on WhatsApp</a>
          </div>

          <a href="{{ route('projects') }}" class="btn btn-bm-outline w-100"><span class="ic" data-i="arrowLeft"></span> All projects</a>
        </div>
      </aside>
    </div>

    @if ($related->isNotEmpty())
      <div class="mt-5 pt-4 border-top">
        <h2 class="project-h mb-4">More projects</h2>
        <div class="row g-4">
          @foreach ($related as $item)
            <div class="col-sm-6 col-lg-4">
              <a class="related-post" href="{{ route('project.show', $item->slug) }}">
                @if ($item->image)<img src="{{ asset($item->image) }}" alt="" loading="lazy">@endif
                @if ($item->category)<span class="product-cat">{{ $item->category->name }}</span>@endif
                <strong>{{ $item->title }}</strong>
              </a>
            </div>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>
@endsection
