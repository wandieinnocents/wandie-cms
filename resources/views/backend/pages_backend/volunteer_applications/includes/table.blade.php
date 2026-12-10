<div class="table-responsive">
    <table class="table cms-table">
        <thead>
            <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Area Of Interest</th>
                    <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                        <td>{{ $records->firstItem() + $loop->index }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->full_name, 60) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->email, 60) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->phone, 60) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->area_of_interest, 60) }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', (string) $record->status)) }}</span></td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                            @can('volunteer-application-show')
                                <a href="{{ route('cms.volunteer_applications.show', $record->id) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View">
                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                </a>
                            @endcan
                            @can('volunteer-application-edit')
                                <a href="{{ route('cms.volunteer_applications.edit', $record->id) }}" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit">
                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                </a>
                            @endcan
                            @can('volunteer-application-delete')
                                <form action="{{ route('cms.volunteer_applications.destroy', $record->id) }}" method="POST" class="js-swal-confirm">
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
