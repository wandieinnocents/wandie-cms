{{-- Expected: $label, $tip --}}
<span class="d-inline-flex align-items-center gap-1">
    <span>{{ $label }}</span>
    <span class="text-muted catalog-section-tip" role="button" tabindex="0"
        title="{{ $tip }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-container="body">
        <i data-feather="info" style="width:14px;height:14px;"></i>
    </span>
</span>
