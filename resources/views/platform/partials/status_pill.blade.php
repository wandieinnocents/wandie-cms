{{-- A sign-up or site status as a coloured pill: $status --}}
@php
    $tone = match ($status) {
        'active', 'ready' => 'success',
        'awaiting_approval', 'email_failed' => 'warning',
        'pending' => 'info',
        'failed', 'rejected' => 'danger',
        default => 'muted',
    };
    $label = match ($status) {
        'awaiting_approval' => 'Awaiting approval',
        'pending' => 'Being created',
        'email_failed' => 'Email not sent',
        default => ucfirst(str_replace('_', ' ', $status)),
    };
@endphp
<span class="pf-pill {{ $tone }}">{{ $label }}</span>
