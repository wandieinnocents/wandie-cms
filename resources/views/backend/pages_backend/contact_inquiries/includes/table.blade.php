<div class="table-responsive">
    <table class="table cms-table">
        <thead>
            <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                        <td>{{ $records->firstItem() + $loop->index }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->name, 60) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->email, 60) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->subject, 60) }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', (string) $record->status)) }}</span></td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                            @can('contact-inquiry-show')
                                <a href="{{ route('cms.contact_inquiries.show', $record->id) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View">
                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                </a>
                            @endcan
                            @can('contact-inquiry-edit')
                                <a href="{{ route('cms.contact_inquiries.edit', $record->id) }}" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit">
                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                </a>
                            @endcan
                            @can('contact-inquiry-delete')
                                <form action="{{ route('cms.contact_inquiries.destroy', $record->id) }}" method="POST" class="js-swal-confirm">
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
                    <td colspan="6" class="text-center text-muted py-4">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
