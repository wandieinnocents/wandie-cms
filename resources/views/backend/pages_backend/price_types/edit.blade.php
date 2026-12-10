@extends('backend.layouts_backend.master2')

@section('title')
    Edit Price Type
@endsection

@section('content')
    {{-- header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0"> Edit Price Type</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            @if (Auth::user()->can('price-type-list'))
                <a href="/admin/price_types"><button type="button" class="btn btn-success btn-icon-text me-2 mb-2 mb-md-0">
                        <i class="btn-icon-prepend" data-feather="eye"></i>
                        View Price Types
                    </button>
                </a>
            @endif
        </div>
    </div>
    <hr>
    {{-- end header --}}

    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div class="card" style="margin-top:60px;">
                <div class="card-body" style="padding-top:60px;padding-bottom:60px;">
                    <form action="{{ route('price_types.update', $price_type->id) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="" class="form-label required"> Price Type Name</label>
                                    <input type="text" name="name" value="{{ $price_type->name ?? '' }}" placeholder="e.g. Retail" class="form-control">
                                </div><br>

                                @if ($errors->has('name'))
                                    <div class="alert alert-danger" role="alert">
                                        {{ $errors->first('name') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="" class="form-label"> Status </label>
                            <select name="status" id="" class="form-select select_status">
                                <option value=""> -- Select --</option>
                                <option value="1" @selected($price_type->status == 1 ?? '')> Active </option>
                                <option value="2" @selected($price_type->status == 2 ?? '')> In Active </option>
                            </select>
                        </div><br>

                        <button type="submit" class="btn btn-primary btn-icon-text me-2 mb-2 mb-md-0">
                            <i class="btn-icon-prepend" data-feather="plus-circle"></i>
                            Update
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-3"></div>
    </div>
@endsection

@section('extra_scripts')
    <script>
        $('.select_status').select2({ width: '100%' });
        $('.select2-selection.select2-selection--single').css('height', 'calc(2.85rem)');
        $('.select2-selection.select2-selection--single').css('padding-top', '3px');
        $('.select2-selection__arrow').css('top', '10px');
    </script>
@endsection
