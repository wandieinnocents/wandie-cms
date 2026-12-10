@extends('backend.layouts_backend.master2')

@section('title')
    All Projects
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Projects</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('project-list'))
                <a href="{{ route('projects.mine') }}"><button type="button"
                        class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                        My Projects
                    </button>
                </a>
                <a href="{{ route('project_tasks.index') }}"><button type="button"
                        class="btn btn-outline-primary btn-icon-text me-2 mb-2 mb-md-0">
                        Project Tasks
                    </button>
                </a>
            @endif
            @if (Auth::user()->can('project-create'))
                <a href="{{ route('projects.create') }}"><button type="button"
                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Project
                    </button>
                </a>
            @endif

        </div>
    </div>

    {{-- end header --}}

    {{-- search form --}}




    <div class="justify-content-center">

        {{-- alert add item --}}
        @if (session('messagesave'))
            {{-- <div class="alert alert-success" > {{ session('message')}} </div> --}}
            <div class="alert alert-success alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
                <i class="mdi mdi-check-all label-icon"></i>
                {{ session('messagesave') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- alert delete item --}}
        @if (session('messagedelete'))
            <div class="alert alert-danger alert-dismissible alert-label-icon label-arrow fade show mb-3" role="alert">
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

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataTableExamplee" class="table">
                        <thead>
                            <tr>
                                <th>#Id</th>
                                <th>Project Name</th>
                                <th>Branch</th>
                                <th>Project Full Amount</th>
                                <th>Amount Paid </th>
                                <th>Project Status</th>
                                <th>Created On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($projects as $key => $project)
                                <tr>
                                    <td>{{ $key + 1 ?? '' }}</td>
                                    <td>
                                        {{ $project->project_name ?? '' }}
                                    </td>
                                    <td>
                                        {{ $project->branch->branch_name ?? '' }}
                                    </td>

                                    <td>
                                        {{ $project->project_full_amount ?? '' }}
                                    </td>

                                    <td>{{ $project->amount_paid ?? '' }}</td>
                                    <td>
                                        {!! get_dynamic_status_badge($project->status) !!}
                                    </td>

                                    <td>
                                        {{ short_date($project->created_at) }}
                                    </td>



                                    <td>
                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('project-show'))
                                                <a href="{{ route('projects.show', $project->id) }}">
                                                    <button type="button"
                                                        class="btn btn-success btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="eye"></i>
                                                    </button>
                                                </a>
                                            @endif

                                            @if (Auth::user()->can('project-edit'))
                                                <a href="{{ route('projects.edit', $project->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                    </button> </a>
                                            @endif

                                            @if (Auth::user()->can('project-delete'))
                                                <form action="{{ route('projects.destroy', $project->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a>
                                                        <button type="submit"
                                                            class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="trash-2"></i>

                                                        </button> </a>
                                                </form>
                                            @endif
                                        </div>

                                        <br>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                <br>
                {{-- paginate --}}
                {{-- <div class="row">
                    <div class="col-md-2"></div>
                    <div class="col-md-8 align-items-center">
                        {{ $projects->links('pagination::bootstrap-4') }}
                    </div>
                    <div class="col-md-2"></div>
                </div> --}}
            </div>
        </div>
    </div>
@endsection


@section('extra_scripts')
    <script>
        // all select2 ids
        $('.search_data,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.7rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');
    </script>

    {{-- search dynamic javascript --}}
    <script>
        $(document).ready(function() {
            function updateForm() {
                var selectedDate = $('#dates').val();
                $('#custom_date_group').hide();
                $('#start_date_group').hide();
                $('#end_date_group').hide();

                if (selectedDate === 'custom_date') {
                    $('#custom_date_group').show();
                } else if (selectedDate === 'custom_date_range') {
                    $('#start_date_group').show();
                    $('#end_date_group').show();
                }
            }

            $('#dates').change(updateForm);
            updateForm(); // Initial call to set the correct fields on page load
        });
    </script>

    {{-- end of dynamic search javascript --}}
@endsection
