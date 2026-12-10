{{-- @extends('layouts.app') --}}
@extends('backend.layouts_backend.master2')

@section('title')
    Add User
@endsection

@section('extra_styles')
@endsection
@section('content')
    {{-- title --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Add User</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('user-list'))
                <a href="/admin/users">
                    <button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Users
                    </button>
                </a>
            @endif

            {{-- <a href="javascript::void(0)"> <button type="button" class="btn btn-danger btn-icon-text mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="trash-2"></i>
                    Trashed
                </button></a> --}}

        </div>
    </div>

    {{-- end title --}}






    {{-- ADD USER FORM --}}

    <form method="POST" action="{{ route('users.store') }}">
    @csrf
    <input type="hidden" name="created_by" value="{{ $logged_in_user_id }}" class="form-control">

    <div class="card">
        <div class="card-body">
            <div class="row">

                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <div class="col">
                        <div class="form-group">
                            <label for="" class="form-label">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name', null) }}" placeholder="" class="form-control">
                            @if ($errors->has('first_name'))
                                {{-- <span class="text-danger text-left">{{ $errors->first('first_name') }}</span> --}}
                                <div class="alert alert-danger mt-3" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle">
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
                            <input type="text" name="last_name" value="{{ old('last_name', null) }}" placeholder="" class="form-control">
                            @if ($errors->has('last_name'))
                                {{-- <span class="text-danger text-left">{{ $errors->first('last_name') }}</span> --}}
                                <div class="alert alert-danger mt-3" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle">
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
                            <input type="text" name="username" value="{{ old('username', null) }}" placeholder="" class="form-control">
                            @if ($errors->has('username'))
                                <div class="alert alert-danger mt-3" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle">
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
                            <input type="text" name="phone" value="{{ old('phone', null) }}" placeholder="" class="form-control">
                            @if ($errors->has('phone'))
                                <div class="alert alert-danger mt-3" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="feather feather-alert-circle">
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

                            <input type="text" name="email" value="{{ old('email', null) }}" placeholder="" class="form-control">
                            @if ($errors->has('email'))
                                {{-- <span class="text-danger text-left">{{ $errors->first('email') }}</span> --}}
                                <div class="alert alert-danger mt-3" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="feather feather-alert-circle">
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
                            <select name="staff_position_id" class="form-select select_district"
                                id="show_customer_fields">
                                <option value=""> -- Select --</option>
                                @foreach ($staff_positions as $key => $position)
                                    <option value="{{ $key }}">{{ $position ?? '' }} </option>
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
                            <input type="password" name="pin" placeholder="" class="form-control">

                            @if ($errors->has('pin'))
                                <div class="alert alert-danger mt-3" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="feather feather-alert-circle">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                    </svg>
                                    {{ $errors->first('pin') }}
                                </div>
                            @endif

                        </div>
                    </div>

                    <div class="col">
                        <div class="form-group">

                            <label for="" class="form-label">Password</label>

                            <input type="password" name="password" placeholder="" class="form-control">
                            @if ($errors->has('password'))
                                {{-- <span class="text-danger text-left">{{ $errors->first('password') }}</span> --}}
                                <div class="alert alert-danger mt-3" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="feather feather-alert-circle">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                    </svg>
                                    {{ $errors->first('password') }}
                                </div>
                            @endif
                            <br>
                        </div>
                    </div>

                    <div class="col">
                        <div class="form-group">

                            <label for="" class="form-label">Confirm Password</label>
                            <input type="password" name="confirm-password" placeholder="" class="form-control">

                            <br>
                        </div>
                    </div>

                    <div class="col">
                        <div class="form-group">

                            <label for="" class="form-label">Role</label>

                            <select name="roles[]" class="form-control" multiple>
    @foreach ($roles as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" @selected(in_array($optionValue, (array) old('roles', [])))>{{ $optionLabel }}</option>
    @endforeach
</select>
                            @if ($errors->has('roles'))
                                {{-- <span class="text-danger text-left">{{ $errors->first('roles') }}</span> --}}
                                <div class="alert alert-danger mt-3" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="feather feather-alert-circle">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="12" y1="8" x2="12" y2="12"></line>
                                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                    </svg>
                                    {{ $errors->first('roles') }}
                                </div>
                            @endif
                            <br>
                        </div>
                    </div>






                </div>


                {{-- user category --}}
                {{-- <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <label for="" class="form-label">User Category</label>

                                <select name=""   class="form-select user_category" id="show_customer_fields">
                                    <option value="select">-- Select -- </option>
                                    <option value="admin">Administrator </option>
                                    <option value="customer">Customer </option>
                                </select>
                            </div>
                        </div> --}}


                {{-- end of additional customer fields --}}



                <div class="col-xs-12 col-sm-12 col-md-12">
                    {{-- <button type="submit" class="btn btn-primary">Add User</button> --}}
                    <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                        Save User
                    </button>
                </div>

                </form>
            </div>
        </div>
    </div>


    {{-- END OF ADD USER FORM --}}
@endsection

@section('extra_scripts')
    {{-- page scripts --}}


    {{-- additinoal input customer  --}}
    <script>
        $(document).ready(function() {
            // Listen for change event on the select element
            $('#show_customer_fields').change(function() {
                // Check the selected value
                if ($(this).val() === 'customer') {
                    // If Option 2 is selected, display the input field
                    $('#customer_fields').show();
                } else {
                    // If any other option is selected, hide the input field
                    $('#customer_fields').hide();
                }
            });
        });
    </script>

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
