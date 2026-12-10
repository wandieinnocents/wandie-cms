{{-- Open / Download buttons for a resource file. Expects $record. --}}
@if ($record->file)
    <div class="d-inline-flex align-items-center flex-wrap text-nowrap">
        <a href="{{ $record->file }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary btn-icon-text me-2 mb-1" title="Open in a new tab">
            <i class="btn-icon-prepend" data-feather="external-link"></i>
            Open
        </a>
        @can('resource-show')
            <a href="{{ route('cms.resources.download', $record->id) }}" class="btn btn-sm btn-outline-success btn-icon-text me-2 mb-1" title="Download">
                <i class="btn-icon-prepend" data-feather="download"></i>
                Download
            </a>
        @endcan
    </div>
@endif
