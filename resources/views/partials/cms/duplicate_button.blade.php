{{--
    Row "Duplicate" button for CMS list tables.

    Usage: @include('partials.cms.duplicate_button', ['route' => route('cms.banners.duplicate', $record->id), 'permission' => 'banner-create', 'label' => 'banner'])
    Optional: 'text' replaces the confirmation's explanation.
--}}
@can($permission)
    <form action="{{ $route }}" method="POST" class="js-swal-confirm"
        data-swal-title="Duplicate this {{ $label }}?"
        data-swal-text="{{ $text ?? 'An inactive copy will be created and opened so you can edit it.' }}"
        data-swal-icon="info"
        data-swal-confirm="Yes, duplicate it"
        data-swal-tone="primary">
        @csrf
        <button type="submit" class="btn btn-secondary btn-icon me-2 mb-2 mb-md-0" title="Duplicate" aria-label="Duplicate">
            <i class="btn-icon-prepend" data-feather="copy"></i>
        </button>
    </form>
@endcan
