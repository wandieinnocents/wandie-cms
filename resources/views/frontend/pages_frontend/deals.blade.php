@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Deals & Offers | BuildMax Contractors')
@section('description', 'Promotions, discounts and special offers on building materials.')
@section('page', 'deals')

@section('content')
<section class="page-hero">
  <div class="container">
    <h1>Deals <span class='text-red'>&amp; Offers</span></h1>
    <p>Current promotions, discounts and special offers on building materials.</p>
    
  </div>
</section>
<section class="section pb-0">
  <div class="container">
    <div class="row g-4" id="dealBanners"></div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4"><h2 class="section-title mb-0">Discounted <span>Products</span></h2><span class="text-muted" id="dealCount"></span></div>
    <div class="row g-3 g-md-4" id="dealGrid"></div>
    <p class="small text-muted mt-4 mb-0">Offers are subject to availability and may end early when stocks run out.</p>
  </div>
</section>
@endsection
