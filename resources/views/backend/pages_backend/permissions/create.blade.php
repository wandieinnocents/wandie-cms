@extends('backend.layouts_backend.master2')

@section('title')
    Add Permission
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Add Permission</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            <a href="/permissions/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Permission
                </button> </a>
            <a href="/permissions"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Permissions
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

                    {!! Form::open(['route' => 'permissions.store', 'method' => 'POST']) !!}
                    <div class="form-group">
                        <label for="" class="form-label"> Name</label>
                        {!! Form::text('name', null, ['placeholder' => '', 'class' => 'form-control']) !!}

                    </div><br>

                    {{-- validation --}}
                    @if ($errors->has('name'))
                        {{-- <span class="text-danger text-left">{{ $errors->first('name') }}</span> --}}
                        <div class="alert alert-danger" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                            {{ $errors->first('name') }}
                        </div>

                    @endif
                  
                    <div class="form-group">
                        <label for="" class="form-label">Description</label>
                        {{-- {!! Form::text('description', null, ['placeholder' => '', 'class' => 'form-control']) !!} --}}
                        <textarea class="form-control" name="description" id=""
                         rows="3"></textarea>
                    </div>
                    {{-- validation --}}
                    @if ($errors->has('description'))
                        <span class="text-danger text-left">{{ $errors->first('description') }}</span>
                    @endif


                    <br>
                    {{-- <button type="submit" class="btn btn-primary">Add Permission</button> --}}
                    <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Save Permission
                    </button>

                    {!! Form::close() !!}
                </div>

            </div>

        </div>
        <div class="col-md-3">

        </div>
    </div>
@endsection
