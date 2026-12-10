@extends('backend.layouts_backend.master2')

@section('title')
    All Project Categories
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Project Categories</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('project-category-create'))
                <a href="{{ route('project_categories.create') }}"><button type="button"
                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Project Category
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('project-category-list'))
                <a href="{{ route('project_categories.index') }}"><button type="button"
                        class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Project Categories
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
                            @foreach ($project_categories as $key => $project_category)
                                <tr>
                                    <td>{{ $key + 1 ?? '' }}</td>
                                    <td>{{ $project_category->name ?? '' }}</td>
                                    <td>
                                        @if ($project_category->status == 1)
                                            <span
                                                class="badge bg-success">{{ get_status_message($project_category->status) ?? '' }}
                                            </span>
                                        @elseif($project_category->status == 2)
                                            <span
                                                class="badge bg-danger">{{ get_status_message($project_category->status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $projectCategoryInUse = $project_category->projects()->withoutTrashed()->exists();
                                        @endphp
                                        @if ($projectCategoryInUse)
                                            <span class="badge bg-success">In Use
                                            </span>
                                        @else
                                            <span class="badge bg-danger">Not In Use</span>
                                        @endif
                                    </td>
                                    <td>{{ $users[$project_category->created_by] ?? '' }}</td>
                                    <td>{{ $users[$project_category->updated_by] ?? '' }}</td>

                                    <td>
                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('project-category-edit'))
                                                <a href="{{ route('project_categories.edit', $project_category->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                    </button>
                                                </a>
                                            @endif

                                            @if (Auth::user()->can('project-category-delete'))
                                                @if (!$projectCategoryInUse)
                                                    <form
                                                        action="{{ route('project_categories.destroy', $project_category->id) }}"
                                                        method="post"
                                                        style="display:inline;"
                                                        class="delete-prompt-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                            class="btn btn-danger btn-icon me-2 mb-2 mb-md-0 delete-prompt-btn-class">
                                                            <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                        </button>
                                                    </form>
                                                  
                                                @else
                                                    @include('backend.includes_backend.delete_in_use', ['usedBy' => 'projects'])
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
