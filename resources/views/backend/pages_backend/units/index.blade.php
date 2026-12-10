@extends('backend.layouts_backend.master2')

@section('title')
    All Units
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Units</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('unit-create'))
                <a href="/admin/units/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Unit
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('unit-inactive'))
                <a href="/admin/inactive_units"><button type="button" class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        InActive Units
                    </button>
                </a>
            @endif

            @include('backend.pages_backend.menu.partials.units_navigation')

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
                                <th>Unit Name</th>
                                <th>Unit Status</th>
                                <th>Registered On</th>
                                <th>Use Status</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($units as $key => $unit)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $unit->unit_name ?? 'N/A' }}</td>
                                    <td>
                                        @if ($unit->unit_status == 1)
                                            <span
                                                class="badge bg-success">{{ get_status_message($unit->unit_status) ?? '' }}
                                            </span>
                                        @elseif($unit->unit_status == 2)
                                            <span
                                                class="badge bg-danger">{{ get_status_message($unit->unit_status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif

                                    </td>
                                    <td>{{ short_date($unit->created_at) ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $unitInUse = $unit->products()->exists();
                                        @endphp
                                        @if ($unitInUse)
                                            <span class="badge bg-success">In Use </span>
                                        @else
                                            <span class="badge bg-danger">Not In Use</span>
                                        @endif
                                    </td>

                                    <td> {{ get_user_fullname_temporary($unit->created_by) ?? 'N/A' }}</td>

                                    <td>

                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('unit-edit'))
                                                <a href="{{ route('units.edit', $unit->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>

                                                    </button>
                                                </a>
                                            @endif

                                            @if (Auth::user()->can('unit-delete'))
                                                @if (!$unitInUse)
                                                    <form action="{{ route('units.destroy', $unit->id) }}" method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <a>
                                                            <button type="submit"
                                                                class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                                <i class="btn-icon-prepend" data-feather="trash-2"></i>

                                                            </button> </a>
                                                    </form>
                                                @else
                                                    @include('backend.includes_backend.delete_in_use', ['usedBy' => 'products'])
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
