{{-- Small "Add X" text link below an input, opening the paired quick-add modal. Required: $modalId, $label. Optional: $icon (default "plus-circle"). --}}
<small class="d-block mt-1">
    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
        <i data-feather="{{ $icon ?? 'plus-circle' }}" style="width:12px;height:12px" class="me-1"></i>{{ $label }}
    </a>
</small>
