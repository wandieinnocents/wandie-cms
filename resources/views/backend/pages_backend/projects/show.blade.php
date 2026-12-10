@extends('backend.layouts_backend.master2')

@section('title')
    Project Details
@endsection

@section('extra_styles')
    <style>
        .chart-container {
            width: 100%;
            max-width: 600px;
            margin: 40px auto;
        }

        .nav-card {
            border: none;
            border-top: 4px solid transparent;
            border-radius: 14px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
            box-shadow: 0 1px 3px rgba(15, 26, 40, 0.08);
        }
        .nav-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(15, 26, 40, 0.12);
        }
        .nav-card .nav-card-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.65rem;
        }
        .nav-card .nav-card-label {
            font-weight: 600;
            color: #243448;
            font-size: 0.92rem;
        }
        .nav-card.accent-blue { background: #f3f8ff; border-top-color: #1a4f7a; }
        .nav-card.accent-blue .nav-card-icon { background: #dcebff; color: #1a4f7a; }
        .nav-card.accent-green { background: #f2faf5; border-top-color: #1d6b45; }
        .nav-card.accent-green .nav-card-icon { background: #d8f0e2; color: #1d6b45; }
        .nav-card.accent-teal { background: #f0fbfa; border-top-color: #0d7a72; }
        .nav-card.accent-teal .nav-card-icon { background: #d3f2ef; color: #0d7a72; }
        .nav-card.accent-purple { background: #f8f5fd; border-top-color: #6c3fb5; }
        .nav-card.accent-purple .nav-card-icon { background: #e6dbf8; color: #6c3fb5; }
        .nav-card.accent-orange { background: #fef8f2; border-top-color: #b5590f; }
        .nav-card.accent-orange .nav-card-icon { background: #fbe3cc; color: #b5590f; }
    </style>
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Project Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('project-list'))
                <a href="{{ route('projects.create') }}">
                    <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        Add Project
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('project-list'))
                <a href="{{ route('projects.index') }}">
                    <button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        All Projects
                    </button>
                </a>
            @endif

        </div>
    </div>
    <hr>

    {{-- end header --}}

    <div class="card">
        <div class="card-body" style="padding-top:30px;padding-bottom:30px;">
            {{-- alert add item --}}
            @if (session('messagesave'))
                {{-- <div class="alert alert-success" > {{ session('message')}} </div> --}}
                <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show mb-3"
                    role="alert">
                    <i class="mdi mdi-check-all label-icon"></i>
                    {{ session('messagesave') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- alert delete item --}}
            @if (session('messagedelete'))
                <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3"
                    role="alert">
                    <i class="mdi mdi-block-helper label-icon"></i>
                    {{ session('messagedelete') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                {{-- <div class="alert alert-danger" > {{ session('messagedelete')}} </div> --}}
            @endif

            {{-- alert update item --}}
            @if (session('messageupdate'))
                <div class="alert alert-info alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                    <i class="mdi mdi-check-all label-icon"></i>
                    {{ session('messageupdate') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- project details --}}
            @include('backend.pages_backend.projects.sections.project_details')
            {{-- end of project details --}}

            {{-- project navigation cards --}}
            <h6 class="text-muted mt-4 mb-2">Go to</h6>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                @if (Auth::user()->can('project-task-list'))
                    <div class="col">
                        <a href="{{ route('project_tasks.index', ['project_id' => $project->id]) }}" class="text-decoration-none">
                            <div class="card nav-card accent-blue text-center h-100">
                                <div class="card-body">
                                    <div class="nav-card-icon"><i data-feather="check-square"></i></div>
                                    <div class="nav-card-label">Tasks</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif

                @if (Auth::user()->can('project-expense-list'))
                    <div class="col">
                        <a href="{{ route('project_expenses.index', ['project_id' => $project->id]) }}" class="text-decoration-none">
                            <div class="card nav-card accent-green text-center h-100">
                                <div class="card-body">
                                    <div class="nav-card-icon"><i data-feather="dollar-sign"></i></div>
                                    <div class="nav-card-label">Expenses</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif

                @if (Auth::user()->can('project-payment-deposit-list'))
                    <div class="col">
                        <a href="{{ route('project_payment_deposits.index', ['project_id' => $project->id]) }}" class="text-decoration-none">
                            <div class="card nav-card accent-teal text-center h-100">
                                <div class="card-body">
                                    <div class="nav-card-icon"><i data-feather="credit-card"></i></div>
                                    <div class="nav-card-label">Payment Deposits</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif

                @if (Auth::user()->can('project-staff-payment-budget-list'))
                    <div class="col">
                        <a href="{{ route('project_staff_payment_budgets.index', ['project_id' => $project->id]) }}" class="text-decoration-none">
                            <div class="card nav-card accent-purple text-center h-100">
                                <div class="card-body">
                                    <div class="nav-card-icon"><i data-feather="pie-chart"></i></div>
                                    <div class="nav-card-label">Staff Budgets</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif

                @if (Auth::user()->can('project-staff-payment-list'))
                    <div class="col">
                        <a href="{{ route('project_staff_payments.index', ['project_id' => $project->id]) }}" class="text-decoration-none">
                            <div class="card nav-card accent-orange text-center h-100">
                                <div class="card-body">
                                    <div class="nav-card-icon"><i data-feather="users"></i></div>
                                    <div class="nav-card-label">Staff Payments</div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif
            </div>
            {{-- end of project navigation cards --}}

        </div>
    </div>
@endsection

@section('extra_scripts')
    {{-- handline select2  --}}
    <script>
        // all select2 ids
        $('.searchable,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');

        if (typeof feather !== 'undefined') { feather.replace(); }
    </script>


@endsection
