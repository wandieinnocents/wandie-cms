@extends('backend.layouts_backend.master2')

@section('title')
    Call To Action Trash
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Call To Action Trash</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('call-to-action-list')
                <a href="{{ route('cms.call_to_actions.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Calls To Action
                </a>
            @endcan
        </div>
    </div>

    @include('partials.cms.alerts')

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table cms-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Page</th>
                            <th>Deleted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr>
                                <td>{{ $records->firstItem() + $loop->index }}</td>
                                <td>{{ \Illuminate\Support\Str::limit((string) $record->title, 60) }}</td>
                                <td>{{ $record->page_label }}</td>
                                <td>{{ optional($record->deleted_at)->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap text-nowrap">
                                        @can('call-to-action-restore')
                                            <form action="{{ route('cms.call_to_actions.restore', $record->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success btn-sm me-2 mb-2 mb-md-0">Restore</button>
                                            </form>
                                        @endcan
                                        @can('call-to-action-force-delete')
                                            <form action="{{ route('cms.call_to_actions.force-delete', $record->id) }}" method="POST" class="js-swal-confirm">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm mb-2 mb-md-0">Delete permanently</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Trash is empty.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $records->links() }}</div>
        </div>
    </div>
@endsection
