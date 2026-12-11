@extends('platform.auth.shell')

@section('title', 'Request received')
@section('brand_tag', 'Get started')

@section('brand')
    <h1>Thank you. <span>We've got it from here.</span></h1>
    <p class="lead">Every new site is checked by our team before it is created. This keeps the platform fast and safe for every organisation on it.</p>
    <ul class="points">
        <li><span class="tick">1</span>We review your request</li>
        <li><span class="tick">2</span>Your site and admin are created</li>
        <li><span class="tick">3</span>You get an email with your sign-in details</li>
    </ul>
@endsection

@section('content')
    <div class="card">
        <p class="eyebrow">Request received</p>
        <h2 class="title">We're reviewing your request</h2>
        <p class="sub">
            Thanks for signing up. A member of our team reviews every new site, usually within one working day.
            We will email @if ($email)<strong>{{ $email }}</strong>@else you @endif as soon as your site is approved, with your sign-in details.
        </p>
        <div class="alert ok" role="status">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="M22 4 12 14.01l-3-3"/></svg>
            <span>Nothing else to do for now. You can close this page.</span>
        </div>
        <a href="{{ route('platform.home') }}" class="btn">Back to home</a>
    </div>
@endsection
