@extends('backend.layouts_backend.master2')

@section('title')
    Impact Statistics Trash
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Impact Statistics Trash</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('impact-statistic-list')
                <a href="{{ route('cms.impact_statistics.index') }}" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Impact Statistics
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
                            <th>Record</th>
                            <th>Deleted</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr>
                                <td>{{ $records->firstItem() + $loop->index }}</td>
                                <td>{{ \Illuminate\Support\Str::limit((string) ($record->label ?? ('#'.$record->id)), 60) }}</td>
                                <td>{{ optional($record->deleted_at)->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap text-nowrap">
                                        @can('impact-statistic-restore')
                                            <form action="{{ route('cms.impact_statistics.restore', $record->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success btn-sm me-2 mb-2 mb-md-0">Restore</button>
                                            </form>
                                        @endcan
                                        @can('impact-statistic-force-delete')
                                            <form action="{{ route('cms.impact_statistics.force-delete', $record->id) }}" method="POST" class="js-swal-confirm">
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
                                <td colspan="4" class="text-center text-muted py-4">Trash is empty.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $records->links() }}</div>
        </div>
    </div>
@endsection
