@extends('backend.layouts_backend.master2')

@section('title')
   Edit Parish
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Edit Parish</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            <a href="/admin/parishes/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                   Edit Parish
                </button> </a>
            <a href="/admin/parishes"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Parishes
                </button> </a>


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

                    <form action="{{ route('parishes.update',$parish->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <label for="" class="form-label"> Sub County Name </label>
                            <select name="sub_county_id" id="" class="form-select select_district">
                                @foreach($sub_counties as $key => $sub_county)
                                <option value="{{ $sub_county->id }}" @selected($sub_county->id == $parish->sub_county_id)> {{ $sub_county->sub_county_name }}</option>
                                @endforeach
                                
                            </select>
    
                        </div><br>

                        @if ($errors->has('sub_county_id'))
                        {{-- <span class="text-danger text-left">{{ $errors->first('name') }}</span> --}}
                        <div class="alert alert-danger" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            {{ $errors->first('sub_county_id') }}
                        </div>
                        @endif

                    <div class="form-group">
                        <label for="" class="form-label"> Parish Name</label>
                        <input type="text" name="parish_name" class="form-control" value="{{ $parish->parish_name ?? '' }}">

                    </div><br>

                    {{-- validation --}}
                    @if ($errors->has('parish_name'))
                        {{-- <span class="text-danger text-left">{{ $errors->first('name') }}</span> --}}
                        <div class="alert alert-danger" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            {{ $errors->first('parish_name') }}
                        </div>

                    @endif
                 


                    <br>
                    {{-- <button type="submit" class="btn btn-primary">Add Permission</button> --}}
                    <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Update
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

