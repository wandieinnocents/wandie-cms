{{-- @extends('layouts.app') --}}
@extends('backend.layouts_backend.master2')

@section('title')
    Edit User
@endsection

@section('content')
    {{-- title --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Edit User</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('user-create'))
                <a href="/admin/users/create">
                    <button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        Add User
                    </button>
                </a>
            @endif

            @if (Auth::user()->can('user-list'))
                <a href="/admin/users"> <button type="button" class="btn btn-success btn-icon-text mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="trash-2"></i>
                        View Users
                    </button>
                </a>
            @endif

        </div>
    </div>

    {{-- end title --}}



    <form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf
    @method('PATCH')
    {{ csrf_field() }}
    <input type="hidden" name="updated_by" value="{{ $logged_in_user_id }}" class="form-control">

    <div class="card">
        <div class="card-body">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">First Name</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name ?? '') }}" placeholder="" class="form-control">

                        @if ($errors->has('first_name'))
                            <div class="alert alert-danger mt-3" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-alert-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                {{ $errors->first('first_name') }}
                            </div>
                        @endif


                    </div>
                </div>


                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">Last Name</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name ?? '') }}" placeholder="" class="form-control">
                        @if ($errors->has('last_name'))
                            {{-- <span class="text-danger text-left">{{ $errors->first('last_name') }}</span> --}}
                            <div class="alert alert-danger mt-3" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-alert-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                {{ $errors->first('last_name') }}
                            </div>
                        @endif


                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">User Name</label>
                        <input type="text" name="username" value="{{ $user->username ?? '' }}" placeholder=""
                            class="form-control">

                        @if ($errors->has('username'))
                            {{-- <span class="text-danger text-left">{{ $errors->first('username') }}</span> --}}
                            <div class="alert alert-danger mt-3" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="feather feather-alert-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                {{ $errors->first('username') }}
                            </div>
                        @endif


                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" placeholder="" class="form-control">
                        @if ($errors->has('phone'))
                            <div class="alert alert-danger mt-3" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                {{ $errors->first('phone') }}
                            </div>
                        @endif


                    </div>
                </div>

                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">Email</label>

                        <input type="text" name="email" value="{{ old('email', $user->email ?? '') }}" placeholder="" class="form-control">
                        @if ($errors->has('email'))
                            {{-- <span class="text-danger text-left">{{ $errors->first('email') }}</span> --}}
                            <div class="alert alert-danger mt-3" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                {{ $errors->first('email') }}
                            </div>
                        @endif

                    </div>
                </div>



                {{-- <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label"> Photo </label>
                        <input type="file" name="photo" id="">

                        @if ($errors->has('photo'))
                            <div class="alert alert-danger" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="feather feather-alert-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                {{ $errors->first('photo') }}
                            </div>
                        @endif

                    </div><br>
                </div> --}}

                {{-- <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">Expiry Date</label>
                        <input type="date" class="form-control" name="expiry_date">

                    </div>
                </div> --}}


                <div class="col">
                    <div class="form-group">
                        <label class="form-label" for="validationCustom01">Staff Position</label>
                        <select name="staff_position_id" class="form-select select_district" id="">
                            <option value=""> -- Select --</option>
                            @foreach ($staff_positions as $key => $position)
                                <option value="{{ $key }}" @selected($key == $user->staff_position_id ?? '')>{{ $key }}
                                    {{ $position ?? '' }} </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- <div class="col">
                    <div class="form-group">
                        <label class="form-label" for="">Security Question</label>
                        <select name="security_question_id" class="form-select select_district" id="">
                            @foreach ($staff_positions as $key => $position)
                                <option value="{{ $key }}">{{ $position ?? '' }} </option>
                            @endforeach
                        </select>
                    </div>
                </div> --}}
                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">Pin</label>
                        <input type="password" name="pin" placeholder="Leave blank to keep current PIN" class="form-control">

                        @if ($errors->has('pin'))
                            <div class="alert alert-danger mt-3" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="12"></line>
                                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                </svg>
                                {{ $errors->first('pin') }}
                            </div>
                        @endif


                    </div>
                </div>




                {{-- user category --}}
                {{-- <div class="col">
                            <div class="form-group">
                                <label for="" class="form-label">User Category</label>
                                <select name="tour_category_id" class="form-select" id="show_customer_fields">
                                    <option value="admin">Administrator </option>
                                    <option value="customer">Customer </option>

                                </select>


                                <br>
                            </div>
                        </div> --}}



                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">Password</label>
                        <input type="password" name="password" placeholder="*********" class="form-control">
                    </div><br>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">Confirm Password</label>

                        <input type="password" name="confirm-password" placeholder="*********" class="form-control">
                    </div><br>
                </div>
                <div class="col">
                    <div class="form-group">
                        <label for="" class="form-label">Role</label>
                        <select name="roles[]" class="form-control" multiple>
    @foreach ($roles as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" @selected(in_array($optionValue, (array) old('roles', $userRole)))>{{ $optionLabel }}</option>
    @endforeach
</select>
                    </div><br>
                </div>

            </div>

            <div class="col">
                <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="edit"></i>
                    Update User
                </button>
            </div>

        </div>
    </div>
    </form>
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
