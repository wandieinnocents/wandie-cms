@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Shop | BuildMax Contractors')
@section('description', 'Shop cement, steel, roofing, plumbing, electrical, paints, tools and tiles.')
@section('page', 'shop')

@section('content')
<section class="page-hero">
  <div class="container">
    <h1>Shop <span class='text-red'>Materials</span></h1>
    <p>Quality hardware and building materials at competitive prices, delivered to your site.</p>
    
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="row g-4">
      <aside class="col-lg-3">
        <div class="shop-sidebar d-none d-lg-block">
          <div class="side-card mb-4">
            <h6>Search</h6>
            <div class="search-wrap"><span class="ic" data-i="search"></span><input type="search" class="form-control" id="shopSearch" placeholder="Search products…" aria-label="Search products"></div>
          </div>
          <div class="side-card mb-4">
            <h6>Product Categories</h6>
            <div id="catFilter" class="d-grid gap-1"></div>
          </div>
          <div class="side-card mb-4">
            <h6>Need more?</h6>
            <a href="{{ route('quote') }}" class="side-link"><span class="ic" data-i="file"></span><span><strong>Request a Quote</strong><small>For bulk or custom requirements</small></span></a>
            <a href="{{ route('deals') }}" class="side-link"><span class="ic" data-i="star"></span><span><strong>Deals &amp; Offers</strong><small>Current discounts</small></span></a>
          </div>
          <div class="help-card">
            <h6>Need Help Ordering?</h6>
            <p>Our team can help you estimate quantities for your project.</p>
            <a href="{{ route('about') }}#contact" class="d-inline-flex align-items-center gap-2"><span class="ic" data-i="phone"></span><span data-cfg="phone"></span></a>
          </div>
        </div>
      </aside>
      <div class="col-lg-9">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
          <div><span class="eyebrow mb-1" id="shopKind">Shop</span><h2 class="h2 text-capitalize mb-0" id="shopTitle">All Products</h2><p class="text-muted small mb-0"><span id="shopBlurb"></span> · <span id="resultCount"></span></p></div>
          <div class="d-flex gap-2 align-items-center">
            <label for="shopSort" class="small text-muted text-nowrap mb-0">Sort by</label>
            <select class="form-select" id="shopSort" style="min-width:190px">
              <option value="featured">Featured</option>
              <option value="price-asc">Price: Low to High</option>
              <option value="price-desc">Price: High to Low</option>
              <option value="name">Name: A to Z</option>
            </select>
          </div>
        </div>
        <div class="d-lg-none mb-3">
          <div class="search-wrap mb-3"><span class="ic" data-i="search"></span><input type="search" class="form-control" placeholder="Search products…" aria-label="Search products" oninput="var s=document.getElementById('shopSearch');s.value=this.value;s.dispatchEvent(new Event('input'))"></div>
          <div class="pill-label">Product categories</div><div class="cat-pills" id="catPills"></div>
        </div>
        <div class="row g-3 g-md-4" id="shopGrid"></div>
      </div>
    </div>
  </div>
</section>
@endsection
