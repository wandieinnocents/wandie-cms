@extends('frontend.layouts_frontend.master_frontend')

@php use App\Http\Controllers\FrontEnd\ProjectController; @endphp

@section('title', 'Projects | BuildMax Contractors')
@section('description', 'Residential, commercial, civil and agricultural projects delivered by BuildMax Contractors (U) Ltd.')
@section('page', 'projects')

@section('content')
@include('frontend.includes_frontend.page_hero', ['page' => 'projects', 'title' => 'Our Projects', 'subtitle' => 'A look at residential, commercial and agricultural projects delivered by BuildMax Contractors.'])

@if ($projects->isNotEmpty())
<section class="section">
  <div class="container">
    <div class="section-head text-center mb-4">
      <span class="eyebrow">Our work</span>
      <h2>Featured <span class="text-red">Projects</span></h2>
      <p class="text-muted mx-auto mb-0">Open a project to see its details, progress and full set of photos.</p>
    </div>

    @if ($categories->count() > 1)
      <div class="cat-pills justify-content-center mb-4" id="projectFilters" role="group" aria-label="Filter projects by category">
        <button type="button" class="cat-pill active" data-pfilter="all">All <b>{{ $projects->count() }}</b></button>
        @foreach ($categories as $category)
          <button type="button" class="cat-pill" data-pfilter="{{ $category->id }}">{{ $category->name }} <b>{{ $category->projects_count }}</b></button>
        @endforeach
      </div>
    @endif

    <div class="row g-4" id="projectGrid">
      @foreach ($projects as $project)
        @php
          $url = route('project.show', $project->slug);
          $status = ProjectController::status($project);
          $photoCount = $project->images_count + ($project->image ? 1 : 0);
        @endphp
        <div class="col-sm-6 col-lg-4" data-pcat="{{ $project->website_project_category_id }}">
          <article class="project-card">
            <a class="project-card-img" href="{{ $url }}" aria-label="{{ $project->title }}: details">
              @if ($project->image)
                <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" loading="lazy">
              @else
                <span class="project-card-ph"><span class="ic" data-i="image"></span></span>
              @endif
              @if ($status)<span class="project-status{{ (int) $project->progress >= 100 ? ' done' : '' }}">{{ $status }}</span>@endif
              @if ($project->category)<span class="project-card-cat">{{ $project->category->name }}</span>@endif
              @if ($photoCount > 1)<span class="project-photos"><span class="ic" data-i="camera"></span> {{ $photoCount }}</span>@endif
            </a>
            <div class="project-card-body">
              <h3 class="project-card-title"><a href="{{ $url }}">{{ $project->title }}</a></h3>
              @if ($project->location)<div class="project-loc"><span class="ic" data-i="pin"></span> {{ $project->location }}</div>@endif
              @if ($summary = ProjectController::summary($project))<p class="project-card-text">{{ $summary }}</p>@endif
              <a href="{{ $url }}" class="project-card-link">View project <span class="ic" data-i="arrowRight"></span></a>
            </div>
          </article>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@include('frontend.includes_frontend.call_to_actions', ['page' => 'projects'])
@endsection
