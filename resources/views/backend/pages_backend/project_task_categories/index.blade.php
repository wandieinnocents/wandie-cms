@extends('backend.layouts_backend.master2')

@section('title')
    All Project Task Categories
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Project Task Categories</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('project-task-category-create'))
                <a href="{{ route('project_task_categories.create') }}"><button type="button"
                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Task Category
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('project-task-category-list'))
                <a href="{{ route('project_task_categories.index') }}"><button type="button"
                        class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Task Categories
                    </button>
                </a>
            @endif

        </div>
    </div>

    {{-- end header --}}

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
                    <table id="dataTableExample" class="table">
                        <thead>
                            <tr>
                                <th>#Id</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Use Status</th>
                                <th>Created By</th>
                                <th>Updated By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($project_task_categories as $key => $project_task_category)
                                <tr>
                                    <td>{{ $key + 1 ?? '' }}</td>
                                    <td>{{ $project_task_category->project_task_category_name ?? '' }}</td>
                                    <td>
                                        {!! get_status_message_badge($project_task_category->status) ?? '' !!}
                                    </td>
                                    <td>
                                        @php
                                            $projectTaskCategoryInUse = $project_task_category
                                                ->project_tasks()
                                                ->exists();
                                        @endphp
                                        @if ($projectTaskCategoryInUse)
                                            <span class="badge bg-success">In Use
                                            </span>
                                        @else
                                            <span class="badge bg-danger">Not In Use</span>
                                        @endif
                                    </td>

                                    <td>{{ $users_array[$project_task_category->created_by]['first_name'] ?? '' }}
                                        {{ $users_array[$project_task_category->created_by]['last_name'] ?? '' }}</td>
                                    <td>{{ $users_array[$project_task_category->updated_by]['first_name'] ?? '' }}
                                        {{ $users_array[$project_task_category->updated_by]['last_name'] ?? '' }}</td>

                                    <td>
                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('project-task-category-edit'))
                                                <a
                                                    href="{{ route('project_task_categories.edit', $project_task_category->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                    </button>
                                                </a>
                                            @endif

                                            @if (Auth::user()->can('project-task-category-delete'))
                                                @if (!$projectTaskCategoryInUse)
                                                    <form
                                                        action="{{ route('project_task_categories.destroy', $project_task_category->id) }}"
                                                        method="post"
                                                        class="delete-prompt-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a>
                                                            <button type="submit"
                                                                class="btn btn-danger btn-icon me-2 mb-2 mb-md-0 delete-prompt-btn-class">
                                                                <i class="btn-icon-prepend" data-feather="trash-2"></i>

                                                            </button> </a>
                                                    </form>
                                                @else
                                                    @include('backend.includes_backend.delete_in_use', ['usedBy' => 'project tasks'])
                                                @endif
                                            @endif

                                        </div>

                                        <br>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>




            </div>
        </div>
    </div>
@endsection
