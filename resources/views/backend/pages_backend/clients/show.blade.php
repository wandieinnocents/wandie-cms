@extends('backend.layouts_backend.master2')

@section('title')
    Client Details
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Client Details</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            <a href="/admin/clients/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Clients
                </button> </a>
            <a href="/admin/clients"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Clients
                </button> </a>

        </div>
    </div>

    {{-- end header --}}

    <div class="justify-content-center">

        <div class="card">

            <div class="card-body">

                {{-- client bio data --}}
                <div class="row">
                    <div class="col-12 col-md">

                        <ul class="list-group">
                            @if ($client->client_photo)
                                <li class="list-group-item"> Client Image : <br> <a href="javascript::void(0)">
                                        <img src="{{ asset($client->client_photo) }}" alt="preview"
                                            style=" width:100% !important; object-fit:cover; border:2px solid black; border-radius:30px;">
                                    </a></li>
                            @endif

                            <li class="list-group-item">Client code :
                                {{ $client->client_code ?? '' }} </li>
                            <li class="list-group-item">Registered :
                                {{ short_date($client->created_at) ?? '' }} </li>
                            <li class="list-group-item">First Name :
                                {{ $client->first_name ?? '' }} </li>
                            <li class="list-group-item">Last Name : {{ $client->last_name ?? '' }}
                            </li>
                            <li class="list-group-item">Other Names :
                                {{ $client->other_names ?? '' }} </li>
                        </ul>
                    </div>
                    <div class="col-12 col-md">
                        <ul class="list-group">

                            <li class="list-group-item">Age : {{ $client->age ?? '' }} </li>
                            <li class="list-group-item">Email : {{ $client->email ?? '' }} </li>
                            <li class="list-group-item">Profession :
                                {{ $client->profession ?? '' }} </li>
                            <li class="list-group-item">Phone : {{ $client->phone ?? '' }} </li>
                            <li class="list-group-item">Type : {{ $client->type_label }} </li>
                            <li class="list-group-item">Organization :
                                {{ $client->organization ?? '' }} </li>
                            <li class="list-group-item">TIN : {{ $client->tin ?? '' }} </li>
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
                            {{ get_user_fullname_temporary($client->created_by) ?? '' }}
                            </li>

                            <li class="list-group-item">Updated By :
                                {{ get_user_fullname_temporary($client->updated_by) ?? '' }}                            
                                </li>
                            </li>
                            <li class="list-group-item">Description :
                                {{ $client->description ?? '' }} </li>
                        </ul>
                    </div>
                </div>


            </div>
        </div>

    </div>
@endsection
