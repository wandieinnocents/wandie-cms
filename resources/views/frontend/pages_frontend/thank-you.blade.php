@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Thank You | BuildMax Contractors')
@section('description', 'Your order has been received.')
@section('page', 'thankyou')

@section('content')
<div id="tyNoOrder" class="d-none">
  <section class="section">
    <div class="container"><div class="empty-state py-5">
      <div class="empty-icon"><span class="ic" data-i="file"></span></div>
      <h2 class="mt-4 text-capitalize">No Recent Order Found</h2>
      <p class="text-muted mb-4">We couldn't find a recent order on this device.</p>
      <a href="{{ route('shop') }}" class="btn btn-bm btn-lg"><span class="ic" data-i="bag"></span> Go to Shop</a>
    </div></div>
  </section>
</div>
<div id="thankYou">
  <section class="ty-hero">
    <div class="container">
      <svg class="ty-check" viewBox="0 0 110 110" aria-hidden="true"><circle cx="55" cy="55" r="50"/><path d="M33 57 48 72 78 40"/></svg>
      <h1>Thank You, <span id="tyName" class="text-red"></span>!</h1>
      <p class="mt-3">Your order has been received. Our sales team will call you shortly to confirm the details and arrange delivery.</p>
      <div class="stepper mt-4 justify-content-center"><div class="st done"><b>&#10003;</b>Cart</div><div class="line done"></div><div class="st done"><b>&#10003;</b>Details & Payment</div><div class="line done"></div><div class="st done"><b>&#10003;</b>Confirmation</div></div>
    </div>
  </section>
  <section class="pb-5">
    <div class="container ty-body">
      <div class="ty-meta mb-4">
        <div><div class="k">Order number</div><div class="v red mono" id="tyNumber"></div></div>
        <div><div class="k">Date</div><div class="v" id="tyDate"></div></div>
        <div><div class="k">Payment</div><div class="v" id="tyPayment"></div></div>
        <div><div class="k">Total</div><div class="v" id="tyTotal"></div></div>
      </div>
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="form-card"><div class="form-card-head mb-3"><div class="n"><span class="ic" data-i="cash"></span></div><div><h5>Payment Instructions</h5></div></div><div id="tyPayInfo"></div></div>
          <div class="form-card">
            <div class="form-card-head mb-2"><div class="n"><span class="ic" data-i="bag"></span></div><div><h5>Order Summary</h5></div></div>
            <div id="tyItems"></div>
            <div class="sum-row mt-2"><span>Subtotal</span><strong id="tySubtotal"></strong></div>
            <div class="sum-row"><span>Delivery</span><span id="tyDelivery"></span></div>
            <div class="sum-row total"><span>Total</span><strong id="tyGrand"></strong></div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="form-card"><div class="form-card-head mb-3"><div class="n"><span class="ic" data-i="user"></span></div><div><h5>Customer Details</h5></div></div><div id="tyCustomer" class="small"></div></div>
          <div class="form-card">
            <div class="form-card-head mb-3"><div class="n"><span class="ic" data-i="clock"></span></div><div><h5>What Happens Next</h5></div></div>
            <ul class="timeline">
              <li class="done"><span class="dot"><span class="ic" data-i="check"></span></span><strong>Order received</strong><span>We've got your order details.</span></li>
              <li><span class="dot"><span class="ic" data-i="phone"></span></span><strong>Confirmation call</strong><span>We'll call to confirm items and timing.</span></li>
              <li><span class="dot"><span class="ic" data-i="truck"></span></span><strong id="tyStep3">Out for delivery</strong><span>Your materials are on their way.</span></li>
              <li><span class="dot"><span class="ic" data-i="home"></span></span><strong>Completed</strong><span>Enjoy building with BuildMax!</span></li>
            </ul>
          </div>
          <div class="d-grid gap-2">
            <a href="#" class="btn btn-whatsapp btn-lg" id="tyWhatsapp"><span class="ic" data-i="chat"></span> Send Order via WhatsApp</a>
            <a href="{{ route('shop') }}" class="btn btn-bm-outline btn-lg">Continue Shopping</a>
          </div>
          <p class="small text-muted mt-3 mb-0">Questions? Call <strong data-cfg="phone"></strong> and quote your order number.</p>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
