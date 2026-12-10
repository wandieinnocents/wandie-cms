@extends('backend.layouts_backend.master2')

@section('title')
    Add Role
@endsection
@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> All Roles</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('role-create'))
                <a href="/admin/roles/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Add Role
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('role-list'))
                <a href="/admin/roles"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Roles
                    </button>
                </a>
            @endif
        </div>
    </div>

    {{-- end header --}}
    <div class="row">

        <div class="row">

            <div class="col-lg-12 col-xl-12 stretch-card">
                <div class="card">
                    <div class="card-body">


                        <div class="white-box">
                            <form method="POST" action="{{ route('roles.update', $role->id) }}">
    @csrf
    @method('PATCH')
                            <input type="hidden" name="updated_by" value="{{ $logged_in_user_id }}" class="form-control">

                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <label for=""> Role name </label>
                                        <input type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control compulsory">
                                        {{-- <input type="text" name="name" value="{{ old('name', $role->name) }}" placeholder="Name" class="form-control"> --}}



                                    </div>
                                    @if ($errors->has('name'))
                                        <div class="alert alert-danger mt-3" role="alert">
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



                                <div class="col-xs-12 col-sm-12 col-md-12" style="margin-top:20px;">
                                    <!--<div class="form-group">-->
                                    <h4 class="box-title">Assign permissions to role </h4>
                                    <hr>
                                    @if ($errors->has('permission'))
                                        {{-- <span class="text-danger text-left">{{ $errors->first('permission') }}</span> --}}
                                        <div class="alert alert-danger mt-3" role="alert">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="feather feather-alert-circle">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                            </svg>
                                            {{ $errors->first('permission') }}
                                        </div>
                                    @endif
                                    <div class="table-responsive">
                                        <table class="table color-table success-table table-sm">

                                            @foreach ($categories as $category)
                                                <thead>
                                                    <tr style="background-color: #0a2563; ">
                                                        {{-- <th># {{ __('roles.assign') }}</th> --}}
                                                        <th style="color:white;">{{ $category->name }}</th>
                                                    </tr>
                                                </thead>
                                                @php
                                                    $permissions = \App\Models\PermissionCategory::find($category->id)
                                                        ->permissions;
                                                @endphp
                                                <tbody>
                                                    <tr>
                                                        {{-- <td>
    
                                            <ul class="list-group">
                                                <li class="list-group-item list-group-item-success"><input type="checkbox" id="" class="viewing{{$category->id}}"> {{ __('roles.viewing') }} </li>
                                                <li class="list-group-item list-group-item-success"><input type="checkbox" id="" class="creating{{$category->id}}"> {{ __('roles.creating') }} </li>
                                                <li class="list-group-item list-group-item-info"><input type="checkbox" id="" class="editing{{$category->id}}"> {{ __('roles.editing') }}</li>
                                                <li class="list-group-item list-group-item-danger"><input type="checkbox" id="" class="deleting{{$category->id}}"> {{ __('roles.deleting') }}</li>
                                                <li class="list-group-item list-group-item-warning"><input type="checkbox" id="" class="othering{{$category->id}}"> {{ __('roles.other') }}</li>
                                            </ul>
                                        </td> --}}
                                                        <td>
                                                            @foreach ($permissions->chunk(3) as $permission)
                                                                <div class="row" style="margin-top:8px;">
                                                                    @foreach ($permission as $item)
                                                                        <div class="col-sm-4">

                                                                            {{-- <input type="checkbox" name="permission[]" value="{{ $item->id }}" class="permission{{ $category->id }}"> --}}
                                                                            <label><input type="checkbox" name="permission[]" value="{{ $item->id }}" class="name" @checked(in_array($item->id, $rolePermissions) ? true : false)>

                                                                                {{ $item->description }} <br>

                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @endforeach
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            @endforeach
                                        </table>
                                    </div>
                                    <!--</div>-->
                                </div>
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <hr>
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        {{-- {{ Form::button(__('Submit'), ['type' => 'submit', 'class' => 'btn btn-success waves-effect waves-light m-r-10']) }} --}}
                                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                                            Update
                                        </button>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
