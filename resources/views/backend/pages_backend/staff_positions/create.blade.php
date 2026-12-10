@extends('backend.layouts_backend.master2')

@section('title')
    Add Staff Position
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Add Staff Position</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            @if (Auth::user()->can('staff-position-list'))
                <a href="{{ route('staff_positions.index') }}"><button type="button"
                        class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        View Staff Positions
                    </button>
                </a>
            @endif

        </div>
    </div>
    <hr>

    {{-- end header --}}




    <div class="row">
        <div class="col-md-3">

        </div>
        <div class="col-md-6">

            <div class="card" style="margin-top:60px;">
                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">

                    <form action="{{ route('staff_positions.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf


                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group ">
                                    <label for="" class="form-label required"> Staff Position</label>
                                    <input type="text" name="name" placeholder="Enter staff position"
                                        class="form-control">

                                </div><br>

                                {{--  validation --}}
                                @if ($errors->has('name'))
                                    <div class="alert alert-danger" role="alert">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="feather feather-alert-circle">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12"></line>
                                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                        </svg>
                                        {{ $errors->first('name') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="" class="form-label"> Status </label>
                            <select name="status" id="" class="form-select select_district">
                                <option value=""> -- Select --</option>
                                <option value="1" selected> Active </option>
                                <option value="2"> In Active </option>
                            </select>

                        </div><br>



                        {{-- <button type="submit" class="btn btn-primary">Add Permission</button> --}}
                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Save
                        </button>

                    </form>
                </div>

            </div>

        </div>
        <div class="col-md-3">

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
