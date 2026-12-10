@extends('backend.layouts_backend.master2')

@section('title')
    Project Staff Payment Budgets
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Staff Payment Budgets &mdash; {{ $project->project_name }}</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="{{ route('projects.show', $project->id) }}">
                <button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="arrow-left"></i>
                    Back to Project
                </button>
            </a>
        </div>
    </div>
    <hr>

    @if (session('messagesave'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('messagesave') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('messageupdate'))
        <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
            {{ session('messageupdate') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('messagedelete'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            {{ session('messagedelete') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @include('backend.pages_backend.projects.sections.project_staff_payment_budget_allocations')
@endsection

@section('extra_scripts')
    <script>
        // .select_searchable is already auto-initialized globally (including inside modals) by master2's layout script.
        $('.searchable,.add_more_select_ids').select2({ width: '100%' });
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');

        if (typeof feather !== 'undefined') { feather.replace(); }
    </script>
@endsection
