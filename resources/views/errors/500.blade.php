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
    $notice = 'Something went wrong on our side. Please sign in again — if it continues, contact support@wandie-bi.com.';
    $loginUrl = $baseLogin . (str_contains($baseLogin, '?') ? '&' : '?') . 'notice=' . urlencode($notice);
@endphp

@include('errors.layout', [
    'title' => 'Server error',
    'code' => '500',
    'heading' => 'We hit a snag',
    'message' => 'Something went wrong while loading this page. You can sign in again, or contact support if it keeps happening.',
    'loginUrl' => $loginUrl,
])
