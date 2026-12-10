<div class="table-responsive">
    <table class="table cms-table">
        <thead>
            <tr>
                    <th>#</th>
                    <th>Icon</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Image</th>
                    <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                        <td>{{ $records->firstItem() + $loop->index }}</td>
                        <td>@if ($record->icon)<i data-feather="{{ $record->icon }}" aria-label="{{ $record->icon }}"></i>@endif</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->name, 60) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->slug, 60) }}</td>
                        <td>@if ($record->image)<img src="{{ $record->image }}" alt="" style="height:44px;width:44px;object-fit:cover;border-radius:4px;">@endif</td>
                        <td>
                            <span class="badge {{ $record->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                            @can('team-member-category-show')
                                <a href="{{ route('cms.team_member_categories.show', $record->id) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View">
                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                </a>
                            @endcan
                            @can('team-member-category-create')
                                <form action="{{ route('cms.team_member_categories.duplicate', $record->id) }}" method="POST" class="js-swal-confirm"
                                    data-swal-title="Duplicate this team member category?"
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
                            @can('team-member-category-edit')
                                <a href="{{ route('cms.team_member_categories.edit', $record->id) }}" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit">
                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                </a>
                            @endcan
                                @can('team-member-category-edit')
                                    <form action="{{ route('cms.team_member_categories.toggle', $record->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-warning btn-icon me-2 mb-2 mb-md-0" title="{{ $record->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="btn-icon-prepend" data-feather="power"></i>
                                        </button>
                                    </form>
                                @endcan
                            @can('team-member-category-delete')
                                <form action="{{ route('cms.team_member_categories.destroy', $record->id) }}" method="POST" class="js-swal-confirm">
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
