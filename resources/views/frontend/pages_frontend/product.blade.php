@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Product | BuildMax Contractors')
@section('description', 'Product details, price and ordering.')
@section('page', 'product')

@section('content')
<section class="section pt-5" id="productPage">
  <div class="container">
    <div id="pdNotFound" class="d-none">
      <div class="empty-state py-5">
        <div class="empty-icon"><span class="ic" data-i="search"></span></div>
        <h2 class="mt-4 text-capitalize">Product Not Found</h2>
        <p class="text-muted mb-4">This product may have been removed or the link is incorrect.</p>
        <a href="{{ route('shop') }}" class="btn btn-bm btn-lg"><span class="ic" data-i="bag"></span> Browse Products</a>
      </div>
    </div>
    <div id="pdMain">
      <div class="row g-5">
        <div class="col-lg-6"><div class="pd-media" id="pdMedia"></div></div>
        <div class="col-lg-6">
          <a class="pd-cat" id="pdCat" href="{{ route('shop') }}"></a>
          <h1 class="pd-name" id="pdName"></h1>
          <div class="pd-unit" id="pdUnit"></div>
          <div class="pd-stock" id="pdStock"></div>
          <div class="pd-price" id="pdPrice"></div>
          <p class="pd-desc" id="pdDesc"></p>
          <label class="form-label" for="pdQty">Quantity</label>
          <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <div class="qty-control qty-lg" data-standalone>
              <button type="button" class="qty-btn" data-qty-dec aria-label="Decrease"><span class="ic" data-i="minus"></span></button>
              <input type="number" class="qty-input" min="1" max="9999" value="1" id="pdQty" aria-label="Quantity">
              <button type="button" class="qty-btn" data-qty-inc aria-label="Increase"><span class="ic" data-i="plus"></span></button>
            </div>
            <button class="btn btn-bm btn-lg flex-grow-1" id="pdAdd"><span class="ic" data-i="cart"></span><span>Add to Cart</span></button>
          </div>
          <a href="#" class="btn btn-whatsapp btn-lg w-100 mb-3" id="pdWa" data-qty-from="#pdQty" target="_blank" rel="noopener"><span class="ic" data-i="chat"></span> Order on WhatsApp</a>
          <div class="pd-share"><span>Share:</span><div class="share-row" data-share id="pdShare"></div></div>
          <ul class="pd-perks list-unstyled">
            <li><span class="ic" data-i="truck"></span><span><strong>Site delivery</strong> across Entebbe, Wakiso &amp; Kampala, or free pickup</span></li>
            <li><span class="ic" data-i="shield"></span><span><strong>Quality assured</strong> genuine building materials</span></li>
            <li><span class="ic" data-i="cash"></span><span><strong>Pay your way</strong> Cash on Delivery or Bank Transfer</span></li>
          </ul>
          <h2 class="h5 text-capitalize mt-4 mb-2">Product details</h2>
          <table class="table pd-specs mb-0"><tbody id="pdSpecs"></tbody></table>
        </div>
      </div>

      <div id="pdRelatedWrap" class="mt-5 pt-4">
        <div class="mb-4"><span class="eyebrow">Complete your order</span><h2 class="section-title mb-0">You May <span>Also Need</span></h2></div>
        <div class="row g-3 g-md-4" id="pdRelated"></div>
      </div>
      <div id="pdMoreWrap" class="mt-5 pt-2">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><h2 class="section-title mb-0" id="pdMoreTitle"></h2><a class="btn btn-bm-outline" id="pdMoreLink" href="{{ route('shop') }}">View all <span class="ic" data-i="arrowRight"></span></a></div>
        <div class="row g-3 g-md-4" id="pdMore"></div>
      </div>
    </div>
  </div>
</section>
@endsection
