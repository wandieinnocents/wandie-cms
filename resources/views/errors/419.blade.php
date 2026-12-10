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
    $notice = 'Your session expired. Sign in again to continue.';
    $loginUrl = $baseLogin . (str_contains($baseLogin, '?') ? '&' : '?') . 'notice=' . urlencode($notice);
@endphp

@include('errors.layout', [
    'title' => 'Page expired',
    'code' => '419',
    'heading' => 'Page expired',
    'message' => 'Your session timed out for security. Go back, refresh the page, and try again — or sign in to continue.',
    'loginUrl' => $loginUrl,
])
