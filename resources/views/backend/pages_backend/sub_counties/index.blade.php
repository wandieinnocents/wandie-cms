@extends('backend.layouts_backend.master2')

@section('title')
    All Sub County
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Sub county</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @can('sub-county-create')
            <a href="/admin/sub_counties/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Sub County
                </button> </a>
            @endcan
            <a href="/admin/sub_counties"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Sub Counties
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
                                <th style="width:5%">#Id</th>
                                <th style="width:30%">Conty Name</th>
                                <th style="width:30%">Sub County Name</th>
                                <th style="width:35%">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($sub_counties as $sub_county)
                                <tr>
                                    <td>{{ $sub_county->id ?? 'N/A' }}</td>
                                    <td>{{ $sub_county->county->county_name ?? 'N/A' }}</td>
                                    <td>{{ $sub_county->sub_county_name ?? 'N/A' }}</td>
                                    <td>

                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @can('sub-county-show')
                                                <a href="{{ route('sub_counties.show', $sub_county->id) }}">
                                                    <button type="button" class="btn btn-success btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="eye"></i>
                                                    </button>

                                                </a>
                                            @endcan

                                            @can('sub-county-edit')
                                                <a href="{{ route('sub_counties.edit', $sub_county->id) }}"><button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                        
                                                    </button> </a>

                                                   
                                            @endcan

                                            @can('sub-county-delete')
                                                <form action="{{ route('sub_counties.destroy', $sub_county->id) }}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a>
                                                        <button type="submit"
                                                            class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="trash-2"></i>
                                                            
                                                        </button> </a>
                                                </form>
                                            @endcan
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
