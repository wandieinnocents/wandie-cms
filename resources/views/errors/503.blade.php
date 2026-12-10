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
    $notice = 'The service is temporarily unavailable. Please try again shortly.';
    $loginUrl = $baseLogin . (str_contains($baseLogin, '?') ? '&' : '?') . 'notice=' . urlencode($notice);
@endphp

@include('errors.layout', [
    'title' => 'Service unavailable',
    'code' => '503',
    'heading' => 'We’ll be right back',
    'message' => 'The service is temporarily unavailable — often for maintenance. Please try again in a few minutes.',
    'loginUrl' => $loginUrl,
])
