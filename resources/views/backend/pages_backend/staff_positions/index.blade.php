@extends('backend.layouts_backend.master2')

@section('title')
    All Staff Positions
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Staff Positions</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('staff-position-create'))
                <a href="{{ route('staff_positions.create') }}"><button type="button"
                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Staff Position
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
                                <th>Position</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Updated By</th>
                                <th>Registered On</th>

                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($staff_positions as $key => $staff_position)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $staff_position->name ?? 'N/A' }}</td>

                                    <td>
                                        @if ($staff_position->status == 1)
                                            <span
                                                class="badge bg-success">{{ get_status_message($staff_position->status) ?? '' }}
                                            </span>
                                        @elseif($staff_position->status == 2)
                                            <span
                                                class="badge bg-danger">{{ get_status_message($staff_position->status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $users_array[$staff_position->created_by]->first_name ?? '' }}
                                        {{ $users_array[$staff_position->created_by]->last_name ?? '' }}
                                    </td>
                                    <td>
                                        {{ $users_array[$staff_position->updated_by]->first_name ?? '' }}
                                        {{ $users_array[$staff_position->updated_by]->last_name ?? '' }}
                                    </td>
                                    <td>{{ short_date_time($staff_position->created_at) ?? 'N/A' }}</td>

                                    <td>
                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('staff-position-edit'))
                                                <a href="{{ route('staff_positions.edit', $staff_position->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                    </button> </a>
                                            @endif

                                            @if (Auth::user()->can('staff-position-delete'))
                                                <form action="{{ route('staff_positions.destroy', $staff_position->id) }}"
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




            </div>
        </div>
    </div>
@endsection
