{{-- Shown in place of the Delete button for a record other records still use. Pass $usedBy, e.g. 'products'. --}}
<span class="d-inline-block" tabindex="0" data-bs-toggle="tooltip"
    title="Cannot delete: it is still used by {{ $usedBy ?? 'other records' }}. Move or remove those first.">
    <button type="button" class="btn btn-danger btn-icon me-2 mb-2 mb-md-0" disabled style="pointer-events:none;opacity:.45"
        aria-label="Delete (not available: still used by {{ $usedBy ?? 'other records' }})">
        <i class="btn-icon-prepend" data-feather="trash-2"></i>
    </button>
</span>
