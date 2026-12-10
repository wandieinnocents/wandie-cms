<div class="table-responsive">
    <table class="table cms-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Content</th>
                <th>Meta Title</th>
                <th>Indexing</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    <td>{{ $records->firstItem() + $loop->index }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($record->targetLabel(), 50) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit((string) $record->meta_title, 50) }}</td>
                    <td>{{ $record->robots ? str_replace('-', ', ', $record->robots) : 'Default' }}</td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                            @can('seo-show')
                                <a href="{{ route('cms.seo.show', $record->id) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View"><i class="btn-icon-prepend" data-feather="eye"></i></a>
                            @endcan
                            @include('partials.cms.duplicate_button', ['route' => route('cms.seo.duplicate', $record->id), 'permission' => 'seo-create', 'label' => 'SEO record', 'text' => 'The Add form will open filled in from this record so you can choose another page for it. Nothing is saved until you press Save.'])
                            @can('seo-edit')
                                <a href="{{ route('cms.seo.edit', $record->id) }}" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit"><i class="btn-icon-prepend" data-feather="edit"></i></a>
                            @endcan
                            @can('seo-delete')
                                <form action="{{ route('cms.seo.destroy', $record->id) }}" method="POST" class="js-swal-confirm">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-icon me-2 mb-2 mb-md-0" title="Move to trash"><i class="btn-icon-prepend" data-feather="trash-2"></i></button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
