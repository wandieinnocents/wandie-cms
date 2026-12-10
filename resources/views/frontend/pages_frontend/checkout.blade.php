@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Checkout | BuildMax Contractors')
@section('description', 'Enter your details and choose a payment method.')
@section('page', 'checkout')

@section('content')
<section class="page-hero">
  <div class="container">
    <h1>Check<span class='text-red'>out</span></h1>
    
    <div class="stepper mt-4 justify-content-start"><div class="st done"><b>&#10003;</b>Cart</div><div class="line done"></div><div class="st active"><b>2</b>Details & Payment</div><div class="line "></div><div class="st "><b>3</b>Confirmation</div></div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div id="checkoutEmpty" class="d-none">
      <div class="empty-state py-5">
        <div class="empty-icon"><span class="ic" data-i="cart"></span></div>
        <h2 class="mt-4 text-capitalize">Nothing To Checkout</h2>
        <p class="text-muted mb-4">Your cart is empty. Add some products to place an order.</p>
        <a href="{{ route('shop') }}" class="btn btn-bm btn-lg"><span class="ic" data-i="bag"></span> Go to Shop</a>
      </div>
    </div>
    <form id="checkoutForm" class="row g-4" novalidate>
      <div class="col-lg-7 col-xl-8">

        <div class="form-card">
          <div class="form-card-head"><div class="n">1</div><div><h5>Your Details</h5><p>Tell us who is placing this order.</p></div></div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="firstName">First name *</label>
              <div class="input-icon"><span class="ic" data-i="user"></span><input type="text" class="form-control" id="firstName" autocomplete="given-name" placeholder="e.g. John" required><div class="invalid-feedback">Please enter your first name.</div></div></div>
            <div class="col-md-6"><label class="form-label" for="lastName">Last name *</label>
              <div class="input-icon"><span class="ic" data-i="user"></span><input type="text" class="form-control" id="lastName" autocomplete="family-name" placeholder="e.g. Okello" required><div class="invalid-feedback">Please enter your last name.</div></div></div>
            <div class="col-md-6"><label class="form-label" for="phone">Phone number *</label>
              <div class="input-icon"><span class="ic" data-i="phone"></span><input type="tel" class="form-control" id="phone" autocomplete="tel" placeholder="+256 7XX XXX XXX" pattern="[+0-9 \(\)\-]{9,18}" required><div class="invalid-feedback">Please enter a valid phone number.</div></div></div>
            <div class="col-md-6"><label class="form-label" for="email">Email address *</label>
              <div class="input-icon"><span class="ic" data-i="mail"></span><input type="email" class="form-control" id="email" autocomplete="email" placeholder="you@example.com" required><div class="invalid-feedback">Please enter a valid email address.</div></div></div>
            <div class="col-12"><label class="form-label" for="company">Company / Organisation <span class="text-muted fw-normal">(optional)</span></label>
              <div class="input-icon"><span class="ic" data-i="building"></span><input type="text" class="form-control" id="company" autocomplete="organization" placeholder="Company name, if ordering for a business"></div></div>
          </div>
        </div>

        <div class="form-card">
          <div class="form-card-head"><div class="n">2</div><div><h5>Delivery</h5><p>Have it delivered or collect from our yard.</p></div></div>
          <div class="row g-3">
            <div class="col-md-6"><label class="choice deliv-option"><input type="radio" name="delivery" value="delivery" checked>
              <span class="choice-box"><span class="ci"><span class="ic" data-i="truck"></span></span><span><span class="choice-title d-block">Site Delivery</span><span class="choice-sub">We deliver to your site</span></span><span class="radio-dot"></span></span></label></div>
            <div class="col-md-6"><label class="choice deliv-option"><input type="radio" name="delivery" value="pickup">
              <span class="choice-box"><span class="ci"><span class="ic" data-i="building"></span></span><span><span class="choice-title d-block">Pickup from Yard</span><span class="choice-sub">Free · ready same day</span></span><span class="radio-dot"></span></span></label></div>
          </div>
          <div id="addressBlock" class="row g-3 mt-1">
            <div class="col-md-8"><label class="form-label" for="address">Delivery address *</label>
              <div class="input-icon"><span class="ic" data-i="pin"></span><input type="text" class="form-control" id="address" autocomplete="street-address" placeholder="Plot / street, area, nearest landmark" required><div class="invalid-feedback">Please enter a delivery address.</div></div></div>
            <div class="col-md-4"><label class="form-label" for="city">City / District *</label>
              <input type="text" class="form-control" id="city" list="cityList" placeholder="e.g. Kampala" required><div class="invalid-feedback">Please enter your city or district.</div>
              <datalist id="cityList"><option>Kampala</option><option>Wakiso</option><option>Mukono</option><option>Entebbe</option><option>Jinja</option><option>Mbarara</option><option>Gulu</option><option>Mbale</option><option>Masaka</option><option>Fort Portal</option></datalist></div>
          </div>
          <div id="pickupBlock" class="d-none mt-3">
            <div class="pay-panel-inner d-flex gap-3 align-items-start"><span class="ic" data-i="pin"></span><div><strong>Collect from:</strong> <span data-cfg="address"></span><br><span class="small text-muted">Opening hours: <span data-cfg="hours"></span>. We'll call you when your order is ready.</span></div></div>
          </div>
          <div class="mt-3"><label class="form-label" for="notes">Order notes <span class="text-muted fw-normal">(optional)</span></label>
            <textarea class="form-control" id="notes" rows="3" placeholder="Delivery instructions, preferred delivery date, site contact person…"></textarea></div>
        </div>

        <div class="form-card">
          <div class="form-card-head"><div class="n">3</div><div><h5>Payment Method</h5><p>Choose how you'd like to pay.</p></div></div>
          @php
              // Payment Methods from the admin (Administration > Payment Methods), by slug.
              $paymentMethods = app(\App\Services\Website\Site\FrontendContent::class)->paymentMethods();
              $payKnown = [
                  'cash' => ['icon' => 'cash', 'sub' => 'Pay when you receive your order'],
                  'bank' => ['icon' => 'bank', 'sub' => 'Pay directly into our bank account'],
              ];
          @endphp
          <div class="row g-3">
            @forelse ($paymentMethods as $method)
            <div class="col-md-6"><label class="choice pay-option"><input type="radio" name="payment" value="{{ $method['slug'] }}"@if (! empty($method['online'])) data-online="{{ $method['name'] }}"@endif>
              <span class="choice-box"><span class="ci"><span class="ic" data-i="{{ $payKnown[$method['slug']]['icon'] ?? (! empty($method['online']) ? 'card' : 'cash') }}"></span></span><span><span class="choice-title d-block"@if ($method['slug'] === 'cash') id="cashLabel"@endif>{{ $method['slug'] === 'cash' ? 'Cash on Delivery' : $method['name'] }}</span>@if (isset($payKnown[$method['slug']]))<span class="choice-sub">{{ $payKnown[$method['slug']]['sub'] }}</span>@elseif (! empty($method['online']))<span class="choice-sub">{{ $method['description'] ?: 'Pay securely online' }}</span>@endif</span><span class="radio-dot"></span></span></label></div>
            @empty
            <div class="col-12"><div class="alert alert-warning mb-0">Online payment options are not available right now. Please call us to place your order.</div></div>
            @endforelse
          </div>
          <div class="invalid-msg" id="payError">Please choose a payment method.</div>
          <div class="pay-panel" id="cashPanel"><div><div class="pay-panel-inner small"><span class="ic" data-i="checkCircle"></span> Please have the exact amount ready. Our team will call to confirm your order before dispatch.</div></div></div>
          <div class="pay-panel" id="onlinePanel"><div><div class="pay-panel-inner small"><span class="ic" data-i="shield"></span> After you place your order you'll be taken to <strong id="onlineName">our payment partner</strong> to pay securely with Mobile Money or card. You'll come back here when payment is done.</div></div></div>
          <div class="pay-panel" id="bankPanel"><div><div class="pay-panel-inner">
            <p class="small mb-3">Transfer the order total to the account below. Use your <strong>order number</strong> (shown after you place the order) as the payment reference.</p>
            <div id="bankDetails"></div>
          </div></div></div>
        </div>

        <div class="form-check mb-2">
          <input class="form-check-input" type="checkbox" id="terms" required>
          <label class="form-check-label small" for="terms">I confirm my details are correct and agree to be contacted about this order.</label>
          <div class="invalid-feedback">You must confirm before placing the order.</div>
        </div>
      </div>

      <div class="col-lg-5 col-xl-4">
        <div class="summary-card">
          <h4 class="d-flex justify-content-between align-items-center">Your Order <span class="badge rounded-pill" style="background:var(--bm-red);font-family:var(--bm-font-body);font-size:.75rem" id="coCount">0</span></h4>
          <div class="checkout-items" id="checkoutItems"></div>
          <a href="{{ route('cart') }}" class="small fw-semibold d-inline-flex align-items-center gap-1 mb-2"><span class="ic" data-i="arrowLeft"></span> Edit cart</a>
          <div class="sum-row"><span>Subtotal</span><strong id="coSubtotal">UGX 0</strong></div>
          <div class="sum-row"><span>Delivery</span><span id="coDelivery"></span></div>
          <div class="sum-row total"><span>Total</span><strong id="coTotal">UGX 0</strong></div>
          <button type="submit" class="btn btn-bm btn-lg w-100 mt-3" id="placeOrderBtn"><span class="ic" data-i="lock"></span> Place Order</button>
          <div class="or-divider"><span>or ask first</span></div>
          <a href="#" class="btn btn-whatsapp w-100" data-wa-cart target="_blank" rel="noopener"><span class="ic" data-i="chat"></span> Send Order Inquiry on WhatsApp</a>
          <p class="small text-muted text-center mt-2 mb-0">All cart items, plus any details you have filled in, go to our team on WhatsApp.</p>
          <div class="secure-note"><span class="ic" data-i="shield"></span> Your details are only used to process this order</div>
        </div>
      </div>
    </form>
  </div>
</section>
@endsection
