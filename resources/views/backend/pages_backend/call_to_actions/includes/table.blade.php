@php $keep = $for ? ['for' => $for] : []; @endphp
<div class="table-responsive">
    <table class="table cms-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Background</th>
                <th>Title</th>
                <th>Page</th>
                <th>Buttons</th>
                <th>Order</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    <td>{{ $records->firstItem() + $loop->index }}</td>
                    <td>
                        @if ($record->background_image)
                            <img src="{{ $record->background_image }}" alt="" style="height:44px;width:70px;object-fit:cover;border-radius:4px;">
                        @else
                            <span class="text-muted small">Default</span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ \Illuminate\Support\Str::limit($record->title, 50) }}</strong>
                        @if ($record->subtitle)<br><small class="text-muted">{{ \Illuminate\Support\Str::limit($record->subtitle, 60) }}</small>@endif
                    </td>
                    <td><span class="badge bg-secondary">{{ $record->page_label }}</span></td>
                    <td class="small">
                        {{ collect([$record->button1_text, $record->button2_text])->filter()->implode(' · ') ?: '-' }}
                    </td>
                    <td>{{ $record->sort_order }}</td>
                    <td><span class="badge {{ $record->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                            @can('call-to-action-show')
                                <a href="{{ route('cms.call_to_actions.show', [$record->id] + $keep) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View">
                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                </a>
                            @endcan
                            @can('call-to-action-create')
                                <form action="{{ route('cms.call_to_actions.duplicate', $record->id) }}" method="POST" class="js-swal-confirm"
                                    data-swal-title="Duplicate this call to action?"
                                    data-swal-text="An inactive copy will be created and opened so you can edit it."
                                    data-swal-icon="info"
                                    data-swal-confirm="Yes, duplicate it"
                                    data-swal-tone="primary">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-icon me-2 mb-2 mb-md-0" title="Duplicate" aria-label="Duplicate">
                                        <i class="btn-icon-prepend" data-feather="copy"></i>
                                    </button>
                                </form>
                            @endcan
                            @can('call-to-action-edit')
                                <a href="{{ route('cms.call_to_actions.edit', [$record->id] + $keep) }}" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit">
                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                </a>
                                <form action="{{ route('cms.call_to_actions.toggle', $record->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-warning btn-icon me-2 mb-2 mb-md-0" title="{{ $record->is_active ? 'Deactivate' : 'Activate' }}">
                                        <i class="btn-icon-prepend" data-feather="power"></i>
                                    </button>
                                </form>
                            @endcan
                            @can('call-to-action-delete')
                                <form action="{{ route('cms.call_to_actions.destroy', [$record->id] + $keep) }}" method="POST" class="js-swal-confirm">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-icon me-2 mb-2 mb-md-0" title="Move to trash">
                                        <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">No calls to action yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
