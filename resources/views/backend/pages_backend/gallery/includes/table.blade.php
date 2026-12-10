<div class="table-responsive">
    <table class="table cms-table">
        <thead>
            <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Caption</th>
                    <th>Album</th>
                    <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                        <td>{{ $records->firstItem() + $loop->index }}</td>
                        <td>@if ($record->cover_image)
                <img src="{{ $record->cover_image }}" alt="" style="height:56px;width:76px;object-fit:cover;border-radius:6px;">
            @endif</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->title, 60) }}</td>
                        <td>
                            @if ($record->galleryCategory)
                                {{ \Illuminate\Support\Str::limit((string) $record->galleryCategory->name, 60) }}
                            @else
                                <span class="text-muted">None</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $record->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                            @can('gallery-show')
                                <a href="{{ route('cms.gallery.show', $record->id) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View">
                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                </a>
                            @endcan
                            @include('partials.cms.duplicate_button', ['route' => route('cms.gallery.duplicate', $record->id), 'permission' => 'gallery-create', 'label' => 'photo', 'text' => 'An inactive copy of the photo will be created and opened so you can edit it.'])
                            @can('gallery-edit')
                                <a href="{{ route('cms.gallery.edit', $record->id) }}" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit">
                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                </a>
                            @endcan
                                @can('gallery-edit')
                                    <form action="{{ route('cms.gallery.toggle', $record->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-warning btn-icon me-2 mb-2 mb-md-0" title="{{ $record->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="btn-icon-prepend" data-feather="power"></i>
                                        </button>
                                    </form>
                                @endcan
                            @can('gallery-delete')
                                <form action="{{ route('cms.gallery.destroy', $record->id) }}" method="POST" class="js-swal-confirm">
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
                    <td colspan="6" class="text-center text-muted py-4">No photos found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
