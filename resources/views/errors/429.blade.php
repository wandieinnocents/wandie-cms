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
    $notice = 'Too many requests. Please wait a moment, then sign in again.';
    $loginUrl = $baseLogin . (str_contains($baseLogin, '?') ? '&' : '?') . 'notice=' . urlencode($notice);
@endphp

@include('errors.layout', [
    'title' => 'Too many requests',
    'code' => '429',
    'heading' => 'Slow down a moment',
    'message' => 'You’ve made too many requests in a short time. Wait a little, then try again.',
    'loginUrl' => $loginUrl,
])
