@php
    try {
        if (\Illuminate\Support\Facades\Route::has('login')) {
            $baseLogin = route('login');
        } else {
            $baseLogin = url('/login');
        }
    } catch (\Throwable $e) {
        $baseLogin = url('/login');
    }
    $notice = 'Please sign in to continue.';
    $loginUrl = $baseLogin . (str_contains($baseLogin, '?') ? '&' : '?') . 'notice=' . urlencode($notice);
@endphp

@include('errors.layout', [
    'title' => 'Sign in required',
    'code' => '401',
    'heading' => 'Sign in required',
    'message' => 'You need to be signed in to view this page. Sign in to continue.',
    'loginUrl' => $loginUrl,
])
