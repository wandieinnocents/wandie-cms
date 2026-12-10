@extends('backend.layouts_backend.master2')

@section('title')
    Quotations
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1 mb-md-0">Quotations</h4>
            <p class="text-muted mb-0">Quotation requests sent from the website</p>
        </div>
    </div>

    @include('partials.cms.alerts')

    <ul class="nav nav-pills mb-3 flex-wrap gap-1">
        <li class="nav-item"><a class="nav-link {{ $status === '' ? 'active' : '' }}" href="{{ route('quotations.index', array_filter(['q' => $search])) }}">All <span class="badge bg-light text-dark ms-1">{{ $counts->sum() }}</span></a></li>
        @foreach (\App\Models\Quotation::STATUSES as $key => $label)
            <li class="nav-item"><a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('quotations.index', array_filter(['status' => $key, 'q' => $search])) }}">{{ $label }} <span class="badge bg-light text-dark ms-1">{{ $counts[$key] ?? 0 }}</span></a></li>
        @endforeach
    </ul>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('quotations.index') }}" class="row mb-3">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="col-md-8 mb-2">
                    <input type="search" name="q" value="{{ $search }}" placeholder="Search by number, name, company, phone or request" aria-label="Search" class="form-control">
                </div>
                <div class="col-md-2 mb-2"><button type="submit" class="btn btn-primary w-100">Search</button></div>
                <div class="col-md-2 mb-2"><a href="{{ route('quotations.index') }}" class="btn btn-secondary w-100">Clear</a></div>
            </form>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Quotation</th>
                            <th>Customer</th>
                            <th>Request</th>
                            <th>Location</th>
                            <th>Budget</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $quotation)
                            <tr>
                                <td><strong>{{ $quotation->quotation_number }}</strong><br><small class="text-muted">{{ $quotation->created_at->format('d M Y, H:i') }}</small></td>
                                <td style="white-space:normal;">{{ $quotation->name }}@if ($quotation->company)<br><small class="text-muted">{{ $quotation->company }}</small>@endif<br><small class="text-muted">{{ $quotation->phone }}</small></td>
                                <td style="white-space:normal;">{{ $quotation->request_type }}</td>
                                <td>{{ $quotation->location }}</td>
                                <td>{{ $quotation->budget }}</td>
                                <td><span class="badge {{ \App\Models\Quotation::STATUS_BADGES[$quotation->status] ?? 'bg-secondary' }}">{{ $quotation->status_label }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center flex-wrap text-nowrap">
                                        @can('quotation-show')
                                            <a href="{{ route('quotations.show', $quotation) }}" class="btn btn-success btn-icon me-2 mb-2 mb-md-0" title="View request" aria-label="View request"><i class="btn-icon-prepend" data-feather="eye"></i></a>
                                        @endcan
                                        @can('quotation-delete')
                                            <form action="{{ route('quotations.destroy', $quotation) }}" method="POST" class="js-swal-confirm">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-icon mb-2 mb-md-0" title="Move to trash" aria-label="Move to trash"><i class="btn-icon-prepend" data-feather="trash-2"></i></button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">No quotation requests{{ $status || $search ? ' match this search' : ' yet' }}.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $records->links() }}</div>
        </div>
    </div>
@endsection
