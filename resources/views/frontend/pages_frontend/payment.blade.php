@extends('frontend.layouts_frontend.master_frontend')

@section('title', 'Payment | BuildMax Contractors')
@section('description', 'Pay for your order securely.')
@section('page', 'payment')

@section('content')
<section class="page-hero">
  <div class="container">
    <h1>Pay<span class='text-red'>ment</span></h1>
    <div class="stepper mt-4 justify-content-start"><div class="st done"><b>&#10003;</b>Cart</div><div class="line done"></div><div class="st done"><b>&#10003;</b>Details</div><div class="line done"></div><div class="st active"><b>3</b>Payment</div><div class="line"></div><div class="st"><b>4</b>Confirmation</div></div>
  </div>
</section>
<section class="section pt-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="form-card p-0 overflow-hidden pay-frame-card">
          {{-- The provider's payment form (mobile money, cards). It sends the customer back to payments.return when done. --}}
          <iframe src="{{ $providerUrl }}" title="{{ $providerName }} secure payment" class="pay-frame" allow="payment" referrerpolicy="origin"></iframe>
        </div>
        <p class="small text-muted mt-2 mb-0">
          Payment form not loading? <a href="{{ $providerUrl }}" target="_top" rel="noopener">Open the {{ $providerName }} payment page</a>.
        </p>
      </div>
      <div class="col-lg-4">
        <div class="summary-card">
          <h4>Your Order</h4>
          <div class="sum-row"><span>Order number</span><strong class="mono">{{ $order->order_number }}</strong></div>
          <div class="sum-row"><span>Name</span><span>{{ $order->first_name }} {{ $order->last_name }}</span></div>
          <div class="sum-row total"><span>Amount to pay</span><strong>{{ config('shop.currency', 'UGX') }} {{ number_format((float) $order->total) }}</strong></div>
          <div class="secure-note"><span class="ic" data-i="shield"></span> Payments are processed securely by {{ $providerName }}. We never see your card or PIN.</div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
