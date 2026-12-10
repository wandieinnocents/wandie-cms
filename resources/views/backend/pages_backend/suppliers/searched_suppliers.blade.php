@extends('backend.layouts_backend.master2')

@section('title')
    Searched Suppliers
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Suppliers Found ({{ $searched_suppliers_count ?? 0 }})</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @can('supplier-create')
            <a href="/admin/suppliers/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Supplier
                </button> </a>
            @endcan
            <a href="/admin/suppliers"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Suppliers
                </button> </a>

        </div>
    </div>

    {{-- end header --}}

    {{-- search form --}}
    <div class="card filter-panel mb-3">
        <div class="card-body">
            <div class="row d-flex justify-content-center">
                <div class="col-12 col-md-2"></div>
                <div class="col-12 col-md-10 align-items-center mx-auto">
                    <form method="post" action="{{ route('suppliers.search') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md">
                                <div class="form-group ">
                                    <label>Select Period
                                    </label>
                                    <select class="form-control form-select search_data" name="dates" id="dates">
                                        <option value="">-- Select --</option>
                                        <option value="today">Today</option>
                                        <option value="yesterday">Yesterday</option>
                                        <option value="custom_date">Custom Date</option>
                                        <option value="custom_date_range">Date Range</option>
                                    </select>

                                </div>
                            </div>

                            <div class="col-md" id="custom_date_group" style="display: none;">
                                <div class="form-group">
                                    <label>Custom Date</label>
                                    <div class="input-group">
                                        <input type="date" name="custom_date" id="custom_date" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md" id="start_date_group" style="display: none;">
                                <div class="form-group">
                                    <label>Start Date</label>
                                    <div class="input-group">
                                        <input type="date" name="start_date" id="start_date" class="form-control">
                                        <span class="input-group-addon"><i class="icon-calender"></i></span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md" id="end_date_group" style="display: none;">
                                <div class="form-group">
                                    <label>End Date</label>
                                    <div class="input-group">
                                        <input type="date" name="end_date" id="end_date" class="form-control">
                                        <span class="input-group-addon"><i class="icon-calender"></i></span>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md">
                                <div class="form-group">
                                    <label> Supplier Name </label>
                                    <div class="input-group">
                                        <input type="text" name="supplier_name" id="user"
                                            placeholder="Search Supplier Name" class="form-control">
                                    </div>
                                </div>
                            </div>



                            <div class="col-md">
                                <div class="form-group">
                                    <label></label><br>

                                    <div class="input-group">
                                        <button type="submit" class="btn btn-success"><i class="fa fa-paper-plane"></i>
                                            Search
                                        </button>
                                    </div>

                                </div>
                            </div>

                        </div>

                    </form>
                </div>
            </div>

            <div class="row text-center">
                <div class="col-md">
                    <div class="row">
                        <div class="col col-md text-center">
                            <p>{{ $searched_data_string ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </div>



        </div>

    </div><br>
    {{-- end search form --}}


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
                                <th>Supplier Name</th>
                                <th>Supplier Code</th>
                                <th>Image </th>
                                <th>Status</th>
                                <th>Registered On</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($searched_suppliers as $key => $supplier)
                                <tr>
                                    <td>{{ $key + 1 ?? 'N/A' }}</td>
                                    <td>{{ $supplier->supplier_name ?? 'N/A' }}</td>
                                    <td>{{ $supplier->supplier_code ?? 'N/A' }}</td>
                                    <td>
                                        <a href="javascript::void(0)">
                                            <img onerror="if (this.src != '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}')
                                               this.src = '{{ asset('assets/backend_assets/assets/images/nodata/missing.png') }}';"
                                                src="{{ asset($supplier->supplier_image) }}" alt="preview"
                                                style=" width:50% !important; object-fit:cover; border:2px solid black; border-radius:30px;">
                                        </a>
                                    </td>
                                    <td>
                                        @if ($supplier->supplier_status == 1)
                                            <span
                                                class="badge bg-success">{{ get_status_message($supplier->supplier_status) ?? '' }}
                                            </span>
                                        @elseif($supplier->supplier_status == 2)
                                            <span
                                                class="badge bg-danger">{{ get_status_message($supplier->supplier_status) ?? '' }}</span>
                                        @else
                                            <span class="badge bg-warning">No Status</span>
                                        @endif

                                    </td>
                                    <td>{{ short_date($supplier->created_at) ?? 'N/A' }}</td>
                                    <td>{{ get_user_fullname_temporary($supplier->created_by) ?? 'N/A' }}</td>

                                    <td>
                                        <div class="d-flex align-items-center flex-wrap text-nowrap">
                                            {{-- @can('county-show') --}}

                                            <button type="button" class="btn btn-success btn-icon me-2 mb-2 mb-md-0"
                                                data-bs-toggle="modal" data-bs-target="#exampleModal{{ $supplier->id }}">
                                                <i class="btn-icon-prepend" data-feather="eye"></i>
                                            </button>

                                            {{-- @endcan --}}

                                            {{-- @can('county-edit') --}}
                                            <a href="{{ route('suppliers.edit', $supplier->id) }}">
                                                <button type="button" class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                    <i class="btn-icon-prepend" data-feather="edit"></i>

                                                </button> </a>


                                            {{-- @endcan --}}

                                            {{-- @can('county-delete') --}}
                                            <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <a>
                                                    <button type="submit"
                                                        class="btn btn-danger btn-icon me-2 mb-2 mb-md-0">
                                                        <i class="btn-icon-prepend" data-feather="trash-2"></i>

                                                    </button> </a>
                                            </form>
                                            {{-- @endcan --}}
                                        </div>

                                        <br>
                                    </td>

                                </tr>

                                {{-- view  details modal --}}
                                <div class="modal fade " id="exampleModal{{ $supplier->id }}" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Supplier Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="btn-close"></button>
                                            </div>
                                            <div class="modal-body">


                                                <ul class="list-group">
                                                    <li class="list-group-item">Supplier code :
                                                        {{ $supplier->supplier_code ?? '' }} </li>
                                                    <li class="list-group-item">Registered :
                                                        {{ short_date($supplier->created_at) ?? '' }} </li>
                                                    <li class="list-group-item">Supplier Name :
                                                        {{ $supplier->supplier_name ?? '' }} </li>
                                                    <li class="list-group-item">Status :
                                                        @if ($supplier->supplier_status == 1)
                                                            <span
                                                                class="badge bg-success">{{ get_status_message($supplier->supplier_status) ?? '' }}
                                                            </span>
                                                        @elseif($supplier->supplier_status == 2)
                                                            <span
                                                                class="badge bg-danger">{{ get_status_message($supplier->supplier_status) ?? '' }}</span>
                                                        @else
                                                            <span class="badge bg-warning">No Status</span>
                                                        @endif
                                                    </li>
                                                    <li class="list-group-item">Supplier Email :
                                                        {{ $supplier->supplier_email ?? '' }} </li>
                                                    <li class="list-group-item">Supplier Phone :
                                                        {{ $supplier->supplier_phone ?? '' }} </li>
                                                    <li class="list-group-item">Supplier Address :
                                                        {{ $supplier->supplier_address ?? '' }} </li>
                                                    <li class="list-group-item">Supplier City :
                                                        {{ $supplier->supplier_city ?? '' }} </li>

                                                    <li class="list-group-item">Supplier Country :
                                                        {{ get_country_name($supplier->supplier_country) ?? '' }} </li>
                                                    <li class="list-group-item">Organization :
                                                        {{ $supplier->supplier_organization ?? '' }} </li>
                                                    <li class="list-group-item">Website :
                                                        {{ $supplier->supplier_website_url ?? '' }} </li>
                                                    <li class="list-group-item">Description :
                                                        {{ $supplier->supplier_description ?? '' }} </li>


                                                    <li class="list-group-item">Created By :
                                                        {{ get_user_fullname_temporary($supplier->created_by) ?? '' }}</li>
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

                    {{-- paginate --}}
                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8 align-items-center">
                            {{ $searched_suppliers->appends(Request::except('page'))->links() }}

                        </div>
                        <div class="col-md-2"></div>
                    </div>
                </div>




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
