@extends('backend.layouts_backend.master2')

@section('title')
    All Brands
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Brands</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('brand-create'))
                <a href="/admin/brands/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Brand
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('brands-inactive'))
                <a href="{{ route('brands.inactive') }}"><button type="button"
                        class="btn btn-danger btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        Inactive Brands
                    </button>
                </a>
            @endif

            @include('backend.pages_backend.menu.partials.brand_navigation')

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
                                <th>Brand Code</th>
                                <th>Image </th>
                                <th>Brand Status</th>
                                <th>Brand Name</th>
                                <th>Use Status</th>
                                <th>Registered On</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($brands as $key => $brand)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $brand->brand_code ?? 'N/A' }}</td>
                                    <td>
                                        <a href="javascript::void(0)">
                                            <img onerror="if (this.src != '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}')
                                               this.src = '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}';"
                                                src="{{ asset($brand->brand_image) }}" alt="preview"
                                                style=" width:50% !important; object-fit:cover; border:2px solid black; border-radius:30px;">
                                        </a>
                                    </td>

                                    <td>
                                        @if ($brand->brand_status == 1)
                                            <span
                                                class="badge bg-success">{{ get_status_message($brand->brand_status) ?? '' }}
                                            </span>
                                        @elseif($brand->brand_status == 2)
                                            <span
                                                class="badge bg-danger">{{ get_status_message($brand->brand_status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif


                                    </td>
                                    <td>{{ $brand->brand_name ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $checkBrandInUse = $brand->products()->exists();
                                        @endphp
                                        @if ($checkBrandInUse)
                                            <span class="badge bg-success">In Use </span>
                                        @else
                                            <span class="badge bg-danger">Not In Use</span>
                                        @endif

                                    </td>
                                    <td>{{ short_date($brand->created_at) ?? 'N/A' }}</td>

                                    <td>{{ get_user_fullname_temporary($brand->created_by) ?? 'N/A' }}</td>

                                    <td>

                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            @if (Auth::user()->can('brand-show'))
                                                <button type="button" class="btn btn-success btn-icon me-2 mb-2 mb-md-0"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#exampleModal{{ $brand->id }}">
                                                    <i class="btn-icon-prepend" data-feather="eye"></i>
                                                </button>
                                            @endif

                                            @if (Auth::user()->can('brand-edit'))
                                                <a href="{{ route('brands.edit', $brand->id) }}">
                                                    <button type="button"
                                                        class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="edit"></i>
                                                    </button>
                                                </a>
                                            @endif


                                            @if (Auth::user()->can('brand-delete'))
                                                @if (!$checkBrandInUse)
                                                    <form action="{{ route('brands.destroy', $brand->id) }}"
                                                        method="post">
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

                                {{-- view  details modal --}}
                                <div class="modal fade " id="exampleModal{{ $brand->id }}" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Brand Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="btn-close"></button>
                                            </div>
                                            <div class="modal-body">


                                                <ul class="list-group">
                                                    <li class="list-group-item"> Brand Image : <br> <a
                                                            href="javascript::void(0)">
                                                            <img onerror="if (this.src != '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}')
                                                  this.src = '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}';"
                                                                src="{{ asset($brand->brand_image) }}" alt="preview"
                                                                style=" width:100% !important; object-fit:cover; border:2px solid black; border-radius:30px;">
                                                        </a></li>

                                                    <li class="list-group-item">Brand code :
                                                        {{ $brand->brand_code ?? '' }} </li>
                                                    <li class="list-group-item">Registered :
                                                        {{ short_date($brand->created_at) ?? '' }} </li>
                                                    <li class="list-group-item">Brand Name : {{ $brand->brand_name ?? '' }}
                                                    </li>
                                                    <li class="list-group-item">Brand Status :
                                                        @if ($brand->brand_status == 1)
                                                            <span
                                                                class="badge bg-success">{{ get_status_message($brand->brand_status) ?? '' }}
                                                            </span>
                                                        @elseif($brand->brand_status == 2)
                                                            <span
                                                                class="badge bg-danger">{{ get_status_message($brand->brand_status) ?? '' }}</span>
                                                        @else
                                                            <span class="badge bg-warning">No Status</span>
                                                        @endif
                                                    </li>

                                                    <li class="list-group-item">Brand Use Status :
                                                        @if ($checkBrandInUse)
                                                            <span class="badge bg-success">In Use </span>
                                                        @else
                                                            <span class="badge bg-danger">Not In Use</span>
                                                        @endif
                                                    </li>


                                                    <li class="list-group-item">Created By :
                                                        {{ get_user_fullname_temporary($brand->created_by) ?? 'N/A' }}</li>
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
