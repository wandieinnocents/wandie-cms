@extends('backend.layouts_backend.master2')

@section('title')
    Add County
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Add County</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            <a href="/admin/counties/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add County
                </button> </a>
            <a href="/admin/counties"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Counties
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

                    <form action="{{ route('counties.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="" class="form-label"> District </label>
                            <select name="district_id" id="" class="form-select select_district">
                                <option value=""> -- Select --</option>
                                @foreach($districts as $key => $district)
                                <option value="{{ $district->id }}"> {{ $district->name }}</option>
                                @endforeach
                                
                            </select> 
    
                        </div><br>
                       

                            @if ($errors->has('district_id'))
                            <div class="alert alert-danger" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                                {{ $errors->first('district_id') }}
                            </div>
    
                        @endif

                    <div class="form-group">
                        <label for="" class="form-label"> County Name</label>
                        <input type="text" name="county_name" class="form-control">

                    </div><br>

                    @if ($errors->has('county_name'))
                        <div class="alert alert-danger" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            {{ $errors->first('county_name') }}
                        </div>

                    @endif
                 


                    <br>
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

