@extends('backend.layouts_backend.master2')

@section('title')
    Edit Client
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Edit Client</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('client-create'))
                <a href="/admin/clients/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Client
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('client-list'))
                <a href="/admin/clients"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Clients
                    </button>
                </a>
            @endif


        </div>
    </div>
    <hr>

    {{-- end header --}}




    <div class="row">

        <div class="col-md-12">

            <div class="card" style="margin-top:60px;">
                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">

                    <form action="{{ route('clients.update', $client->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="created_by" value="{{ $client->created_by ?? '' }}">

                        @include('backend.pages_backend.clients.includes.form_fields', [
                            'client' => $client,
                            'countries' => $countries,
                        ])

                        {{-- <button type="submit" class="btn btn-primary">Add Permission</button> --}}
                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Update
                        </button>

                    </form>
                </div>

            </div>

        </div>

    </div>
@endsection




@section('extra_scripts')
    {{-- handline select2  --}}
    <script>
        // all select2 ids
        $('.select_district,.add_more_select_ids').select2({
            width: '100%',
        });

        // make select2 better display in input fields //avoid overlap
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');
    </script>
@endsection
