@extends('site.layout')

@section('title', 'Your order | '.$siteName)

@section('content')
    @if ($status === 'paid')
        <h1>Thank you, your payment was received</h1>
        <p>We will contact you shortly to confirm the details of your order.</p>
    @elseif ($status === 'failed')
        <h1>The payment did not go through</h1>
        <p>Please try again from the website, or contact us for another way to pay.</p>
    @else
        <h1>We are checking your payment</h1>
        <p>We have not had confirmation from the payment provider yet. Contact us if you do not hear from us soon.</p>
    @endif
    @if ($order)
        <p>Order number: <strong>{{ $order }}</strong></p>
    @endif
    <div class="actions">
        <a class="btn btn-primary" href="{{ $websiteUrl ?? url('/') }}">Back to {{ $siteName }}</a>
    </div>
@endsection
