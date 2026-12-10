{{--
    Generic "quick add" modal shell, paired with public/assets/backend_assets/js/quick-add-modal.js.
    Required props: $id (modal id), $title, $include (view to render inside the form).
    Optional props: $formId (default "{$id}-form"), $errorsId (default "{$id}-errors"),
    $includeData (array passed to $include), $submitLabel (default "Save"), $dialogClass.
--}}
@php
    $formId = $formId ?? ($id . '-form');
    $errorsId = $errorsId ?? ($id . '-errors');
@endphp
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable {{ $dialogClass ?? '' }}">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $id }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="{{ $errorsId }}" class="alert alert-danger d-none" role="alert"></div>
                <form id="{{ $formId }}" enctype="multipart/form-data">
                    @csrf
                    @include($include, $includeData ?? [])
                    <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        {{ $submitLabel ?? 'Save' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
