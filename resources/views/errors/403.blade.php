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
    $notice = 'You don’t have access to that page. Sign in with an account that has permission.';
    $loginUrl = $baseLogin . (str_contains($baseLogin, '?') ? '&' : '?') . 'notice=' . urlencode($notice);
@endphp

@include('errors.layout', [
    'title' => 'Access denied',
    'code' => '403',
    'heading' => 'Access denied',
    'message' => 'You don’t have permission to view this page. Sign in with the right account, or go back home.',
    'loginUrl' => $loginUrl,
])
