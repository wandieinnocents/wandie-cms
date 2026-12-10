@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Gallery | BuildMax Contractors')
@section('description', 'Photos from sites and finished buildings by BuildMax Contractors (U) Ltd.')
@section('page', 'gallery')

@php
    // Photos come from the admin's Photo Gallery; app.js draws them from window.BM_GALLERY (set in the layout).
    $hasPhotos = ! empty(app(\App\Services\Website\Site\FrontendContent::class)->gallery()['items']);
@endphp

@section('content')
@include('frontend.includes_frontend.page_hero', ['page' => 'gallery', 'title' => 'Photo Gallery', 'subtitle' => 'Photos from our sites and finished buildings across Uganda.'])

<section class="section">
  <div class="container">
    @if ($hasPhotos)
      <div class="section-head text-center mb-4">
        <span class="eyebrow">On site</span>
        <h2>Our Work In <span class="text-red">Pictures</span></h2>
        <p class="text-muted mx-auto mb-0">Pick a category, then tap any photo to view it full screen.</p>
      </div>
      <div class="cat-pills gallery-filters justify-content-center mb-4" id="galleryFilters"></div>
      <div class="gallery-grid" id="galleryGrid"></div>
    @else
      <div class="empty-state py-5 text-center">
        <div class="empty-icon"><span class="ic" data-i="camera"></span></div>
        <h3 class="h5 mt-3">No photos yet</h3>
        <p class="text-muted">New photos are on the way. Check back soon.</p>
        <a href="{{ route('projects') }}" class="btn btn-bm">See our projects</a>
      </div>
    @endif
  </div>
</section>

@include('frontend.includes_frontend.call_to_actions', ['page' => 'gallery'])
@endsection
