@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Your Cart | BuildMax Contractors')
@section('description', 'Review the items in your cart.')
@section('page', 'cart')

@section('content')
<section class="page-hero">
  <div class="container">
    <h1>Shopping <span class='text-red'>Cart</span></h1>
    
    <div class="stepper mt-4 justify-content-start"><div class="st active"><b>1</b>Cart</div><div class="line "></div><div class="st "><b>2</b>Details & Payment</div><div class="line "></div><div class="st "><b>3</b>Confirmation</div></div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div id="cartEmpty" class="d-none">
      <div class="empty-state py-5">
        <div class="empty-icon"><span class="ic" data-i="cart"></span></div>
        <h2 class="mt-4 text-capitalize">Your Cart Is Empty</h2>
        <p class="text-muted mb-4">Looks like you haven't added any materials yet.</p>
        <a href="{{ route('shop') }}" class="btn btn-bm btn-lg"><span class="ic" data-i="bag"></span> Start Shopping</a>
      </div>
    </div>
    <div class="row g-4" id="cartLayout">
      <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="h3 text-capitalize mb-0">Your Items <span class="text-muted fs-6 fw-normal" id="cartCount" style="font-family:var(--bm-font-body)"></span></h2>
        </div>
        <div class="cart-card">
          <div class="cart-head"><div>Product</div><div>Price</div><div>Quantity</div><div>Total</div><div></div></div>
          <div id="cartItems"></div>
        </div>
        <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">
          <a href="{{ route('shop') }}" class="btn btn-bm-outline"><span class="ic" data-i="arrowLeft"></span> Continue Shopping</a>
          <button class="btn btn-link text-danger text-decoration-none" data-clear-cart><span class="ic" data-i="trash"></span> Clear Cart</button>
        </div>
        <div class="clear-confirm d-none mt-2 d-flex-wrap" id="clearConfirm">
          <span class="me-3 fw-semibold">Remove all items from your cart?</span>
          <button class="btn btn-sm btn-bm" data-clear-yes>Yes, clear cart</button>
          <button class="btn btn-sm btn-bm-outline ms-1" data-clear-no>Cancel</button>
        </div>
        <div id="cartRelated" class="mt-5"></div>
      </div>
      
      <div class="col-lg-4">
        <div class="summary-card">
          <h4>Order Summary</h4>
          <div class="sum-row"><span>Subtotal</span><strong id="sumSubtotal">UGX 0</strong></div>
          <div class="sum-row total"><span>Total</span><strong id="sumTotal">UGX 0</strong></div>
          <p class="small text-muted mt-2 mb-3">Prices are VAT inclusive. Choose site delivery or pickup at checkout.</p>
          <a href="{{ route('checkout') }}" class="btn btn-bm btn-lg w-100" id="cartCheckoutBtn">Proceed to Checkout <span class="ic" data-i="arrowRight"></span></a>
          <div class="or-divider"><span>or</span></div>
          <a href="#" class="btn btn-whatsapp w-100" data-wa-cart target="_blank" rel="noopener"><span class="ic" data-i="chat"></span> Send Cart Inquiry on WhatsApp</a>
          <p class="small text-muted text-center mt-2 mb-0">Sends all your cart items to our team on WhatsApp.</p>
          <div class="secure-note"><span class="ic" data-i="lock"></span> Pay with Cash or Bank Transfer</div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
