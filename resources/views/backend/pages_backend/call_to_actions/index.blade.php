@extends('backend.layouts_backend.master2')

@php $pageLabel = $for ? \App\Models\CallToAction::PAGES[$for] : null; @endphp

@section('title')
    Call To Action{{ $pageLabel ? ' - '.$pageLabel : '' }}
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-1 mb-md-0">Call To Action</h4>
            @if ($pageLabel)
                <p class="text-muted mb-0">Shown on the <strong>{{ $pageLabel }}</strong> page</p>
            @endif
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @can('call-to-action-create')
                <a href="{{ route('cms.call_to_actions.create', $for ? ['for' => $for] : []) }}" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Call To Action
                </a>
            @endcan
            @canany(['call-to-action-restore', 'call-to-action-force-delete'])
                <a href="{{ route('cms.call_to_actions.trash') }}" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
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
                <form method="GET" action="{{ route('cms.call_to_actions.index') }}" class="row mb-3">
                    <div class="col-md-4 mb-2">
                        <input type="search" name="q" value="{{ $search }}" placeholder="Search" aria-label="Search" class="form-control">
                    </div>
                    <div class="col-md-3 mb-2">
                        <select name="for" class="form-select select_searchable" aria-label="Filter by page">
                            <option value="">All pages</option>
                            @foreach (\App\Models\CallToAction::activePages() as $key => $label)
                                <option value="{{ $key }}" @selected($for === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <select name="status" class="form-select" aria-label="Filter by status">
                            <option value="">All statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                    <div class="col-md-1 mb-2">
                        <a href="{{ route('cms.call_to_actions.index', $for ? ['for' => $for] : []) }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </form>

                @include('backend.pages_backend.call_to_actions.includes.table')

                <div class="mt-3">{{ $records->links() }}</div>
            </div>
        </div>
    </div>
@endsection
