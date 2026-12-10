@extends('backend.layouts_backend.master2')

@section('title')
    Edit Permission
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Edit Permission</h4>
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
                @if (count($errors) > 0)
                    <div class="alert alert-danger">
                        <strong>Opps!</strong> Something went wrong, please check below errors.<br><br>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">

                    {!! Form::model($permission, ['route' => ['permissions.update', $permission->id], 'method' => 'PATCH']) !!}
                    <div class="form-group">
                        <label for="" class="form-label"> Name</label>
                        <br> {!! Form::text('name', null, ['placeholder' => '', 'class' => 'form-control']) !!}
                        <br>
                    </div>

                    <div class="form-group">
                        <label for="" class="form-label">Description</label>
                        {{-- {!! Form::textarea('description', null, ['placeholder' => '', 'class' => 'form-control']) !!} --}}
                        <textarea class="form-control" name="description" id=""
                         rows="3">{{ $permission->description }}</textarea>
                    </div><br>

                    {{-- <button type="submit" class="btn btn-primary">Edit Permission</button> --}}
                    <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="edit"></i>
                        Update
                    </button>


                    {!! Form::close() !!}
                </div>

            </div>

        </div>
        <div class="col-md-3">

        </div>
    </div>
@endsection
