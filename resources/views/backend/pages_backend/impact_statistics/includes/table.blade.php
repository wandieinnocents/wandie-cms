<div class="table-responsive">
    <table class="table cms-table">
        <thead>
            <tr>
                    <th>#</th>
                    <th>Icon</th>
                    <th>Label</th>
                    <th>Value</th>
                    <th>Suffix</th>
                    <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                        <td>{{ $records->firstItem() + $loop->index }}</td>
                        <td>@if ($record->icon)<i data-feather="{{ $record->icon }}" aria-label="{{ $record->icon }}"></i>@endif</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->label, 60) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->value, 60) }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) $record->suffix, 60) }}</td>
                        <td>
                            <span class="badge {{ $record->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $record->is_active ? 'Active' : 'Inactive' }}</span>
                        </td>
                    <td>
                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                            @can('impact-statistic-show')
                                <a href="{{ route('cms.impact_statistics.show', $record->id) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View">
                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                </a>
                            @endcan
                            @include('partials.cms.duplicate_button', ['route' => route('cms.impact_statistics.duplicate', $record->id), 'permission' => 'impact-statistic-create', 'label' => 'impact statistic'])
                            @can('impact-statistic-edit')
                                <a href="{{ route('cms.impact_statistics.edit', $record->id) }}" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0" title="Edit">
                                    <i class="btn-icon-prepend" data-feather="edit"></i>
                                </a>
                            @endcan
                                @can('impact-statistic-edit')
                                    <form action="{{ route('cms.impact_statistics.toggle', $record->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-warning btn-icon me-2 mb-2 mb-md-0" title="{{ $record->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="btn-icon-prepend" data-feather="power"></i>
                                        </button>
                                    </form>
                                @endcan
                            @can('impact-statistic-delete')
                                <form action="{{ route('cms.impact_statistics.destroy', $record->id) }}" method="POST" class="js-swal-confirm">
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
