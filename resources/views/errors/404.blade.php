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
    $notice = 'That page could not be found. Sign in to continue.';
    $loginUrl = $baseLogin . (str_contains($baseLogin, '?') ? '&' : '?') . 'notice=' . urlencode($notice);
@endphp

@include('errors.layout', [
    'title' => 'Page not found',
    'code' => '404',
    'heading' => 'This page isn’t here',
    'message' => 'The link may be broken, or the page was moved. Sign in to continue.',
    'loginUrl' => $loginUrl,
])
