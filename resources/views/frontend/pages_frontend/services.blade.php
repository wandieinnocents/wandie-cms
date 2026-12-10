@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Services | BuildMax Contractors (U) Ltd')
@section('description', 'Residential, commercial and industrial construction, renovations, project management, design and build, and consultation.')
@section('page', 'services')

@section('content')
@include('frontend.includes_frontend.page_hero', ['page' => 'services', 'title' => 'Our Services', 'subtitle' => 'Design, build, renovate and manage: everything your project needs from one trusted team.'])
<section class="section bg-soft">
  <div class="container">
    <div class="row align-items-end mb-5 section-head reveal">
      <div class="col-lg-7"><span class="eyebrow">What We Do</span><h2 class="section-title">Professional <span>Services</span></h2></div>
      <div class="col-lg-5"><p class="mb-0">Choose the service you need. Each one is delivered by our own engineers and site teams, from the first drawing to handover.</p></div>
    </div>
    <div class="row g-4 reveal" id="servicesList"></div>
  </div>
</section>



@include('frontend.includes_frontend.call_to_actions', ['page' => 'services'])
@endsection
