@extends('backend.layouts_backend.master2')

@section('title')
    InActive Branches
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> InActive Branches</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <a href="/admin/branches"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    All Branches
                </button> </a>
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
                                <th>Branch Code</th>
                                <th>Branch Status</th>
                                <th>Branch Name</th>
                                <th>Branch Address</th>
                                <th>Use Status</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($branches as $key => $branch)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $branch->branch_code ?? 'N/A' }}</td>
                                    <td>

                                        @if ($branch->branch_status == 1)
                                            <span
                                                class="badge bg-success">{{ get_status_message($branch->branch_status) ?? '' }}
                                            </span>
                                        @elseif($branch->branch_status == 1)
                                            <span
                                                class="badge bg-danger">{{ get_status_message($branch->branch_status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif


                                    </td>
                                    <td>{{ $branch->branch_name ?? 'N/A' }}</td>
                                    <td>{{ $branch->branch_address ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $checkBranchInUse =
                                                $branch->products()->exists() ||
                                                $branch->product_stock_reconciliations()->exists();
                                        @endphp

                                        @if ($checkBranchInUse)
                                            <span class="badge bg-success">In Use </span>
                                        @else
                                            <span class="badge bg-danger">Not In Use</span>
                                        @endif
                                    </td>

                                    <td>{{ $users_array[$branch->created_by]->first_name ?? '' }} {{ $users_array[$branch->created_by]->last_name ?? '' }}</td>
                                    <td>

                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            {{--                                                <a href="{{ route('branches.show', $branch->id) }}"> --}}
                                            <button type="button" class="btn btn-success btn-icon me-2 mb-2 mb-md-0"
                                                data-bs-toggle="modal" data-bs-target="#exampleModal{{ $branch->id }}">
                                                <i class="btn-icon-prepend" data-feather="eye"></i>
                                            </button>
                                            {{--                                                </a> --}}

                                            {{-- <a href="{{ route('branches.edit', $branch->id) }}">
                                                <button type="button" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                    <i class="btn-icon-prepend" data-feather="edit"></i>

                                                </button> </a> --}}

                                            @can('branch-delete')
                                            {{-- delete --}}
                                            @if (!$checkBranchInUse)
                                                <form action="{{ route('branches.force_delete_branch', $branch->id) }}"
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

                                            {{-- restore --}}
                                            <form action="{{ route('branches.restore_inactive_branch', $branch->id) }}"
                                                method="post">
                                                @csrf
                                                @method('PATCH')
                                                <a>
                                                    <button type="submit" class="btn btn-info btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="arrow-left"></i>

                                                    </button> </a>
                                            </form>
                                            @endcan


                                        </div>

                                        <br>
                                    </td>

                                </tr>

                                {{-- view  details modal --}}
                                <div class="modal fade " id="exampleModal{{ $branch->id }}" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Branch Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="btn-close"></button>
                                            </div>
                                            <div class="modal-body">


                                                <ul class="list-group">
                                                    <li class="list-group-item">Branch code :
                                                        {{ $branch->branch_code ?? '' }} </li>
                                                    <li class="list-group-item">Name : {{ $branch->branch_name ?? '' }}
                                                    </li>

                                                    <li class="list-group-item">Status :
                                                        {{ get_status_message($branch->branch_status) ?? '' }}
                                                    </li>
                                                    <li class="list-group-item">Address :
                                                        {{ $branch->branch_address ?? '' }}</li>

                                                    <li class="list-group-item">Registered On :
                                                        {{ long_date($branch->created_at) ?? '' }}</li>

                                                    <li class="list-group-item">Created By : {{ $user->name ?? '' }}</li>
                                                </ul>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                                {{--                                                <button type="button" class="btn btn-primary">Save changes</button> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--   end of view modal --}}
                            @endforeach

                        </tbody>
                    </table>
                </div>




            </div>
        </div>
    </div>
@endsection
