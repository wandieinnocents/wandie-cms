<div class="table-responsive">
    <table class="table cms-table">
        <thead>
            <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Image</th>
                    <th>Placement</th>
                    <th>Starts At</th>
                    <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                        <td>{{ $records->firstItem() + $loop->index }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->title, 60) }}</td>
                        <td>@if ($record->image)
                <img src="{{ $record->image }}" alt="" style="height:44px;width:44px;object-fit:cover;border-radius:4px;">
            @endif</td>
                        <td><span class="badge bg-secondary">{{ $record->placement->name ?? '' }}</span></td>
                        <td>{{ optional($record->starts_at)->format('d M Y H:i') }}</td>
                        <td>
                            <span class="badge {{ $record->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                            @can('slider-show')
                                <a href="{{ route('cms.sliders.show', $record->id) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View">
                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                </a>
                            @endcan
                            @include('partials.cms.duplicate_button', ['route' => route('cms.sliders.duplicate', $record->id), 'permission' => 'slider-create', 'label' => 'slider'])
                            @can('slider-edit')
                                <a href="{{ route('cms.sliders.edit', $record->id) }}" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit">
                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                </a>
                            @endcan
                                @can('slider-edit')
                                    <form action="{{ route('cms.sliders.toggle', $record->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-warning btn-icon me-2 mb-2 mb-md-0" title="{{ $record->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="btn-icon-prepend" data-feather="power"></i>
                                        </button>
                                    </form>
                                @endcan
                            @can('slider-delete')
                                <form action="{{ route('cms.sliders.destroy', $record->id) }}" method="POST" class="js-swal-confirm">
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
                    <td colspan="7" class="text-center text-muted py-4">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
