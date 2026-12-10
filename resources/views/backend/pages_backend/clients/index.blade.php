@extends('backend.layouts_backend.master2')

@section('title')
    All Clients
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Clients ({{ $clients_count ?? '0' }})</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('client-create'))
                <a href="/admin/clients/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Client
                    </button>
                </a>
            @endif


        </div>
    </div>

    {{-- end header --}}

    {{-- search form --}}
    @if (Auth::user()->can('search-clients-records'))
        <div class="card filter-panel mb-3">
            <div class="card-body">
                <div class="row d-flex justify-content-center">
                    <div class="col-12 col-md-2"></div>
                    <div class="col-12 col-md-10 align-items-center mx-auto">
                        <form method="post" action="{{ route('clients.search') }}">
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
                                        <label> Client Name </label>
                                        <div class="input-group">
                                            <input type="text" name="client_name" id="user"
                                                placeholder="Search Client Name" class="form-control">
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
                                <p>Showing records of all clients registered 🚀</p>
                            </div>
                        </div>
                    </div>
                </div>



            </div>

        </div><br>
    @endif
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

        {{-- all clients --}}
        @if (!empty($clients))
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>#Id</th>
                                    <th>Type</th>
                                    <th>Client Name</th>
                                    <th>Client Phone</th>
                                    <th>Image </th>
                                    <th>Status</th>
                                    <th>Registered On</th>
                                    <th>Created By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($clients as $key => $client)
                                    <tr>
                                        <td>{{ $key + 1 ?? '' }}</td>
                                        <td>{{ $client->type_label }}</td>
                                        <td>{{ $client->display_name }}</td>
                                        <td>{{ $client->phone ?? '' }}</td>
                                        <td>
                                            @if ($client->client_photo)
                                                <a href="javascript::void(0)">
                                                    <img src="{{ asset($client->client_photo) }}" alt="preview"
                                                        style=" width:50% !important; object-fit:cover; border:2px solid black; border-radius:30px;">
                                                </a>
                                            @endif
                                        </td>

                                        <td>
                                            {{ get_status_message($client->client_status) ?? '' }}
                                        </td>

                                        <td>{{ short_date($client->created_at) ?? '' }}</td>
                                        <td>  {{ get_user_fullname_temporary($client->created_by) ?? '' }}</td>
                                        <td>

                                            <div class="d-flex align-items-center flex-wrap text-nowrap">
                                                @if (Auth::user()->can('client-show'))
                                                    <a href="{{ route('clients.show', $client->id) }}"><button
                                                            type="button"
                                                            class="btn btn-success btn-icon me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="eye"></i>
                                                        </button></a>
                                                @endif

                                                @if (Auth::user()->can('client-edit'))
                                                    <a href="{{ route('clients.edit', $client->id) }}">
                                                        <button type="button"
                                                            class="btn btn-primary btn-icon me-2 mb-2 mb-md-0">
                                                            <i class="btn-icon-prepend" data-feather="edit"></i>
                                                        </button> </a>
                                                @endif

                                                @if (Auth::user()->can('client-delete'))
                                                    <form action="{{ route('clients.destroy', $client->id) }}"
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

                                    {{-- view  details modal --}}
                                    <div class="modal fade " id="exampleModal{{ $client->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Client Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="btn-close"></button>
                                                </div>
                                                <div class="modal-body">


                                                    <ul class="list-group">
                                                        <li class="list-group-item">Supplier code :
                                                            {{ $client->client_code ?? '' }} </li>
                                                        <li class="list-group-item">Registered :
                                                            {{ short_date($client->created_at) ?? '' }} </li>
                                                        <li class="list-group-item">First Name :
                                                            {{ $client->first_name ?? '' }} </li>
                                                        <li class="list-group-item">Last Name :
                                                            {{ $client->last_name ?? '' }} </li>
                                                        <li class="list-group-item">Other Names :
                                                            {{ $client->other_names ?? '' }} </li>
                                                        <li class="list-group-item">Age : {{ $client->age ?? '' }} </li>
                                                        <li class="list-group-item">Email : {{ $client->email ?? '' }}
                                                        </li>
                                                        <li class="list-group-item">Profession :
                                                            {{ $client->profession ?? '' }} </li>
                                                        <li class="list-group-item">Phone : {{ $client->phone ?? '' }}
                                                        </li>
                                                        <li class="list-group-item">Type :
                                                            {{ $client->type_label }} </li>
                                                        <li class="list-group-item">Organization :
                                                            {{ $client->organization ?? '' }} </li>
                                                        <li class="list-group-item">TIN :
                                                            {{ $client->tin ?? '' }} </li>
                                                        <li class="list-group-item">Business Registration Number :
                                                            {{ $client->business_registration_number ?? '' }} </li>
                                                        <li class="list-group-item">Country :
                                                            {{ get_country_name($client->country_id) ?? '' }} </li>
                                                        <li class="list-group-item">Address : {{ $client->address ?? '' }}
                                                        </li>
                                                        <li class="list-group-item">Status :
                                                            {{ get_status_message($client->client_status) ?? '' }}
                                                        </li>
                                                        <li class="list-group-item">Website : {{ $client->website ?? '' }}
                                                        </li>
                                                        <li class="list-group-item">Created By :
                                                            {{ get_user_fullname_temporary($client->created_by) ?? '' }}</li>
                                                        <li class="list-group-item">Description :
                                                            {{ $client->description ?? '' }} </li>


                                                        @if ($client->client_photo)
                                                            <li class="list-group-item"> Client Image : <br> <a
                                                                    href="javascript::void(0)">
                                                                    <img src="{{ asset($client->client_photo) }}"
                                                                        alt="preview"
                                                                        style=" width:100% !important; object-fit:cover; border:2px solid black; border-radius:30px;">
                                                                </a></li>
                                                        @endif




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
                    </div> <br>
                    {{-- paginate --}}
                    <div class="row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8 align-items-center">
                            {{ $clients->links('pagination::bootstrap-4') }}
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                </div>
            </div>
        @endif
        {{-- end all clients records --}}


        {{-- all clients --}}


    </div>
@endsection

@section('extra_scripts')
    <script>
        // all select2 ids
        $('.search_data,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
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
