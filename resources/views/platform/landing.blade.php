@extends('platform.layout')

@section('title', 'Welcome')

@section('content')
    <div class="py-5 text-center">
        <h1 class="display-6 fw-bold">Wandie CMS</h1>
        <p class="lead text-muted">Multi-tenant website and business management platform.</p>
        @if (config('platform.signup.enabled'))
            <a href="{{ route('platform.signup') }}" class="btn btn-primary">Create your site</a>
        @endif
        <a href="{{ route('platform.login') }}" class="btn btn-dark">Platform login</a>
    </div>
@endsection
