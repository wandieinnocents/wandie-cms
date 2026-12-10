{{-- Expected: $href, $label, $icon (optional feather name), $border (optional bootstrap border class), $tip (optional tooltip) --}}
<div class="col-md-4 col-sm-6">
    <a href="{{ $href }}" class="text-decoration-none menu-option-link"
        @if (!empty($tip)) title="{{ $tip }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-container="body" @endif>
        <div class="card {{ $border ?? 'border' }} h-100 hover-shadow mb-0">
            <div class="card-body py-2 px-3">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i data-feather="{{ $icon ?? 'chevron-right' }}"></i>
                    </div>
                    <div class="flex-grow-1 ms-2">
                        <h6 class="mb-0">{{ $label }}</h6>
                    </div>
                    <div class="flex-shrink-0">
                        <i data-feather="chevron-right" class="text-muted"></i>
                    </div>
                </div>
            </div>
        </div>
    </a>
</div>
