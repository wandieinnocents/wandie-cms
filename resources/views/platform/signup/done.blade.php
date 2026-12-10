@extends('platform.layout')

@section('title', 'Your site is on its way')

@section('content')
    <div class="py-5 text-center">
        <h1 class="h3">Your site is being created</h1>
        <p class="lead text-muted">
            This takes a few minutes. We will email the sign-in details
            @if ($email) to <strong>{{ $email }}</strong> @endif
            as soon as it is ready.
        </p>
    </div>
@endsection
