@extends('backend.layouts_backend.master2')

@section('title')
    Volunteer Applications
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Volunteer Applications</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @canany(['volunteer-application-restore', 'volunteer-application-force-delete'])
                <a href="{{ route('cms.volunteer_applications.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="trash"></i>
                    Trash
                </a>
            @endcanany
        </div>
    </div>

    <div class="justify-content-center">
        @include('partials.cms.alerts')

        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('cms.volunteer_applications.index') }}" class="row mb-3">
                    <div class="col-md-5 mb-2">
                        <input type="search" name="q" value="{{ $search }}" placeholder="Search" aria-label="Search" class="form-control">
                    </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-select" aria-label="Filter by status">
                        <option value="">All statuses</option>
                        <option value="new" @selected(request('status') === 'new')>New</option>
                        <option value="reviewing" @selected(request('status') === 'reviewing')>Reviewing</option>
                        <option value="accepted" @selected(request('status') === 'accepted')>Accepted</option>
                        <option value="declined" @selected(request('status') === 'declined')>Declined</option>
                    </select>
                </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                    <div class="col-md-2 mb-2">
                        <a href="{{ route('cms.volunteer_applications.index') }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </form>

                @include('backend.pages_backend.volunteer_applications.includes.table')

                <div class="mt-3">{{ $records->links() }}</div>
            </div>
        </div>
    </div>
@endsection
