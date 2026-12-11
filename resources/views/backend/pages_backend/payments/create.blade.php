@extends('backend.layouts_backend.master2')

@section('title')
    Add Payment
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Add Payment</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">

            <a href="/admin/payments/create"><button type="button" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                    Add Payment
                </button> </a>
            <a href="/admin/payments"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                    <i class="btn-icon-prepend" data-feather="eye"></i>
                    View Payments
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

                    <form action="{{ route('payments.store') }}" method="POST">

                        @csrf

                        @if (session('error') || $errors->any())
                            <div class="alert alert-danger">
                                @if (session('error'))
                                    <div>{{ session('error') }}</div>
                                @endif
                                @foreach ($errors->all() as $message)
                                    <div>{{ $message }}</div>
                                @endforeach
                            </div>
                        @endif


                            <div class="row">
                                <div class="col-12 col-md">
                                    <div class="form-group">
                                        <label for="name">Full Name</label>
                                        <input type="text" name="name" class="form-control" id="name"
                                            placeholder="" value="{{ old('name') }}" required>
                                    </div>
                                </div>
                            </div> <br>




                            <div class="row">
                                <div class="col-12 col-md">
                                    <div class="form-group">
                                        <label for="fieldLabel">Amount</label>
                                        <input type="number" name="amount" class="form-control" id="fieldLabel"
                                            placeholder="" value="{{ old('amount') }}" required>
                                    </div>
                                </div>
                            </div> <br>

                            <div class="row">
                                <div class="col-12 col-md">
                                    <div class="form-group">
                                        <label for="fieldLabel">Email</label>
                                        <input type="text" name="email" class="form-control" id="fieldLabel"
                                            placeholder="" value="{{ old('email') }}">
                                    </div>
                                </div>
                            </div><br>

                            <div class="row">
                                <div class="col-12 col-md">
                                    <div class="form-group">
                                        <label for="fieldLabel">Phone</label>
                                        <input type="text" name="phone" class="form-control" id="fieldLabel"
                                            placeholder="" value="{{ old('phone') }}">
                                    </div>
                                </div>
                            </div><br>

                            <div class="col-12 col-md">
                                <div class="form-group">
                                        <label for="" class="form-label"> Payment Type </label>
                                        <select name="payment_type" id="" class="form-select select_district">
                                            <option value=""> -- Select -- </option>
                                                <option value="1">Mobile Money</option>
                                                <option value="2">Credit Card</option>
                                        </select>


                                </div>
                            </div><br>

                            <div class="row">
                                <div class="form-group">
                                    <label for="" class="form-label">Message</label>
                                    <textarea class="form-control" name="customer_message" id="" rows="3"></textarea>
                                </div>
                            </div> <br>



                        <div class="row">

                            <div class="col-md-12 d-flex justify-content-end">
                                <button type="submit" name="submit-btn" value="save_payment_as_draft"
                                    class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                                    Save As Draft
                                </button>

                                <button type="submit" name="submit-btn" value="submit_payment_and_complete"
                                    class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                                    <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                                    Pay & Complete
                                </button>
                            </div>


                        </div>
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
